<?php

declare(strict_types=1);

/**
 * En-tête de page admin/front.
 *
 * @var string $heading
 * @var string|null $subtitle
 * @var string|null $actionLabel
 * @var string|null $actionHref
 */
$heading     = (string) ($heading ?? '');
$subtitle    = isset($subtitle) ? (string) $subtitle : null;
$actionLabel = isset($actionLabel) ? (string) $actionLabel : null;
$actionHref  = isset($actionHref) ? (string) $actionHref : null;
?>
<div class="page-header">
    <div>
        <h1 class="page-header__title"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
        <?php if ($subtitle !== null && $subtitle !== ''): ?>
            <p class="page-header__subtitle"><?= htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif ?>
    </div>
    <?php if ($actionLabel !== null && $actionHref !== null): ?>
        <a class="btn btn-primary" href="<?= htmlspecialchars($actionHref, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($actionLabel, ENT_QUOTES, 'UTF-8') ?>
        </a>
    <?php endif ?>
</div>
