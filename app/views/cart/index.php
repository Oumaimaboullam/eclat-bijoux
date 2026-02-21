<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Accueil</a></li>
                <li class="breadcrumb-item active">Mon panier</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <h2 class="mb-4" style="font-family:var(--font-title);">Mon Panier</h2>

        <?php if (empty($items)): ?>
            <div class="text-center py-5" style="background:var(--blanc-pur);border:1px solid var(--gris-perle);">
                <i class="bi bi-bag" style="font-size:3rem;color:var(--gris-moyen);"></i>
                <h4 class="mt-3">Votre panier est vide</h4>
                <p class="text-muted">Découvrez nos bijoux d'exception et ajoutez vos coups de cœur.</p>
                <a href="<?= url('/boutique') ?>" class="btn btn-gold">Découvrir la boutique</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table cart-table">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix</th>
                                    <th>Quantité</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <?php $cartImg = safeImage($item['image'] ?? null); ?>
                                            <?php if ($cartImg): ?>
                                                <img src="<?= $cartImg ?>" alt="" class="cart-img">
                                            <?php else: ?>
                                                <div class="cart-img d-flex align-items-center justify-content-center" style="background:var(--gris-perle);">
                                                    <i class="bi bi-gem text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <a href="<?= url('/boutique/' . e($item['slug'])) ?>" class="fw-bold text-dark"><?= e($item['name']) ?></a>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= formatPrice($item['price']) ?></td>
                                    <td>
                                        <div class="quantity-selector" style="border:1px solid var(--gris-perle);">
                                            <button type="button" class="qty-minus">-</button>
                                            <input type="number" class="cart-qty-input" data-item-id="<?= $item['id'] ?>"
                                                   value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>">
                                            <button type="button" class="qty-plus">+</button>
                                        </div>
                                    </td>
                                    <td class="fw-bold"><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                                    <td>
                                        <button class="btn btn-sm text-danger border-0 cart-remove-btn" data-item-id="<?= $item['id'] ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="<?= url('/boutique') ?>" class="btn btn-gold-outline"><i class="bi bi-arrow-left me-2"></i>Continuer mes achats</a>
                </div>

                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h4>Récapitulatif</h4>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total</span>
                            <span><?= formatPrice($subtotal) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Livraison</span>
                            <span>
                                <?php if ($shippingCost > 0): ?>
                                    <?= formatPrice($shippingCost) ?>
                                <?php else: ?>
                                    <span class="text-success">Offerte</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <?php if ($shippingCost > 0): ?>
                            <p class="small text-muted">
                                <i class="bi bi-info-circle"></i>
                                Plus que <?= formatPrice(SHIPPING_FREE_THRESHOLD - $subtotal) ?> pour la livraison offerte
                            </p>
                        <?php endif; ?>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong style="font-size:1.2rem;">Total</strong>
                            <strong style="font-size:1.2rem;color:var(--gold-dark);"><?= formatPrice($total) ?></strong>
                        </div>
                        <a href="<?= url('/commande') ?>" class="btn btn-gold w-100">
                            <i class="bi bi-lock me-2"></i>Passer la commande
                        </a>
                        <div class="text-center mt-3">
                            <small class="text-muted"><i class="bi bi-shield-check me-1"></i>Paiement 100% sécurisé</small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
document.querySelectorAll('.cart-remove-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var itemId = this.dataset.itemId;
        var formData = new FormData();
        formData.append('item_id', itemId);
        fetch(BASE_URL + '/panier/supprimer', { method: 'POST', body: formData })
            .then(function(r) { return r.json(); })
            .then(function(data) { if (data.success) location.reload(); });
    });
});
</script>
