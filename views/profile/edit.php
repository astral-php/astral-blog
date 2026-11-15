<?php

declare(strict_types=1);

$tab = !empty($password_tab) ? 'password' : 'profile';
$nameVal = (string) ($old['name'] ?? $user->name ?? '');
$emailVal = (string) ($old['email'] ?? $user->email ?? '');
$role = (string) ($user->role ?? 'user');
$errors = $errors ?? [];
?>
<div class="admin-page">
    <div class="page-header">
        <div>
            <h1 class="page-header__title">Mon profil</h1>
            <p class="page-header__subtitle">Informations du compte et mot de passe</p>
        </div>
    </div>

    <div class="profile-tabs" role="tablist" aria-label="Sections du profil">
        <a class="profile-tab<?= $tab === 'profile' ? ' is-active' : '' ?>" href="/profile">Informations</a>
        <a class="profile-tab<?= $tab === 'password' ? ' is-active' : '' ?>" href="/profile#password"
           onclick="document.getElementById('password-section')?.scrollIntoView({behavior:'smooth'}); return false;">
            Mot de passe
        </a>
    </div>

    <section class="panel user-profile" aria-labelledby="profile-info-title">
        <div class="user-profile__head">
            <span class="user-avatar user-avatar--lg" aria-hidden="true">
                <?= htmlspecialchars(mb_strtoupper(mb_substr($nameVal !== '' ? $nameVal : '?', 0, 1)), ENT_QUOTES, 'UTF-8') ?>
            </span>
            <div>
                <h2 id="profile-info-title" class="profile-section-title">
                    <?= htmlspecialchars($nameVal !== '' ? $nameVal : 'Profil', ENT_QUOTES, 'UTF-8') ?>
                </h2>
                <p class="admin-table__meta"><?= htmlspecialchars((string) ($user->email ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                <div class="user-profile__meta">
                    <span class="status-badge <?= $role === 'admin' ? 'is-warn' : 'is-ok' ?>">
                        <?= htmlspecialchars(ucfirst($role), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
            </div>
        </div>

        <form method="POST" action="/profile" class="form-stack">
            <?= $csrf->field() ?>
            <?= $viewEngine->partial('partials/validation-errors', ['errors' => $errors]) ?>

            <div class="field">
                <label for="name">Nom complet</label>
                <input class="input<?= !empty($errors['name']) ? ' is-invalid' : '' ?>"
                       type="text" id="name" name="name"
                       value="<?= htmlspecialchars($nameVal, ENT_QUOTES, 'UTF-8') ?>">
                <?= $viewEngine->partial('partials/field-error', ['field' => 'name', 'errors' => $errors]) ?>
            </div>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input class="input<?= !empty($errors['email']) ? ' is-invalid' : '' ?>"
                       type="email" id="email" name="email"
                       value="<?= htmlspecialchars($emailVal, ENT_QUOTES, 'UTF-8') ?>">
                <?= $viewEngine->partial('partials/field-error', ['field' => 'email', 'errors' => $errors]) ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </div>
        </form>
    </section>

    <section id="password-section" class="panel profile-password" aria-labelledby="password-title">
        <h2 id="password-title" class="profile-section-title">Changer le mot de passe</h2>

        <form method="POST" action="/profile/password" class="form-stack">
            <?= $csrf->field() ?>
            <?= $viewEngine->partial('partials/validation-errors', ['errors' => $errors]) ?>

            <div class="field">
                <label for="current_password">Mot de passe actuel</label>
                <input class="input<?= !empty($errors['current_password']) ? ' is-invalid' : '' ?>"
                       type="password" id="current_password" name="current_password"
                       autocomplete="current-password" placeholder="••••••••">
                <?= $viewEngine->partial('partials/field-error', ['field' => 'current_password', 'errors' => $errors]) ?>
            </div>

            <div class="field">
                <label for="password">
                    Nouveau mot de passe <span class="hint">(min. 8 caractères)</span>
                </label>
                <input class="input<?= !empty($errors['password']) ? ' is-invalid' : '' ?>"
                       type="password" id="password" name="password"
                       autocomplete="new-password" minlength="8" placeholder="••••••••">
                <?= $viewEngine->partial('partials/field-error', ['field' => 'password', 'errors' => $errors]) ?>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                <input class="input<?= !empty($errors['password_confirmation']) ? ' is-invalid' : '' ?>"
                       type="password" id="password_confirmation" name="password_confirmation"
                       autocomplete="new-password" placeholder="••••••••">
                <?= $viewEngine->partial('partials/field-error', ['field' => 'password_confirmation', 'errors' => $errors]) ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-ghost">Modifier le mot de passe</button>
            </div>
        </form>
    </section>
</div>
