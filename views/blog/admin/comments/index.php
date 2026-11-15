<?php

declare(strict_types=1);

$filter = $filter ?? 'pending';
$filters = [
    'pending'  => 'En attente',
    'approved' => 'Approuvés',
    'rejected' => 'Rejetés',
    'all'      => 'Tous',
];
?>
<div class="admin-page">
    <?= $viewEngine->partial('partials/astral-template/page-header', [
        'heading'  => 'Commentaires',
        'subtitle' => ($pendingCount ?? 0) > 0
            ? ((int) $pendingCount) . ' en attente de modération'
            : 'Modération des commentaires publics',
    ]) ?>

    <div class="admin-filters">
        <?php foreach ($filters as $key => $label): ?>
            <a class="chip<?= $filter === $key ? ' is-active' : '' ?>"
               href="/admin/blog/comments?status=<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                <?php if ($key === 'pending' && ($pendingCount ?? 0) > 0): ?>
                    (<?= (int) $pendingCount ?>)
                <?php endif ?>
            </a>
        <?php endforeach ?>
    </div>

    <?php if ($comments === []): ?>
        <?= $viewEngine->partial('partials/astral-template/empty-state', [
            'title'   => 'Aucun commentaire',
            'message' => 'Rien à afficher pour ce filtre.',
        ]) ?>
    <?php else: ?>
        <ul class="admin-cards">
            <?php foreach ($comments as $comment): ?>
                <?php
                $badgeClass = match ($comment->status) {
                    'approved' => 'is-ok',
                    'rejected' => 'is-danger',
                    default    => 'is-warn',
                };
                $label = match ($comment->status) {
                    'approved' => 'Approuvé',
                    'rejected' => 'Rejeté',
                    default    => 'En attente',
                };
                ?>
                <li class="admin-card">
                    <div class="admin-card__main">
                        <div class="admin-card__head">
                            <strong><?= htmlspecialchars($comment->author, ENT_QUOTES, 'UTF-8') ?></strong>
                            <span class="status-badge <?= $badgeClass ?>"><?= $label ?></span>
                        </div>
                        <p class="admin-table__meta">
                            Sur « <?= htmlspecialchars((string) ($postTitles[$comment->post_id] ?? ''), ENT_QUOTES, 'UTF-8') ?> »
                            · <?= htmlspecialchars($comment->created_at, ENT_QUOTES, 'UTF-8') ?>
                            <?php if ($comment->email !== ''): ?>
                                · <?= htmlspecialchars($comment->email, ENT_QUOTES, 'UTF-8') ?>
                            <?php endif ?>
                        </p>
                        <p class="admin-card__body"><?= nl2br(htmlspecialchars($comment->body, ENT_QUOTES, 'UTF-8')) ?></p>
                    </div>
                    <div class="admin-actions">
                        <?php if ($comment->status !== 'approved'): ?>
                            <form method="POST" action="/admin/blog/comments/<?= (int) $comment->id ?>/approve">
                                <?= $csrf->field() ?>
                                <button type="submit" class="btn btn-primary btn-sm">Approuver</button>
                            </form>
                        <?php endif ?>
                        <?php if ($comment->status !== 'rejected'): ?>
                            <form method="POST" action="/admin/blog/comments/<?= (int) $comment->id ?>/reject">
                                <?= $csrf->field() ?>
                                <button type="submit" class="btn btn-ghost btn-sm">Rejeter</button>
                            </form>
                        <?php endif ?>
                        <form method="POST" action="/admin/blog/comments/<?= (int) $comment->id ?>/delete"
                              onsubmit="return confirm('Supprimer définitivement ?');">
                            <?= $csrf->field() ?>
                            <button type="submit" class="link-danger">Supprimer</button>
                        </form>
                    </div>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</div>
