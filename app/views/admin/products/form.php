<?php $isEdit = isset($product); ?>
<h2 style="font-family:var(--font-title);"><?= $isEdit ? 'Modifier le produit' : 'Nouveau produit' ?></h2>
<p class="text-muted mb-4"><?= $isEdit ? 'Modifiez les informations du produit' : 'Remplissez les informations du nouveau bijou' ?></p>

<form method="POST" action="<?= $isEdit ? url('/admin/produits/modifier/' . $product['id']) : url('/admin/produits/creer') ?>" enctype="multipart/form-data">
    <?= csrfField() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <h5>Informations générales</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="name" class="form-label">Nom du produit</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= e($isEdit ? $product['name'] : '') ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5"><?= e($isEdit ? $product['description'] : '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="material" class="form-label">Matériau</label>
                        <input type="text" class="form-control" id="material" name="material"
                               value="<?= e($isEdit ? $product['material'] : '') ?>" placeholder="Ex: Or blanc 18K">
                    </div>
                    <div class="col-md-6">
                        <label for="stone" class="form-label">Pierre</label>
                        <input type="text" class="form-control" id="stone" name="stone"
                               value="<?= e($isEdit ? $product['stone'] : '') ?>" placeholder="Ex: Diamant 0.5ct">
                    </div>
                    <div class="col-12">
                        <label for="size_guide" class="form-label">Guide des tailles</label>
                        <textarea class="form-control" id="size_guide" name="size_guide" rows="2"><?= e($isEdit ? ($product['size_guide'] ?? '') : '') ?></textarea>
                    </div>
                </div>
            </div>

            <div class="admin-card">
                <h5>Images</h5>
                <?php if ($isEdit && !empty($product['images'])): ?>
                <div class="d-flex gap-2 mb-3 flex-wrap">
                    <?php foreach ($product['images'] as $img): ?>
                    <div class="position-relative">
                        <?php $fImg = safeImage($img['image_path']); ?>
                        <?php if ($fImg): ?>
                            <img src="<?= $fImg ?>" alt="" style="width:100px;height:100px;object-fit:cover;border:1px solid var(--gris-perle);">
                        <?php else: ?>
                            <div style="width:100px;height:100px;background:var(--gris-perle);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-gem text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <?php if ($img['is_primary']): ?>
                            <span class="badge bg-warning position-absolute top-0 start-0" style="font-size:0.6rem;">Principale</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <label for="images" class="form-label">Ajouter des images</label>
                <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
                <small class="text-muted">JPEG, PNG ou WebP. Max 5 Mo par image.</small>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <h5>Prix & Stock</h5>
                <div class="mb-3">
                    <label for="price" class="form-label">Prix (DH)</label>
                    <input type="number" class="form-control" id="price" name="price" step="0.01" min="0"
                           value="<?= $isEdit ? $product['price'] : '' ?>" required>
                </div>
                <div class="mb-3">
                    <label for="old_price" class="form-label">Ancien prix (DH) — optionnel</label>
                    <input type="number" class="form-control" id="old_price" name="old_price" step="0.01" min="0"
                           value="<?= $isEdit ? ($product['old_price'] ?? '') : '' ?>">
                </div>
                <div class="mb-3">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="number" class="form-control" id="stock" name="stock" min="0"
                           value="<?= $isEdit ? $product['stock'] : 0 ?>">
                </div>
            </div>

            <div class="admin-card">
                <h5>Organisation</h5>
                <div class="mb-3">
                    <label for="category_id" class="form-label">Catégorie</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">— Sans catégorie —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($isEdit && $product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="featured" name="featured"
                           <?= ($isEdit && $product['featured']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="featured">Produit vedette (affiché en page d'accueil)</label>
                </div>
            </div>

            <button type="submit" class="btn btn-gold w-100 py-2">
                <i class="bi bi-check-lg me-2"></i><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le produit' ?>
            </button>
            <a href="<?= url('/admin/produits') ?>" class="btn btn-outline-secondary w-100 mt-2">Annuler</a>
        </div>
    </div>
</form>
