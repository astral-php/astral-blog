<?php

declare(strict_types=1);

/**
 * Carte article front.
 * @var \App\Models\Post $post
 * @var list<\App\Models\Tag> $tagsForPost
 */
$tagsForPost = $tagsForPost ?? [];
?>
<article class="post-card post-card--list">
    <div class="post-card-body">
        <p class="post-card-date">
            <?= htmlspecialchars((string) ($post->published_at ?? $post->created_at), ENT_QUOTES, 'UTF-8') ?>
        </p>
        <h2>
            <a href="/blog/<?= htmlspecialchars($post->slug, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($post->title, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </h2>
        <?php if ($post->excerpt !== ''): ?>
            <p><?= htmlspecialchars($post->excerpt, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif ?>
        <?php if ($tagsForPost !== []): ?>
            <div class="post-card-tags">
                <?php foreach ($tagsForPost as $t): ?>
                    <a class="cat-badge" href="/blog/tag/<?= htmlspecialchars($t->slug, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($t->name, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach ?>
            </div>
        <?php endif ?>
        <a class="read-more" href="/blog/<?= htmlspecialchars($post->slug, ENT_QUOTES, 'UTF-8') ?>">Lire la suite →</a>
    </div>
</article>
