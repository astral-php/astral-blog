<?php

declare(strict_types=1);

?>
<div class="admin-page admin-page--wide">
    <div class="page-header">
        <div>
            <p class="eyebrow">Administration</p>
            <h1 class="page-header__title"><?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="page-header__subtitle">
                <?= count($users) ?> utilisateur<?= count($users) > 1 ? 's' : '' ?> —
                <?= (int) $adminCount ?> administrateur<?= (int) $adminCount > 1 ? 's' : '' ?>
            </p>
        </div>
        <a class="btn btn-ghost" href="/users">← Liste utilisateurs</a>
    </div>

    <?php if ((int) $adminCount === 1): ?>
        <div class="notice-warn" role="status">
            Il n’y a qu’un seul administrateur. Vous ne pouvez pas le rétrograder tant qu’aucun autre administrateur n’a été désigné.
        </div>
    <?php endif ?>

    <?php if ($users === []): ?>
        <div class="empty-panel">
            <h3>Aucun utilisateur</h3>
            <p>Aucun compte enregistré pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>E-mail</th>
                        <th>Rôle</th>
                        <th>Changer le rôle</th>
                        <th>Inscrit le</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <?php
                        $isSelf = $user->id === $auth->id();
                        $isLastAdmin = $user->role === \Core\Auth\Role::Admin->value && (int) $adminCount <= 1;
                        $isDisabled = $isSelf || $isLastAdmin;
                        $roleBadge = match ($user->role) {
                            'admin' => 'is-warn',
                            'user'  => 'is-ok',
                            default => '',
                        };
                        ?>
                        <tr class="<?= $isSelf ? 'is-self' : '' ?>">
                            <td>
                                <div class="user-cell">
                                    <span class="user-avatar" aria-hidden="true">
                                        <?= htmlspecialchars(mb_strtoupper(mb_substr($user->name, 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <div>
                                        <strong>
                                            <?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?>
                                            <?php if ($isSelf): ?>
                                                <span class="admin-table__meta">(vous)</span>
                                            <?php endif ?>
                                        </strong>
                                        <div class="admin-table__meta">#<?= (int) $user->id ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="status-badge <?= $roleBadge ?>">
                                    <?= htmlspecialchars(ucfirst($user->role), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($isDisabled): ?>
                                    <span class="admin-table__meta">
                                        <?= $isSelf ? 'Votre propre rôle' : 'Dernier admin' ?>
                                    </span>
                                <?php else: ?>
                                    <form method="POST" action="/admin/users/<?= (int) $user->id ?>/role" class="role-form">
                                        <?= $csrf->field() ?>
                                        <select class="input input-sm" name="role">
                                            <?php foreach ($roles as $r): ?>
                                                <?php if ($r === \Core\Auth\Role::Guest->value) {
                                                    continue;
                                                } ?>
                                                <option value="<?= htmlspecialchars($r, ENT_QUOTES, 'UTF-8') ?>"
                                                    <?= $user->role === $r ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars(ucfirst($r), ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">Appliquer</button>
                                    </form>
                                <?php endif ?>
                            </td>
                            <td class="admin-table__meta"><?= htmlspecialchars($user->created_at, ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>
