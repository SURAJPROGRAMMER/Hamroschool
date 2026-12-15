<?php
declare(strict_types=1);

/**
 * Shared bootstrap for the dynamic pages: browse.php, resources.php, file.php.
 *
 * Reuses the existing db.php connection ($conn) and adds small helpers so the
 * pages stay short: escaping, URL building, prepared-statement shortcuts and
 * asset lookup.
 *
 * Tables and columns the dynamic pages read:
 *   boards    id, name, description, image, parent_id, category, level
 *   levels    id, name, boards_id, parent_id, image, background_color
 *   resources id, levels_id, type, name, link, image, file_path
 *
 * Include this from a page that sits in the site root, at top level scope:
 *   require __DIR__ . '/includes/bootstrap.php';
 */

define('SITE_ROOT', realpath(__DIR__ . '/..'));

// Never show raw database errors to visitors; log them and show a plain page.
set_exception_handler(static function (Throwable $e): void {
    error_log('[hamroschool] ' . $e);
    if (!headers_sent()) {
        http_response_code(500);
    }
    $pageTitle = 'Something went wrong';
    require __DIR__ . '/header.php';
    echo '<main class="page"><div class="empty"><h1>Something went wrong</h1>'
        . '<p>Please try again in a moment.</p></div></main>';
    require __DIR__ . '/footer.php';
    exit;
});

require_once SITE_ROOT . '/db.php'; // provides $conn (mysqli)

/** HTML-escape a value for output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Web path of the site root, e.g. "" or "/hamroschool". */
function base_path(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    return rtrim($dir, '/');
}

/** Build a site URL: url('resources.php', ['level' => 5]). */
function url(string $path, array $query = []): string
{
    $out = base_path() . '/' . ltrim($path, '/');
    return $query ? $out . '?' . http_build_query($query) : $out;
}

/** Percent-encode each segment of a relative path, keeping the slashes. */
function encode_path(string $path): string
{
    return implode('/', array_map('rawurlencode', explode('/', $path)));
}

/** Run a prepared SELECT and return every row. Types use mysqli notation ("is"). */
function db_rows(string $sql, string $types = '', array $params = []): array
{
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

/** Run a prepared SELECT and return the first row, or null. */
function db_row(string $sql, string $types = '', array $params = []): ?array
{
    return db_rows($sql, $types, $params)[0] ?? null;
}

/** Redirect and stop. */
function redirect(string $location, int $status = 302): void
{
    header('Location: ' . $location, true, $status);
    exit;
}

/** Render a 404 page and stop. */
function not_found(string $message = 'We could not find that page.'): void
{
    http_response_code(404);
    $pageTitle = 'Not found';
    require __DIR__ . '/header.php';
    echo '<main class="page"><div class="empty"><h1>Not found</h1><p>' . e($message) . '</p>'
        . '<p><a class="btn" href="' . e(url('index.php')) . '">Back to home</a></p></div></main>';
    require __DIR__ . '/footer.php';
    exit;
}

/**
 * Find a file the database refers to with a relative path.
 *
 * Paths in the tables were written relative to whichever page used them
 * ("photo/book.jpg", "uploads/resources/x.pdf"), so try the site root first and
 * then every folder in the site that contains the path's first segment.
 * Returns the path relative to the site root, or null. Results are cached.
 */
function locate_file(?string $relative): ?string
{
    static $cache = [];

    $relative = trim((string) $relative);
    if ($relative === '' || str_contains($relative, "\0") || str_contains($relative, '..')
        || preg_match('#^([a-z][a-z0-9+.-]*:|/)#i', $relative)) {
        return null;
    }
    $relative = str_replace('\\', '/', $relative);
    if (array_key_exists($relative, $cache)) {
        return $cache[$relative];
    }

    $found = null;
    if (is_file(SITE_ROOT . '/' . $relative)) {
        $found = $relative;
    } else {
        $first = explode('/', $relative, 2)[0];
        // glob() treats these characters specially, so only search plain names.
        if ($first !== '' && preg_match('/^[\w .\-]+$/u', $first)) {
            $patterns = [];
            foreach (['*', '*/*', '*/*/*', '*/*/*/*'] as $depth) {
                $patterns[] = SITE_ROOT . '/' . $depth . '/' . $first;
            }
            foreach ($patterns as $pattern) {
                foreach (glob($pattern, GLOB_ONLYDIR) ?: [] as $dir) {
                    $candidate = substr($dir, strlen(SITE_ROOT) + 1) . substr($relative, strlen($first));
                    if (is_file(SITE_ROOT . '/' . $candidate)) {
                        $found = $candidate;
                        break 2;
                    }
                }
            }
        }
    }
    return $cache[$relative] = $found;
}

/** File types file.php may serve: extension => [content type, may open inline]. */
const SERVABLE_TYPES = [
    'pdf'  => ['application/pdf', true],
    'jpg'  => ['image/jpeg', true],
    'jpeg' => ['image/jpeg', true],
    'png'  => ['image/png', true],
    'gif'  => ['image/gif', true],
    'webp' => ['image/webp', true],
    'doc'  => ['application/msword', false],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', false],
    'ppt'  => ['application/vnd.ms-powerpoint', false],
    'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', false],
    'xls'  => ['application/vnd.ms-excel', false],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', false],
    'zip'  => ['application/zip', false],
    'txt'  => ['text/plain; charset=UTF-8', false],
];

