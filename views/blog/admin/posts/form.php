<?php

declare(strict_types=1);

/** @var \App\Models\Post $post */
/** @var \Astral\Form\FormBuilder|null $form */
$isEdit = $post->isPersisted();
$action = $isEdit ? '/admin/blog/posts/' . $post->id : '/admin/blog/posts';
$titleVal   = (string) ($old['title'] ?? $post->title);
$slugVal    = (string) ($old['slug'] ?? $post->slug);
$excerptVal = (string) ($old['excerpt'] ?? $post->excerpt);
$bodyVal    = (string) ($old['body'] ?? $post->body);
$statusVal  = (string) ($old['status'] ?? $post->status);
$catVal     = (string) ($old['category_id'] ?? ($post->category_id ?? ''));
$errors     = $errors ?? [];

$catChoices = ['' => '— aucune —'];
foreach ($categories as $cat) {
    $catChoices[(string) $cat->id] = $cat->name;
}

$allTags = $allTags ?? [];
$selectedTags = $selectedTags ?? [];
if (isset($old['tag_ids']) && is_array($old['tag_ids'])) {
    $selectedTags = array_map('intval', $old['tag_ids']);
}
?>
<div class="admin-page">
    <?= $viewEngine->partial('partials/astral-template/page-header', [
        'heading'  => $title,
        'subtitle' => $isEdit ? 'Modifier la publication' : 'Créer une nouvelle publication',
    ]) ?>

    <form method="POST" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" class="admin-form panel form-stack">
        <?= $csrf->field() ?>

        <?php if (isset($form)): ?>
            <?= $form->field('title', 'Titre', $titleVal, $errors, ['required' => true, 'placeholder' => 'Titre de l’article']) ?>
            <?= $form->field('slug', 'Slug', $slugVal, $errors, ['help' => 'Laisser vide pour générer depuis le titre', 'placeholder' => 'mon-article']) ?>
            <div class="field">
                <?= $form->label('category_id', 'Catégorie') ?>
                <?= $form->select('category_id', $catChoices, $catVal, $errors) ?>
                <?= $form->error('category_id', $errors) ?>
            </div>
            <?= $form->field('excerpt', 'Extrait', $excerptVal, $errors, ['type' => 'textarea', 'rows' => 2]) ?>
            <?= $form->field('body', 'Contenu', $bodyVal, $errors, ['type' => 'textarea', 'required' => true, 'rows' => 12, 'class' => 'font-mono text-sm']) ?>
            <div class="field">
                <span class="field-label">Tags</span>
                <?php if ($allTags === []): ?>
                    <p class="field-help">Aucun tag — <a href="/admin/blog/tags/create">en créer</a>.</p>
                <?php else: ?>
                    <div class="check-grid">
                        <?php foreach ($allTags as $t): ?>
                            <label class="check-item">
                                <input type="checkbox" name="tag_ids[]" value="<?= (int) $t->id ?>"
                                       <?= in_array((int) $t->id, $selectedTags, true) ? 'checked' : '' ?>>
                                <?= htmlspecialchars($t->name, ENT_QUOTES, 'UTF-8') ?>
                            </label>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            </div>
            <div class="field">
                <?= $form->label('status', 'Statut', ['required' => true]) ?>
                <?= $form->select('status', ['draft' => 'Brouillon', 'published' => 'Publié'], $statusVal, $errors, ['required' => true]) ?>
                <?= $form->error('status', $errors) ?>
            </div>
        <?php else: ?>
            <div class="notice-ok">Formulaire HTML de secours (astral-form non chargé).</div>
            <div class="field">
                <label for="title">Titre</label>
                <input class="input" id="title" name="title" value="<?= htmlspecialchars($titleVal, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <input class="input" id="slug" name="slug" value="<?= htmlspecialchars($slugVal, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field">
                <label for="category_id">Catégorie</label>
                <select class="input" id="category_id" name="category_id">
                    <?php foreach ($catChoices as $val => $label): ?>
                        <option value="<?= htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8') ?>" <?= (string) $val === $catVal ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="field">
                <label for="excerpt">Extrait</label>
                <textarea class="input" id="excerpt" name="excerpt" rows="2"><?= htmlspecialchars($excerptVal, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div class="field">
                <label for="body">Contenu</label>
                <textarea class="input input-mono" id="body" name="body" rows="12"><?= htmlspecialchars($bodyVal, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div class="field">
                <span class="field-label">Tags</span>
                <div class="check-grid">
                    <?php foreach ($allTags as $t): ?>
                        <label class="check-item">
                            <input type="checkbox" name="tag_ids[]" value="<?= (int) $t->id ?>"
                                   <?= in_array((int) $t->id, $selectedTags, true) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($t->name, ENT_QUOTES, 'UTF-8') ?>
                        </label>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="field">
                <label for="status">Statut</label>
                <select class="input" id="status" name="status">
                    <option value="draft" <?= $statusVal === 'draft' ? 'selected' : '' ?>>Brouillon</option>
                    <option value="published" <?= $statusVal === 'published' ? 'selected' : '' ?>>Publié</option>
                </select>
            </div>
        <?php endif ?>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a class="btn btn-ghost" href="/admin/blog/posts">Annuler</a>
        </div>
    </form>
</div>
