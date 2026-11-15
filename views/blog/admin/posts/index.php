<?php

declare(strict_types=1);

?>
<div class="admin-page">
    <?= $viewEngine->partial('partials/astral-template/page-header', [
        'heading'     => 'Articles',
        'subtitle'    => 'Gérer les publications du blog',
        'actionLabel' => 'Nouvel article',
        'actionHref'  => '/admin/blog/posts/create',
    ]) ?>

    <?php require __DIR__ . '/../partials/usage-tips.php'; ?>

    <?php if ($posts === []): ?>
        <?= $viewEngine->partial('partials/astral-template/empty-state', [
            'title'       => 'Aucun article',
            'message'     => 'Créez votre premier article pour alimenter le blog.',
            'actionLabel' => 'Créer un article',
            'actionHref'  => '/admin/blog/posts/create',
        ]) ?>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Statut</th>
                        <th>Mis à jour</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($post->title, ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="admin-table__meta"><?= htmlspecialchars($post->slug, ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td>
                                <span class="status-badge <?= $post->isPublished() ? 'is-ok' : 'is-warn' ?>">
                                    <?= $post->isPublished() ? 'Publié' : 'Brouillon' ?>
                                </span>
                            </td>
                            <td class="admin-table__meta"><?= htmlspecialchars($post->updated_at, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="admin-actions is-right">
                                <a href="/blog/<?= htmlspecialchars($post->slug, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Voir</a>
                                <a href="/admin/blog/posts/<?= (int) $post->id ?>/edit">Éditer</a>
                                <form method="POST" action="/admin/blog/posts/<?= (int) $post->id ?>/delete"
                                      onsubmit="return confirm('Supprimer cet article ?');">
                                    <?= $csrf->field() ?>
                                    <button type="submit" class="link-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>
