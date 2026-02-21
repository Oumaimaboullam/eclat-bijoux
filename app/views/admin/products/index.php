<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-family:var(--font-title);">Produits</h2>
        <p class="text-muted mb-0"><?= $totalProducts ?> produit<?= $totalProducts > 1 ? 's' : '' ?></p>
    </div>
    <a href="<?= url('/admin/produits/creer') ?>" class="btn btn-gold"><i class="bi bi-plus-lg me-2"></i>Ajouter un produit</a>
</div>

<div class="table-responsive admin-table">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Vedette</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td>
                    <?php $pImg = safeImage($product['primary_image']); ?>
                    <?php if ($pImg): ?>
                        <img src="<?= $pImg ?>" alt="" class="thumb-sm">
                    <?php else: ?>
                        <div class="thumb-sm d-flex align-items-center justify-content-center" style="background:var(--gris-perle);">
                            <i class="bi bi-gem text-muted"></i>
                        </div>
                    <?php endif; ?>
                </td>
                <td><strong><?= e($product['name']) ?></strong></td>
                <td><span class="badge bg-secondary"><?= e($product['category_name'] ?? '—') ?></span></td>
                <td>
                    <?php if ($product['old_price']): ?>
                        <small class="text-muted text-decoration-line-through"><?= formatPrice($product['old_price']) ?></small><br>
                    <?php endif; ?>
                    <strong><?= formatPrice($product['price']) ?></strong>
                </td>
                <td>
                    <?php if ($product['stock'] <= 0): ?>
                        <span class="badge bg-danger">Rupture</span>
                    <?php elseif ($product['stock'] <= 3): ?>
                        <span class="badge bg-warning text-dark"><?= $product['stock'] ?></span>
                    <?php else: ?>
                        <span class="badge bg-success"><?= $product['stock'] ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($product['featured']): ?>
                        <i class="bi bi-star-fill text-warning"></i>
                    <?php else: ?>
                        <i class="bi bi-star text-muted"></i>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?= url('/admin/produits/modifier/' . $product['id']) ?>" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="<?= url('/admin/produits/supprimer/' . $product['id']) ?>" class="d-inline confirm-delete">
                        <?= csrfField() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
<nav class="mt-4 d-flex justify-content-center">
    <ul class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>
