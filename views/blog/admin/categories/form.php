<?php

declare(strict_types=1);

/** @var \App\Models\Category $category */
/** @var \Astral\Form\FormBuilder|null $form */
$isEdit = $category->isPersisted();
$action = $isEdit ? '/admin/blog/categories/' . $category->id : '/admin/blog/categories';
$nameVal = (string) ($old['name'] ?? $category->name);
$slugVal = (string) ($old['slug'] ?? $category->slug);
$errors  = $errors ?? [];
?>
<div class="admin-page">
    <?= $viewEngine->partial('partials/astral-template/page-header', [
        'heading'  => $title,
        'subtitle' => $isEdit ? 'Renommer ou changer le slug' : 'Ajouter une catégorie',
    ]) ?>

    <form method="POST" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" class="admin-form panel form-stack">
        <?= $csrf->field() ?>

        <?php if (isset($form)): ?>
            <?= $form->field('name', 'Nom', $nameVal, $errors, ['required' => true]) ?>
            <?= $form->field('slug', 'Slug', $slugVal, $errors, ['help' => 'Optionnel — généré depuis le nom']) ?>
        <?php else: ?>
            <div class="field">
                <label for="name">Nom</label>
                <input class="input" id="name" name="name" value="<?= htmlspecialchars($nameVal, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <input class="input" id="slug" name="slug" value="<?= htmlspecialchars($slugVal, ENT_QUOTES, 'UTF-8') ?>">
            </div>
        <?php endif ?>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a class="btn btn-ghost" href="/admin/blog/categories">Annuler</a>
        </div>
    </form>
</div>
