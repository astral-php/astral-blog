<?php

declare(strict_types=1);

?>
<div class="blog-article-page">
    <?= $viewEngine->partial('partials/astral-template/breadcrumb', [
        'items' => array_values(array_filter([
            ['label' => 'Blog', 'href' => '/blog'],
            $category !== null
                ? ['label' => $category->name, 'href' => '/blog/category/' . $category->slug]
                : null,
            ['label' => $post->title],
        ])),
    ]) ?>

    <article class="blog-article">
        <header class="blog-article__hero">
            <p class="blog-article__date">
                <?= htmlspecialchars((string) ($post->published_at ?? $post->created_at), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <h1 class="blog-article__title"><?= htmlspecialchars($post->title, ENT_QUOTES, 'UTF-8') ?></h1>
            <?php if ($post->excerpt !== ''): ?>
                <p class="blog-article__excerpt"><?= htmlspecialchars($post->excerpt, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif ?>
            <?php if (!empty($postTags)): ?>
                <div class="blog-article__tags">
                    <?php foreach ($postTags as $t): ?>
                        <a class="cat-badge cat-badge--on-accent" href="/blog/tag/<?= htmlspecialchars($t->slug, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($t->name, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </header>
        <div class="blog-article__body">
            <?= nl2br(htmlspecialchars($post->body, ENT_QUOTES, 'UTF-8')) ?>
        </div>
    </article>

    <section id="comments" class="blog-comments">
        <h2>
            Commentaires
            <span class="blog-comments__count">(<?= count($comments ?? []) ?>)</span>
        </h2>

        <?php if (!empty($commentSuccess)): ?>
            <div class="nova-alert nova-alert-success" role="status">
                <?= htmlspecialchars((string) $commentSuccess, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif ?>
        <?php if (!empty($commentError)): ?>
            <div class="nova-alert nova-alert-danger" role="alert">
                <?= htmlspecialchars((string) $commentError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif ?>

        <?php if (!empty($comments)): ?>
            <ul class="blog-comments__list">
                <?php foreach ($comments as $comment): ?>
                    <li class="blog-comment">
                        <div class="blog-comment__meta">
                            <strong><?= htmlspecialchars($comment->author, ENT_QUOTES, 'UTF-8') ?></strong>
                            <time><?= htmlspecialchars($comment->created_at, ENT_QUOTES, 'UTF-8') ?></time>
                        </div>
                        <p><?= nl2br(htmlspecialchars($comment->body, ENT_QUOTES, 'UTF-8')) ?></p>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php else: ?>
            <p class="blog-comments__empty">Aucun commentaire pour le moment — soyez le premier.</p>
        <?php endif ?>

        <?php
        $errors = $commentErrors ?? [];
        $old = $commentOld ?? [];
        ?>
        <div class="blog-comment-form panel">
            <h3>Laisser un commentaire</h3>
            <p class="blog-comment-form__lead">
                Les commentaires sont soumis à modération. Ils sont publiés s’ils restent respectueux,
                pertinents et sans spam. Après envoi, votre message est enregistré et publié dès validation.
            </p>

            <form method="POST" action="/blog/<?= htmlspecialchars($post->slug, ENT_QUOTES, 'UTF-8') ?>/comments" class="form-stack">
                <?= $csrf->field() ?>
                <div class="hp-field" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="field-grid">
                    <div class="field">
                        <label for="author">Nom <span class="req">*</span></label>
                        <input class="input<?= !empty($errors['author']) ? ' is-invalid' : '' ?>" type="text" id="author" name="author" required maxlength="120"
                               value="<?= htmlspecialchars((string) ($old['author'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        <?php if (!empty($errors['author'][0])): ?>
                            <p class="field-error"><?= htmlspecialchars($errors['author'][0], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif ?>
                    </div>
                    <div class="field">
                        <label for="email">E-mail <span class="hint">(optionnel)</span></label>
                        <input class="input<?= !empty($errors['email']) ? ' is-invalid' : '' ?>" type="email" id="email" name="email" maxlength="180"
                               value="<?= htmlspecialchars((string) ($old['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        <?php if (!empty($errors['email'][0])): ?>
                            <p class="field-error"><?= htmlspecialchars($errors['email'][0], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif ?>
                    </div>
                </div>

                <div class="field">
                    <label for="body">Message <span class="req">*</span></label>
                    <textarea class="input<?= !empty($errors['body']) ? ' is-invalid' : '' ?>" id="body" name="body" required rows="4" maxlength="2000"><?= htmlspecialchars((string) ($old['body'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    <?php if (!empty($errors['body'][0])): ?>
                        <p class="field-error"><?= htmlspecialchars($errors['body'][0], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif ?>
                </div>

                <button type="submit" class="btn btn-primary">Envoyer</button>
            </form>
        </div>
    </section>

    <p class="blog-back">
        <a href="/blog">← Retour au blog</a>
    </p>
</div>
