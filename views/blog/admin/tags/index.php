<?php

declare(strict_types=1);

?>
<div class="admin-page">
    <?= $viewEngine->partial('partials/astral-template/page-header', [
        'heading'     => 'Tags',
        'subtitle'    => 'Étiquettes pour filtrer et classer les articles',
        'actionLabel' => 'Nouveau tag',
        'actionHref'  => '/admin/blog/tags/create',
    ]) ?>

    <?php if ($tags === []): ?>
        <?= $viewEngine->partial('partials/astral-template/empty-state', [
            'title'       => 'Aucun tag',
            'message'     => 'Créez des tags puis associez-les aux articles.',
            'actionLabel' => 'Créer un tag',
            'actionHref'  => '/admin/blog/tags/create',
        ]) ?>
    <?php else: ?>
        <ul class="admin-list">
            <?php foreach ($tags as $tag): ?>
                <li>
                    <div>
                        <strong><?= htmlspecialchars($tag->name, ENT_QUOTES, 'UTF-8') ?></strong>
                        <div class="admin-table__meta"><?= htmlspecialchars($tag->slug, ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                    <div class="admin-actions">
                        <a href="/blog/tag/<?= htmlspecialchars($tag->slug, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Voir</a>
                        <a href="/admin/blog/tags/<?= (int) $tag->id ?>/edit">Éditer</a>
                        <form method="POST" action="/admin/blog/tags/<?= (int) $tag->id ?>/delete"
                              onsubmit="return confirm('Supprimer ce tag ?');">
                            <?= $csrf->field() ?>
                            <button type="submit" class="link-danger">Supprimer</button>
                        </form>
                    </div>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</div>
