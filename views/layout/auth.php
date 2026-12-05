<?php

declare(strict_types=1);

$theme = $theme ?? 'orange';
$mode = $mode ?? 'light';
?>
<!doctype html>
<html lang="<?= htmlspecialchars((string) ($lang ?? 'fr'), ENT_QUOTES, 'UTF-8') ?>" data-nova-univers="premium" data-nova-theme="<?= htmlspecialchars((string) $theme, ENT_QUOTES, 'UTF-8') ?>" data-nova-mode="<?= htmlspecialchars((string) $mode, ENT_QUOTES, 'UTF-8') ?>" data-nova-canvas="pale">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars((string) ($title ?? 'Connexion'), ENT_QUOTES, 'UTF-8') ?></title>
    <script src="/assets/nova/nova-config.js"></script>
    <script src="/assets/nova/nova-boot.js"></script>
</head>
<body>
<main class="nova-page nova-auth-layout">
    <section class="nova-card">
        <div class="nova-card-header">
            <h1 class="nova-heading"><?= htmlspecialchars((string) ($brand ?? 'Astral'), ENT_QUOTES, 'UTF-8') ?></h1>
        </div>
        <?= $content ?? '' ?>
    </section>
</main>
</body>
</html>
