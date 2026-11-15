<?php

declare(strict_types=1);

?>
<section class="blog-journal">
    <?= $viewEngine->partial('partials/astral-template/breadcrumb', [
        'items' => [
            ['label' => 'Blog', 'href' => '/blog'],
            ['label' => $category->name],
        ],
    ]) ?>

    <header class="blog-journal__intro">
        <p class="eyebrow">Catégorie</p>
        <h1><?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="hero-copy"><?= (int) ($pagination['total'] ?? count($posts)) ?> article(s)</p>
    </header>

    <?php if ($posts === []): ?>
        <div class="empty-panel">
            <h3>Aucun article</h3>
            <p>Cette catégorie ne contient pas encore d’article publié.</p>
            <a class="btn btn-primary" href="/blog">Retour au blog</a>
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
        $baseUrl = '/blog/category/' . $category->slug;
        $q = '';
        require __DIR__ . '/partials/pagination.php';
        ?>
    <?php endif ?>
</section>
