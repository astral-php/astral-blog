<?php

declare(strict_types=1);

?>
<section class="blog-journal">
    <header class="blog-journal__intro">
        <p class="eyebrow">Journal</p>
        <h1>Blog</h1>
        <p class="hero-copy">Articles, catégories, tags et recherche.</p>
    </header>

    <form method="GET" action="/blog" class="blog-search">
        <label for="q" class="sr-only">Rechercher</label>
        <input class="input" type="search" id="q" name="q" value="<?= htmlspecialchars($q ?? '', ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Rechercher un article…">
        <button type="submit" class="btn btn-primary">Chercher</button>
    </form>

    <?php if (!empty($q)): ?>
        <p class="blog-search__meta">
            <?= (int) ($pagination['total'] ?? 0) ?> résultat(s) pour
            « <strong><?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?></strong> »
            — <a href="/blog">effacer</a>
        </p>
    <?php endif ?>

    <?php if (!empty($categories) || !empty($tags)): ?>
        <div class="blog-filters">
            <?php if (!empty($categories)): ?>
                <div class="blog-filters__row">
                    <span class="blog-filters__label">Catégories</span>
                    <a class="chip<?= empty($q) ? ' is-active' : '' ?>" href="/blog">Tous</a>
                    <?php foreach ($categories as $cat): ?>
                        <a class="chip" href="/blog/category/<?= htmlspecialchars($cat->slug, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
            <?php if (!empty($tags)): ?>
                <div class="blog-filters__row">
                    <span class="blog-filters__label">Tags</span>
                    <?php foreach ($tags as $t): ?>
                        <a class="chip chip--soft" href="/blog/tag/<?= htmlspecialchars($t->slug, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($t->name, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
    <?php endif ?>

    <?php if ($posts === []): ?>
        <div class="empty-panel">
            <h3><?= !empty($q) ? 'Aucun résultat' : 'Aucun article publié' ?></h3>
            <p><?= !empty($q) ? 'Essayez un autre mot-clé.' : 'Créez un article depuis l’admin pour commencer.' ?></p>
            <a class="btn btn-primary" href="<?= !empty($q) ? '/blog' : '/admin/blog/posts' ?>">
                <?= !empty($q) ? 'Voir tout le blog' : 'Admin articles' ?>
            </a>
        </div>
    <?php else: ?>
        <div class="feature-posts feature-posts--2">
            <?php foreach ($posts as $post): ?>
                <?php
                $tagsForPost = $postTags[$post->id] ?? [];
                require __DIR__ . '/partials/post-card.php';
                ?>
            <?php endforeach ?>
        </div>
        <?php
        $baseUrl = '/blog';
        require __DIR__ . '/partials/pagination.php';
        ?>
    <?php endif ?>
</section>
