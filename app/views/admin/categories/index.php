<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-family:var(--font-title);">Catégories</h2>
        <p class="text-muted mb-0"><?= count($categories) ?> catégorie<?= count($categories) > 1 ? 's' : '' ?></p>
    </div>
    <a href="<?= url('/admin/categories/creer') ?>" class="btn btn-gold"><i class="bi bi-plus-lg me-2"></i>Ajouter une catégorie</a>
</div>

<div class="table-responsive admin-table">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Slug</th>
                <th>Produits</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categories)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Aucune catégorie</td></tr>
            <?php else: ?>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= $cat['id'] ?></td>
                    <td><strong><?= e($cat['name']) ?></strong></td>
                    <td><code><?= e($cat['slug']) ?></code></td>
                    <td><span class="badge bg-secondary"><?= $cat['product_count'] ?></span></td>
                    <td>
                        <a href="<?= url('/admin/categories/modifier/' . $cat['id']) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="<?= url('/admin/categories/supprimer/' . $cat['id']) ?>" class="d-inline confirm-delete">
                            <?= csrfField() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
