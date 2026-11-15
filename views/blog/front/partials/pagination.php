<?php

declare(strict_types=1);

/**
 * Pagination Nova (liste blog).
 * @var array{current:int,pages:int,q?:string} $pagination
 * @var string $baseUrl
 */
$current = (int) ($pagination['current'] ?? 1);
$pages = (int) ($pagination['pages'] ?? 0);
$q = (string) ($pagination['q'] ?? ($q ?? ''));
$baseUrl = $baseUrl ?? '/blog';

if ($pages <= 1) {
    return;
}

$query = [];
if ($q !== '') {
    $query['q'] = $q;
}

$url = static function (int $page) use ($baseUrl, $query): string {
    $params = $query;
    if ($page > 1) {
        $params['page'] = $page;
    }
    $qs = http_build_query($params);

    return $qs === '' ? $baseUrl : $baseUrl . '?' . $qs;
};
?>
<nav class="nova-pagination" aria-label="Pagination">
    <span class="nova-text-muted">Page <?= $current ?> sur <?= $pages ?></span>
    <ul class="nova-pagination-list">
        <?php if ($current > 1): ?>
            <li><a rel="prev" aria-label="Page précédente" href="<?= htmlspecialchars($url($current - 1), ENT_QUOTES, 'UTF-8') ?>" class="nova-pagination-link">&larr;</a></li>
        <?php endif ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <li>
                <a href="<?= htmlspecialchars($url($i), ENT_QUOTES, 'UTF-8') ?>"
                   class="nova-pagination-link<?= $i === $current ? ' is-active' : '' ?>"
                   <?= $i === $current ? 'aria-current="page"' : '' ?>><?= $i ?></a>
            </li>
        <?php endfor ?>
        <?php if ($current < $pages): ?>
            <li><a rel="next" aria-label="Page suivante" href="<?= htmlspecialchars($url($current + 1), ENT_QUOTES, 'UTF-8') ?>" class="nova-pagination-link">&rarr;</a></li>
        <?php endif ?>
    </ul>
</nav>
