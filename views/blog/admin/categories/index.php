<?php

declare(strict_types=1);

?>
<div class="admin-page">
    <?= $viewEngine->partial('partials/astral-template/page-header', [
        'heading'     => 'Catégories',
        'subtitle'    => 'Organiser les articles du blog',
        'actionLabel' => 'Nouvelle catégorie',
        'actionHref'  => '/admin/blog/categories/create',
    ]) ?>

    <?php if ($categories === []): ?>
        <?= $viewEngine->partial('partials/astral-template/empty-state', [
            'title'       => 'Aucune catégorie',
            'message'     => 'Ajoutez une catégorie pour classer vos articles.',
            'actionLabel' => 'Créer une catégorie',
            'actionHref'  => '/admin/blog/categories/create',
        ]) ?>
    <?php else: ?>
        <ul class="admin-list">
            <?php foreach ($categories as $cat): ?>
                <li>
                    <div>
                        <strong><?= htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8') ?></strong>
                        <div class="admin-table__meta"><?= htmlspecialchars($cat->slug, ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                    <div class="admin-actions">
                        <a href="/admin/blog/categories/<?= (int) $cat->id ?>/edit">Éditer</a>
                        <form method="POST" action="/admin/blog/categories/<?= (int) $cat->id ?>/delete"
                              onsubmit="return confirm('Supprimer cette catégorie ?');">
                            <?= $csrf->field() ?>
                            <button type="submit" class="link-danger">Supprimer</button>
                        </form>
                    </div>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</div>
