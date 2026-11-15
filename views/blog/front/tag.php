<?php

declare(strict_types=1);

?>
<section class="blog-journal">
    <?= $viewEngine->partial('partials/astral-template/breadcrumb', [
        'items' => [
            ['label' => 'Blog', 'href' => '/blog'],
            ['label' => '#' . $tag->name],
        ],
    ]) ?>

    <header class="blog-journal__intro">
        <p class="eyebrow">Tag</p>
        <h1>#<?= htmlspecialchars($tag->name, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="hero-copy"><?= (int) ($pagination['total'] ?? count($posts)) ?> article(s)</p>
    </header>

    <?php if ($posts === []): ?>
        <div class="empty-panel">
            <h3>Aucun article</h3>
            <p>Aucun article publié avec ce tag.</p>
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
        $baseUrl = '/blog/tag/' . $tag->slug;
        $q = '';
        require __DIR__ . '/partials/pagination.php';
        ?>
    <?php endif ?>
</section>
