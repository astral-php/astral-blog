<?php

declare(strict_types=1);

?>
<div class="admin-page">
    <p class="blog-back"><a href="/users">← Retour à la liste</a></p>

    <div class="panel user-profile">
        <div class="user-profile__head">
            <span class="user-avatar user-avatar--lg" aria-hidden="true">
                <?= htmlspecialchars(mb_strtoupper(mb_substr($user->name, 0, 1)), ENT_QUOTES, 'UTF-8') ?>
            </span>
            <div>
                <h1 class="page-header__title"><?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?></h1>
                <div class="user-profile__meta">
                    <span class="admin-table__meta">Utilisateur #<?= (int) $user->id ?></span>
                    <span class="status-badge <?= $user->role === 'admin' ? 'is-warn' : 'is-ok' ?>">
                        <?= htmlspecialchars(ucfirst($user->role), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <?php if ($user->isVerified()): ?>
                        <span class="status-badge is-ok">Vérifié</span>
                    <?php else: ?>
                        <span class="status-badge">Non vérifié</span>
                    <?php endif ?>
                </div>
            </div>
        </div>

        <dl class="detail-list">
            <div>
                <dt>E-mail</dt>
                <dd><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></dd>
            </div>
            <div>
                <dt>Rôle</dt>
                <dd><?= htmlspecialchars(ucfirst($user->role), ENT_QUOTES, 'UTF-8') ?></dd>
            </div>
            <div>
                <dt>Membre depuis</dt>
                <dd><?= htmlspecialchars($user->created_at, ENT_QUOTES, 'UTF-8') ?></dd>
            </div>
        </dl>

        <?php if ($auth->is(\Core\Auth\Role::Admin) && $user->id !== $auth->id()): ?>
            <form method="POST" action="/users/<?= (int) $user->id ?>/delete" class="user-profile__danger"
                  onsubmit="return confirm('Supprimer définitivement cet utilisateur ?')">
                <?= $csrf->field() ?>
                <button type="submit" class="btn btn-danger">Supprimer le compte</button>
            </form>
        <?php endif ?>
    </div>
</div>
