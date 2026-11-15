<?php

declare(strict_types=1);

/**
 * Fil d’Ariane (composition blog / Nova).
 *
 * @var list<array{label: string, href?: string}> $items
 */
$items = $items ?? [];
if ($items === []) {
    return;
}
?>
<nav class="blog-breadcrumb" aria-label="Fil d’Ariane">
    <ol>
        <?php foreach ($items as $i => $item): ?>
            <?php if ($i > 0): ?>
                <li class="blog-breadcrumb__sep" aria-hidden="true">/</li>
            <?php endif ?>
            <li>
                <?php if (!empty($item['href'])): ?>
                    <a href="<?= htmlspecialchars((string) $item['href'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars((string) $item['label'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php else: ?>
                    <span aria-current="page"><?= htmlspecialchars((string) $item['label'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif ?>
            </li>
        <?php endforeach ?>
    </ol>
</nav>