/**
 * Resolve a resources.file_path to a file that is safe to serve, or null.
 * It must exist, stay inside the site folder and have an allowed extension.
 *
 * @return array{absolute: string, ext: string, type: string, inline: bool}|null
 */
function servable_file(?string $filePath): ?array
{
    $relative = locate_file($filePath);
    $absolute = $relative !== null ? realpath(SITE_ROOT . '/' . $relative) : false;
    if ($absolute === false || strncmp($absolute, SITE_ROOT . DIRECTORY_SEPARATOR, strlen(SITE_ROOT) + 1) !== 0) {
        return null;
    }
    $ext = strtolower(pathinfo($absolute, PATHINFO_EXTENSION));
    if (!isset(SERVABLE_TYPES[$ext])) {
        return null;
    }
    return ['absolute' => $absolute, 'ext' => $ext, 'type' => SERVABLE_TYPES[$ext][0], 'inline' => SERVABLE_TYPES[$ext][1]];
}

/** Public URL for an image path stored in the database, or null if the file is missing. */
function asset_url(?string $relative): ?string
{
    $value = trim((string) $relative);
    if (preg_match('#^https?://#i', $value)) {
        return $value;
    }
    $located = locate_file($value);
    return $located === null ? null : url(encode_path($located));
}

/** Only allow http(s) links or files that exist on this site. */
function safe_link(?string $link): ?string
{
    $value = trim((string) $link);
    if ($value === '') {
        return null;
    }
    if (preg_match('#^https?://#i', $value)) {
        return $value;
    }
    return asset_url($value);
}

/** Levels above $levelId, nearest parent last: [['id' => 1, 'name' => 'Civil'], ...]. */
function level_ancestors(int $levelId): array
{
    $chain = [];
    $seen = [$levelId => true];
    $current = db_row('SELECT parent_id FROM levels WHERE id = ?', 'i', [$levelId]);
    $parentId = (int) ($current['parent_id'] ?? 0);

    // The depth cap and $seen guard stop a bad parent_id loop from hanging the page.
    while ($parentId > 0 && !isset($seen[$parentId]) && count($chain) < 8) {
        $seen[$parentId] = true;
        $row = db_row('SELECT id, name, parent_id FROM levels WHERE id = ?', 'i', [$parentId]);
        if ($row === null) {
            break;
        }
        array_unshift($chain, ['id' => (int) $row['id'], 'name' => $row['name']]);
        $parentId = (int) $row['parent_id'];
    }
    return $chain;
}

/** Run a query that may fail on databases missing an optional column; returns [] then. */
function try_rows(string $sql, string $types = '', array $params = []): array
{
    try {
        return db_rows($sql, $types, $params);
    } catch (Throwable $e) {
        return [];
    }
}

/** Parent boards of $boardId, nearest parent last. */
function board_ancestors(int $boardId): array
{
    $chain = [];
    $seen = [$boardId => true];
    $row = try_rows('SELECT parent_id FROM boards WHERE id = ?', 'i', [$boardId])[0] ?? null;
    $parentId = (int) ($row['parent_id'] ?? 0);

    while ($parentId > 0 && !isset($seen[$parentId]) && count($chain) < 8) {
        $seen[$parentId] = true;
        $parent = try_rows('SELECT id, name, parent_id FROM boards WHERE id = ?', 'i', [$parentId])[0] ?? null;
        if ($parent === null) {
            break;
        }
        array_unshift($chain, ['id' => (int) $parent['id'], 'name' => $parent['name']]);
        $parentId = (int) $parent['parent_id'];
    }
    return $chain;
}

/**
 * Breadcrumb trail leading to a level, not including the level itself:
 * Home > board(s) > parent levels. Each entry is [label, url].
 */
function level_crumbs(int $levelId): array
{
    $chain = level_ancestors($levelId);
    $rootId = $chain ? $chain[0]['id'] : $levelId;
    $rootBoard = db_row(
        'SELECT b.id, b.name FROM levels l JOIN boards b ON b.id = l.boards_id WHERE l.id = ?',
        'i',
        [$rootId]
    );

    $crumbs = [['Home', url('index.php')]];
    if ($rootBoard) {
        foreach (board_ancestors((int) $rootBoard['id']) as $board) {
            $crumbs[] = [$board['name'], url('browse.php', ['board' => $board['id']])];
        }
        $crumbs[] = [$rootBoard['name'], url('browse.php', ['board' => $rootBoard['id']])];
    }
    foreach ($chain as $ancestor) {
        $crumbs[] = [$ancestor['name'], url('browse.php', ['level' => $ancestor['id']])];
    }
    return $crumbs;
}

/** Top-level boards for the navigation menu. Never throws: the menu is optional. */
function nav_boards(): array
{
    $rows = try_rows("SELECT id, name FROM boards WHERE level = 'faculty' AND (parent_id IS NULL OR parent_id = 0) ORDER BY id");
    return $rows ?: try_rows("SELECT id, name FROM boards WHERE level = 'faculty' ORDER BY id");
}
