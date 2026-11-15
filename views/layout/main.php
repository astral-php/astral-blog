<!DOCTYPE html>
<html lang="fr" data-nova-theme="orange" data-nova-mode="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#c2410c">
    <title><?= htmlspecialchars($title ?? 'Astral Blog', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,600;0,9..40,700;1,9..40,400&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/nova/nova.css?v=1.1.0">
    <link rel="stylesheet" href="/assets/nova/nova-icons.css?v=1.1.0">
    <link rel="stylesheet" href="/assets/css/blog.css">
</head>
<body>
    <div class="wrap">
        <?php
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $navActive = $navActive ?? (
            $path === '/' ? 'home'
            : (str_starts_with($path, '/blog/category') ? 'categories'
            : (str_starts_with($path, '/blog') ? 'journal' : ''))
        );
        $websiteUrl = (string) ($websiteUrl ?? 'https://astral-php.dev');
        ?>
        <header class="site-header" data-nova-header>
            <a class="brand" href="/">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span class="brand-text">
                    <span class="brand-name">Astral Blog</span>
                    <small class="brand-tagline">Le blog de l’écosystème Astral PHP</small>
                </span>
            </a>
            <button
                class="nav-toggle"
                type="button"
                data-nova-header-toggle
                aria-controls="blog-nav-panel"
                aria-expanded="false"
                aria-label="Ouvrir le menu"
            >
                <span class="nav-toggle__open" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </span>
                <span class="nav-toggle__close" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </span>
            </button>
            <div class="site-header-panel" id="blog-nav-panel">
                <nav class="main-nav" aria-label="Navigation principale">
                    <a href="/" class="<?= $navActive === 'home' ? 'is-active' : '' ?>">Accueil</a>
                    <a href="/blog" class="<?= $navActive === 'journal' ? 'is-active' : '' ?>">Le journal</a>
                    <a href="/blog" class="<?= $navActive === 'categories' ? 'is-active' : '' ?>">Catégories</a>
                    <a href="<?= htmlspecialchars($websiteUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">À propos</a>
                </nav>
                <div class="site-header-actions">
                    <?php if ($auth->check()): ?>
                        <span class="nav-user"><?= htmlspecialchars($auth->name(), ENT_QUOTES, 'UTF-8') ?></span>
                        <a href="/profile">Profil</a>
                        <?php if ($auth->is(\Core\Auth\Role::Admin)): ?>
                            <a href="/admin/blog/posts">Admin</a>
                        <?php endif ?>
                        <form method="POST" action="/logout" class="nav-logout">
                            <?= $csrf->field() ?>
                            <button type="submit" class="btn btn-ghost">Déconnexion</button>
                        </form>
                    <?php else: ?>
                        <a class="btn btn-primary" href="/login">Connexion</a>
                    <?php endif ?>
                </div>
            </div>
        </header>

        <main>
            <?php if ($session->hasFlash('success')): ?>
                <div class="nova-alert nova-alert-success" role="status"><?= htmlspecialchars((string) $session->getFlash('success'), ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif ?>
            <?php if ($session->hasFlash('error')): ?>
                <div class="nova-alert nova-alert-danger" role="alert"><?= htmlspecialchars((string) $session->getFlash('error'), ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif ?>

            <?php if (!empty($adminNav) && is_array($adminNav)): ?>
                <?php require BASE_PATH . '/views/blog/admin/partials/nav.php'; ?>
            <?php endif ?>

            <?= $content ?? '' ?>
        </main>

        <footer>
            Astral Blog · Nova Design orange ·
            <a href="https://github.com/astral-php/astral-blog" target="_blank" rel="noopener">GitHub</a>
        </footer>
    </div>
    <script type="module" src="/assets/nova/nova.js?v=1.1.0"></script>
</body>
</html>
