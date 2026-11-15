<?php

declare(strict_types=1);

?>
<div class="admin-page admin-page--wide">
    <div class="page-header">
        <div>
            <h1 class="page-header__title"><?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8') ?></h1>
            <?php if (($total ?? 0) > 0): ?>
                <p class="page-header__subtitle"><?= (int) $total ?> utilisateur<?= (int) $total > 1 ? 's' : '' ?></p>
            <?php endif ?>
        </div>
        <?php if ($auth->is(\Core\Auth\Role::Admin)): ?>
            <a class="btn btn-primary" href="/users/create">+ Nouvel utilisateur</a>
        <?php endif ?>
    </div>

    <?php if (empty($users)): ?>
        <div class="empty-panel">
            <h3>Aucun utilisateur</h3>
            <p>Aucun compte enregistré.</p>
            <?php if ($auth->is(\Core\Auth\Role::Admin)): ?>
                <a class="btn btn-primary" href="/users/create">Créer le premier</a>
            <?php endif ?>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>E-mail</th>
                        <th>Rôle</th>
                        <th>Créé le</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="admin-table__meta">#<?= (int) $user->id ?></td>
                            <td>
                                <strong><?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($user->id === $auth->id()): ?>
                                    <span class="admin-table__meta">(vous)</span>
                                <?php endif ?>
                            </td>
                            <td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="status-badge <?= $user->role === 'admin' ? 'is-warn' : 'is-ok' ?>">
                                    <?= htmlspecialchars(ucfirst($user->role), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td class="admin-table__meta"><?= htmlspecialchars($user->created_at, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="admin-actions is-right">
                                <a href="/users/<?= (int) $user->id ?>">Voir →</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?= $viewEngine->partial('partials/pagination', ['current' => $current, 'pages' => $pages, 'baseUrl' => '/users']) ?>
    <?php endif ?>
</div>
