<?php

declare(strict_types=1);

/**
 * État vide.
 *
 * @var string $title
 * @var string $message
 * @var string|null $actionLabel
 * @var string|null $actionHref
 */
$title       = (string) ($title ?? 'Rien à afficher');
$message     = (string) ($message ?? '');
$actionLabel = isset($actionLabel) ? (string) $actionLabel : null;
$actionHref  = isset($actionHref) ? (string) $actionHref : null;
?>
<div class="empty-panel">
    <h3><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h3>
    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif ?>
    <?php if ($actionLabel !== null && $actionHref !== null): ?>
        <a class="btn btn-primary" href="<?= htmlspecialchars($actionHref, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($actionLabel, ENT_QUOTES, 'UTF-8') ?>
        </a>
    <?php endif ?>
</div>
