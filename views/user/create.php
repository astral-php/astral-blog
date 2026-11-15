<?php

declare(strict_types=1);

?>
<div class="admin-page">
    <p class="blog-back"><a href="/users">← Retour à la liste</a></p>

    <div class="page-header">
        <div>
            <h1 class="page-header__title"><?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8') ?></h1>
        </div>
    </div>

    <form method="POST" action="/users" class="admin-form panel form-stack">
        <?= $csrf->field() ?>
        <?= $viewEngine->partial('partials/validation-errors', ['errors' => $errors ?? []]) ?>

        <div class="field">
            <label for="name">Nom complet</label>
            <input class="input<?= !empty($errors['name']) ? ' is-invalid' : '' ?>"
                   type="text" id="name" name="name"
                   value="<?= htmlspecialchars((string) ($old['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Jean Dupont">
            <?= $viewEngine->partial('partials/field-error', ['field' => 'name', 'errors' => $errors ?? []]) ?>
        </div>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input class="input<?= !empty($errors['email']) ? ' is-invalid' : '' ?>"
                   type="email" id="email" name="email"
                   value="<?= htmlspecialchars((string) ($old['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="jean@example.com">
            <?= $viewEngine->partial('partials/field-error', ['field' => 'email', 'errors' => $errors ?? []]) ?>
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input class="input<?= !empty($errors['password']) ? ' is-invalid' : '' ?>"
                   type="password" id="password" name="password" minlength="8"
                   placeholder="••••••••">
            <?= $viewEngine->partial('partials/field-error', ['field' => 'password', 'errors' => $errors ?? []]) ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Créer le compte</button>
            <a class="btn btn-ghost" href="/users">Annuler</a>
        </div>
    </form>
</div>
