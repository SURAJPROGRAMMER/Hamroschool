<?php
declare(strict_types=1);

/**
 * One page for every "pick a faculty / program / semester" screen.
 *
 *   browse.php                 top-level boards (University, CTEVT, NEB, ...)
 *   browse.php?board=ID|NAME   a board's sub-boards, or its programs (levels.boards_id)
 *   browse.php?faculty=ID      programs stored in levels.boards_id = ID
 *   browse.php?level=ID        a program's children, e.g. its semesters
 *
 * Adding a row to boards or levels adds a card here; no new page is needed.
 */

require __DIR__ . '/includes/bootstrap.php';

/**
 * Old static pages stored in the "link" column are only used when a row has
 * no data of its own, and only when they point at a real .html page or an
 * external site. Old .php pages are skipped because they now redirect here.
 */
function legacy_href(?string $link): ?string
{
    $href = safe_link($link);
    if ($href === null) {
        return null;
    }
    $path = (string) parse_url($href, PHP_URL_PATH);
    return preg_match('/\.php$/i', $path) ? null : $href;
}

/** Card for a row from the levels table. */
function level_card(array $row): array
{
    if ((int) $row['child_count'] > 0) {
        $href = url('browse.php', ['level' => $row['id']]);
    } elseif ((int) $row['resource_count'] > 0) {
        $href = url('resources.php', ['level' => $row['id']]);
    } else {
        $href = legacy_href($row['link'] ?? null) ?? url('resources.php', ['level' => $row['id']]);
    }
    return ['title' => $row['name'], 'text' => '', 'image' => $row['image'] ?? '', 'href' => $href];
}

/** Card for a row from the boards table. */
function board_card(array $row): array
{
    if ((int) $row['child_count'] > 0 || (int) $row['level_count'] > 0) {
        $href = url('browse.php', ['board' => $row['id']]);
    } else {
        $href = legacy_href($row['link'] ?? null) ?? url('browse.php', ['board' => $row['id']]);
    }
    return ['title' => $row['name'], 'text' => (string) ($row['description'] ?? ''), 'image' => $row['image'] ?? '', 'href' => $href];
}

/** Levels with the counts level_card() needs. */
function levels_where(string $where, string $types, array $params): array
{
    return db_rows(
        'SELECT l.id, l.name, l.image, l.link,
                (SELECT COUNT(*) FROM levels c WHERE c.parent_id = l.id) AS child_count,
                (SELECT COUNT(*) FROM resources r WHERE r.levels_id = l.id) AS resource_count
           FROM levels l WHERE ' . $where . ' ORDER BY l.id',
        $types,
        $params
    );
}

/** Boards with the counts board_card() needs. */
function boards_where(string $where, string $types, array $params): array
{
    return try_rows(
        'SELECT b.id, b.name, b.description, b.image, b.link,
                (SELECT COUNT(*) FROM boards c WHERE c.parent_id = b.id) AS child_count,
                (SELECT COUNT(*) FROM levels lv WHERE lv.boards_id = b.id) AS level_count
           FROM boards b WHERE ' . $where . ' ORDER BY b.id',
        $types,
        $params
    );
}

$levelId    = filter_input(INPUT_GET, 'level', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$facultyId  = filter_input(INPUT_GET, 'faculty', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$boardParam = is_string($_GET['board'] ?? null) ? trim($_GET['board']) : '';

$title = 'Choose your level';
$lede = '';
$crumbs = [];   // [label, url|null]
$cards = [];
$empty = 'Nothing has been added here yet. Please check back soon.';

if ($levelId) {
    // ---- a program or semester: show its children ----
    $level = db_row('SELECT id, name FROM levels WHERE id = ?', 'i', [$levelId]);
    if ($level === null) {
        not_found('That program does not exist.');
    }

    $rows = levels_where('l.parent_id = ?', 'i', [$levelId]);
    if (!$rows) {
        // Nothing underneath, so this level is where the study material lives.
        redirect(url('resources.php', ['level' => $levelId]));
    }

    $crumbs = level_crumbs($levelId);
    $crumbs[] = [$level['name'], null];

    $title = $level['name'];
    $lede = 'Choose a section to see its study material.';
    $cards = array_map('level_card', $rows);
} elseif ($facultyId || $boardParam !== '') {
    // ---- a board / faculty ----
    $board = null;
    if ($facultyId) {
        $board = db_row('SELECT * FROM boards WHERE id = ?', 'i', [$facultyId]);
        $boardId = $facultyId;
    } elseif (ctype_digit($boardParam)) {
        $board = db_row('SELECT * FROM boards WHERE id = ?', 'i', [(int) $boardParam]);
        $boardId = (int) $boardParam;
    } else {
        $board = db_row('SELECT * FROM boards WHERE LOWER(name) = LOWER(?)', 's', [$boardParam]);
        $boardId = (int) ($board['id'] ?? 0);
    }

    $rows = [];
    if ($boardId > 0) {
        // 1) sub-boards (faculties under a board)
        $rows = boards_where('b.parent_id = ?', 'i', [$boardId]);
        if (!$rows && $board) {
            // 2) older rows keep the parent in "category" instead of parent_id
            $rows = boards_where("b.category = ? AND b.level = 'program'", 's', [$board['name']]);
        }
    }

    if ($rows) {
        $cards = array_map('board_card', $rows);
    } elseif ($boardId > 0) {
        // 3) programs stored as levels of this board
        $cards = array_map('level_card', levels_where('l.boards_id = ?', 'i', [$boardId]));
    }

    if ($board === null && !$cards) {
        not_found('That section does not exist.');
    }

    $crumbs[] = ['Home', url('index.php')];
    if ($board) {
        foreach (board_ancestors((int) $board['id']) as $b) {
            $crumbs[] = [$b['name'], url('browse.php', ['board' => $b['id']])];
        }
        $title = $board['name'];
        $lede = (string) ($board['description'] ?? '');
    } else {
        $title = 'Programs';
    }
    $crumbs[] = [$title, null];
} else {
    // ---- top level ----
    $rows = boards_where("b.level = 'faculty' AND (b.parent_id IS NULL OR b.parent_id = 0)", '', []);
    if (!$rows) {
        // Databases without a parent_id column: fall back to the home page rule.
        $rows = boards_where("b.level = 'faculty'", '', []);
    }
    $cards = array_map('board_card', $rows);
    $crumbs = [['Home', url('index.php')], ['Service', null]];
    $lede = 'Pick your education level to find books, notes, solutions and question banks.';
}

$pageTitle = $title;
require __DIR__ . '/includes/header.php';
?>
<main class="page">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ol>
            <?php foreach ($crumbs as [$label, $href]): ?>
                <li><?php if ($href): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?></li>
            <?php endforeach; ?>
        </ol>
    </nav>

    <h1><?= e($title) ?></h1>
    <?php if ($lede !== ''): ?><p class="lede"><?= e($lede) ?></p><?php endif; ?>

    <?php if ($cards): ?>
        <div class="grid">
            <?php foreach ($cards as $card): ?>
                <?php $img = asset_url($card['image']); ?>
                <a class="card" href="<?= e($card['href']) ?>">
                    <span class="card__media">
                        <?php if ($img): ?>
                            <img src="<?= e($img) ?>" alt="" loading="lazy">
                        <?php else: ?>
                            <?= e(mb_strtoupper(mb_substr($card['title'], 0, 1))) ?>
                        <?php endif; ?>
                    </span>
                    <span class="card__title"><?= e($card['title']) ?></span>
                    <?php if ($card['text'] !== ''): ?><span class="card__meta"><?= e($card['text']) ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty"><p><?= e($empty) ?></p></div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
