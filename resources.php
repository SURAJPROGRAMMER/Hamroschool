<?php
declare(strict_types=1);

/**
 * Study material for one level (a semester, grade, year...).
 *
 *   resources.php?level=ID             one card per resource type found in the data
 *   resources.php?level=ID&type=Book   every item of that type
 *
 * Resource types are read from the data, so a new type such as "Lab Report"
 * appears as soon as a row uses it.
 */

require __DIR__ . '/includes/bootstrap.php';

/** Types shown first, in this order. Anything else follows alphabetically. */
const PREFERRED_TYPE_ORDER = ['book', 'solution', 'note', 'question bank', 'question solution', 'syllabus'];

/**
 * Turn a resources row into what the page shows.
 * href is where "View" goes, download is set only for files stored on this site.
 */
function resource_item(array $row): array
{
    $href = null;
    $download = null;
    $external = false;

    if (servable_file($row['file_path']) !== null) {
        $href = url('file.php', ['id' => $row['id']]);
        $download = url('file.php', ['id' => $row['id'], 'download' => 1]);
    } else {
        $href = safe_link($row['link']);
        $external = $href !== null && preg_match('#^https?://#i', $href) === 1;
    }

    return [
        'name'     => trim((string) $row['name']) !== '' ? $row['name'] : $row['type'],
        'image'    => $row['image'],
        'href'     => $href,
        'download' => $download,
        'external' => $external,
    ];
}

$levelId = filter_input(INPUT_GET, 'level', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$levelId) {
    redirect(url('browse.php'));
}

$level = db_row('SELECT id, name FROM levels WHERE id = ?', 'i', [$levelId]);
if ($level === null) {
    not_found('That section does not exist.');
}

// One query for everything on the page, grouped by type in PHP.
$rows = db_rows(
    'SELECT id, type, name, link, image, file_path FROM resources WHERE levels_id = ? ORDER BY id',
    'i',
    [$levelId]
);

$groups = [];   // lowercase type => ['label' => ..., 'rows' => [...]]
foreach ($rows as $row) {
    $label = trim((string) $row['type']);
    $key = mb_strtolower($label);
    $groups[$key] ??= ['label' => $label !== '' ? $label : 'Other', 'rows' => []];
    $groups[$key]['rows'][] = $row;
}
uksort($groups, static function (string $a, string $b): int {
    $pa = array_search($a, PREFERRED_TYPE_ORDER, true);
    $pb = array_search($b, PREFERRED_TYPE_ORDER, true);
    $pa = $pa === false ? PHP_INT_MAX : $pa;
    $pb = $pb === false ? PHP_INT_MAX : $pb;
    return $pa <=> $pb ?: strcmp($a, $b);
});

$typeParam = is_string($_GET['type'] ?? null) ? mb_strtolower(trim($_GET['type'])) : '';
$current = null;
if ($typeParam !== '') {
    $current = $groups[$typeParam] ?? null;
    if ($current === null) {
        not_found('There is no material of that type here yet.');
    }
}

$crumbs = level_crumbs($levelId);
if ($current) {
    $crumbs[] = [$level['name'], url('resources.php', ['level' => $levelId])];
    $crumbs[] = [$current['label'], null];
    $title = $current['label'] . ' - ' . $level['name'];
    $heading = $current['label'];
    $lede = $level['name'];
} else {
    $crumbs[] = [$level['name'], null];
    $title = $level['name'];
    $heading = $level['name'];
    $lede = 'Books, notes, solutions and question banks for this section.';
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

    <h1><?= e($heading) ?></h1>
    <p class="lede"><?= e($lede) ?></p>

<?php if ($current): ?>
    <ul class="items">
        <?php foreach ($current['rows'] as $row): ?>
            <?php $item = resource_item($row); ?>
            <li class="item">
                <span class="item__name"><?= e($item['name']) ?></span>
                <span class="item__actions">
                    <?php if ($item['href']): ?>
                        <a class="btn" href="<?= e($item['href']) ?>"<?= $item['external'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>View</a>
                    <?php else: ?>
                        <span class="card__meta">Not available yet</span>
                    <?php endif; ?>
                    <?php if ($item['download']): ?>
                        <a class="btn btn--ghost" href="<?= e($item['download']) ?>">Download</a>
                    <?php endif; ?>
                </span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php elseif ($groups): ?>
    <div class="grid">
        <?php foreach ($groups as $group): ?>
            <?php
            $count = count($group['rows']);
            $first = resource_item($group['rows'][0]);
            // A single item opens directly; several open the list.
            $cardHref = ($count === 1 && $first['href'])
                ? $first['href']
                : url('resources.php', ['level' => $levelId, 'type' => $group['label']]);
            $media = null;
            foreach ($group['rows'] as $row) {
                $media = asset_url($row['image']);
                if ($media !== null) {
                    break;
                }
            }
            ?>
            <a class="card" href="<?= e($cardHref) ?>"<?= ($count === 1 && $first['external']) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                <span class="card__media">
                    <?php if ($media): ?>
                        <img src="<?= e($media) ?>" alt="" loading="lazy">
                    <?php else: ?>
                        <?= e(mb_strtoupper(mb_substr($group['label'], 0, 1))) ?>
                    <?php endif; ?>
                </span>
                <span class="card__title"><?= e($group['label']) ?></span>
                <span class="card__meta"><?= $count ?> <?= $count === 1 ? 'item' : 'items' ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty"><p>No study material has been added for this section yet.</p></div>
<?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
