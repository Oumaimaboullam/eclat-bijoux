<?php $isEdit = isset($category); ?>
<h2 style="font-family:var(--font-title);"><?= $isEdit ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?></h2>

<div class="row mt-4">
    <div class="col-lg-6">
        <div class="admin-card">
            <form method="POST" action="<?= $isEdit ? url('/admin/categories/modifier/' . $category['id']) : url('/admin/categories/creer') ?>" enctype="multipart/form-data">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="name" name="name"
                           value="<?= e($isEdit ? $category['name'] : '') ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?= e($isEdit ? ($category['description'] ?? '') : '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="parent_id" class="form-label">Catégorie parente (optionnel)</label>
                    <select class="form-select" id="parent_id" name="parent_id">
                        <option value="">— Aucune (catégorie principale) —</option>
                        <?php foreach ($parentCategories as $parent): ?>
                            <?php if (!$isEdit || $parent['id'] !== $category['id']): ?>
                            <option value="<?= $parent['id'] ?>" <?= ($isEdit && ($category['parent_id'] ?? null) == $parent['id']) ? 'selected' : '' ?>>
                                <?= e($parent['name']) ?>
                            </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <?php if ($isEdit && $category['image']): ?>
                        <?php $catFormImg = safeImage($category['image']); ?>
                        <?php if ($catFormImg): ?>
                            <div class="mb-2"><img src="<?= $catFormImg ?>" alt="" style="width:100px;height:100px;object-fit:cover;"></div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                </div>
                <button type="submit" class="btn btn-gold"><i class="bi bi-check-lg me-2"></i><?= $isEdit ? 'Enregistrer' : 'Créer' ?></button>
                <a href="<?= url('/admin/categories') ?>" class="btn btn-outline-secondary ms-2">Annuler</a>
            </form>
        </div>
    </div>
</div>
