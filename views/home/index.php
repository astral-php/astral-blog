<?php

declare(strict_types=1);

/** @var string $version */
/** @var bool $hasUsers */
/** @var list<\App\Models\Post> $posts */
/** @var list<\App\Models\Category> $categories */
/** @var array<int, \App\Models\Category> $categoriesById */
/** @var array<int, int> $categoryCounts */
/** @var string $websiteUrl */
/** @var string $githubUrl */
$posts = $posts ?? [];
$categories = $categories ?? [];
$categoriesById = $categoriesById ?? [];
$categoryCounts = $categoryCounts ?? [];
$categoryIcons = [
    'developpement' => '</>',
    'development'   => '</>',
    'architecture'  => '⌂',
    'carnet'        => '✎',
    'tutoriels'     => '★',
    'tutorials'     => '★',
];
$formatDate = static function (?string $value): string {
    if ($value === null || $value === '') {
        return '';
    }
    $ts = strtotime($value);
    if ($ts === false) {
        return $value;
    }
    $months = [
        1 => 'janv.', 2 => 'févr.', 3 => 'mars', 4 => 'avr.',
        5 => 'mai', 6 => 'juin', 7 => 'juil.', 8 => 'août',
        9 => 'sept.', 10 => 'oct.', 11 => 'nov.', 12 => 'déc.',
    ];
    $m = (int) date('n', $ts);

    return (int) date('j', $ts) . ' ' . ($months[$m] ?? date('M', $ts)) . ' ' . date('Y', $ts);
};
$ctaHref = empty($hasUsers) || !$auth->check()
    ? '/register'
    : ($auth->is(\Core\Auth\Role::Admin) ? '/admin/blog/posts/create' : '/blog');
$ctaLabel = ($auth->check() && !$auth->is(\Core\Auth\Role::Admin))
    ? 'Explorer les articles'
    : 'Commencer à publier';
?>
<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">Le journal Astral</span>
        <h1>Des idées à partager.<br><span>Des histoires à raconter.</span></h1>
        <p class="hero-copy">
            Publiez vos articles, organisez-les par catégories et échangez avec la communauté —
            le journal de l’écosystème Astral PHP.
        </p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="/blog">Explorer les articles</a>
            <a class="btn btn-ghost" href="<?= htmlspecialchars((string) $websiteUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Découvrir le projet</a>
        </div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="hero-art-frame">
            <img src="/assets/img/blog-hero.svg" alt="" width="520" height="390">
        </div>
    </div>
</section>

<section class="home-featured" aria-labelledby="featured-title">
    <div class="section-heading">
        <div>
            <h2 id="featured-title">À la une</h2>
            <p>Les derniers articles publiés sur le journal.</p>
        </div>
        <a class="section-link" href="/blog">Tous les articles →</a>
    </div>

    <?php if ($posts === []): ?>
        <div class="empty-panel">
            <h3>Aucun article publié</h3>
            <p>Créez un compte admin, puis publiez depuis l’admin blog.</p>
            <?php if (!empty($hasUsers) && $auth->check() && $auth->is(\Core\Auth\Role::Admin)): ?>
                <a class="btn btn-primary" href="/admin/blog/posts/create">Nouvel article</a>
            <?php elseif (empty($hasUsers)): ?>
                <a class="btn btn-primary" href="/register">Créer le compte admin</a>
            <?php endif ?>
        </div>
    <?php else: ?>
        <div class="feature-posts feature-posts--home">
            <?php foreach ($posts as $post): ?>
                <?php
                $category = ($post->category_id !== null) ? ($categoriesById[$post->category_id] ?? null) : null;
                $date = $post->published_at ?? $post->created_at;
                $tone = $category !== null ? strtolower($category->slug) : 'journal';
                ?>
                <article class="post-card" data-tone="<?= htmlspecialchars($tone, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="post-card-media" aria-hidden="true">
                        <span class="post-card-media-label">
                            <?= htmlspecialchars($category?->name ?? 'Journal', ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                    <div class="post-card-body">
                        <div class="post-card-meta">
                            <?php if ($category !== null): ?>
                                <a class="cat-badge" href="/blog/category/<?= htmlspecialchars($category->slug, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            <?php endif ?>
                            <time datetime="<?= htmlspecialchars((string) $date, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($formatDate((string) $date), ENT_QUOTES, 'UTF-8') ?>
                            </time>
                        </div>
                        <h3>
                            <a href="/blog/<?= htmlspecialchars($post->slug, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($post->title, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h3>
                        <?php if ($post->excerpt !== ''): ?>
                            <p><?= htmlspecialchars($post->excerpt, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif ?>
                        <a class="read-more" href="/blog/<?= htmlspecialchars($post->slug, ENT_QUOTES, 'UTF-8') ?>">Lire l’article →</a>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>

<section class="home-bottom">
    <?php if ($categories !== []): ?>
        <div class="home-categories" aria-labelledby="categories-title">
            <div class="section-heading">
                <div>
                    <h2 id="categories-title">Explorer par catégorie</h2>
                    <p>Parcourez le journal selon vos centres d’intérêt.</p>
                </div>
            </div>
            <div class="category-grid">
                <?php foreach ($categories as $category): ?>
                    <?php
                    $icon = $categoryIcons[strtolower($category->slug)] ?? '◉';
                    $count = (int) ($categoryCounts[$category->id] ?? 0);
                    ?>
                    <a class="category-card" href="/blog/category/<?= htmlspecialchars($category->slug, ENT_QUOTES, 'UTF-8') ?>">
                        <span class="category-icon" aria-hidden="true"><?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?></span>
                        <strong><?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?></strong>
                        <span><?= $count ?> article<?= $count > 1 ? 's' : '' ?></span>
                    </a>
                <?php endforeach ?>
            </div>
        </div>
    <?php endif ?>

    <aside class="home-cta" aria-labelledby="cta-title">
        <div class="cta-icon" aria-hidden="true">✎</div>
        <div class="cta-copy">
            <h2 id="cta-title">Une idée à partager ?</h2>
            <p>Rejoignez la communauté et publiez vos articles sur Astral Blog.</p>
        </div>
        <div class="cta-actions">
            <a class="btn btn-primary" href="<?= htmlspecialchars($ctaHref, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($ctaLabel, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </div>
    </aside>
</section>
