<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/compte') ?>">Mon espace</a></li>
                <li class="breadcrumb-item active">Ma wishlist</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <h2 class="mb-4" style="font-family:var(--font-title);">Ma Wishlist</h2>

        <?php if (empty($items)): ?>
            <div class="text-center py-5" style="background:var(--blanc-pur);border:1px solid var(--gris-perle);">
                <i class="bi bi-heart" style="font-size:3rem;color:var(--gris-moyen);"></i>
                <h4 class="mt-3">Votre wishlist est vide</h4>
                <p class="text-muted">Sauvegardez vos bijoux préférés pour les retrouver facilement.</p>
                <a href="<?= url('/boutique') ?>" class="btn btn-gold">Explorer la boutique</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($items as $item): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 wishlist-item">
                    <div class="product-card">
                        <div class="card-img-wrapper">
                            <?php $wImg = safeImage($item['image'] ?? null); ?>
                            <?php if ($wImg): ?>
                                <img src="<?= $wImg ?>" alt="<?= e($item['name']) ?>" loading="lazy">
                            <?php else: ?>
                                <div style="width:100%;height:100%;background:var(--gris-perle);display:flex;align-items:center;justify-content:center;">
                                    <i class="bi bi-gem" style="font-size:3rem;color:var(--gris-moyen);"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-overlay">
                                <?php if ($item['stock'] > 0): ?>
                                <button class="icon-btn btn-add-cart" data-product-id="<?= $item['product_id'] ?>" title="Ajouter au panier">
                                    <i class="bi bi-bag-plus"></i>
                                </button>
                                <?php endif; ?>
                                <a href="<?= url('/boutique/' . e($item['slug'])) ?>" class="icon-btn" title="Voir"><i class="bi bi-eye"></i></a>
                                <button class="icon-btn btn-wishlist" data-product-id="<?= $item['product_id'] ?>" data-action="supprimer" title="Retirer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="card-category"><?= e($item['category_name'] ?? '') ?></div>
                            <h5 class="card-title"><a href="<?= url('/boutique/' . e($item['slug'])) ?>"><?= e($item['name']) ?></a></h5>
                            <div class="card-price">
                                <?php if ($item['old_price']): ?>
                                    <span class="old-price"><?= formatPrice($item['old_price']) ?></span>
                                <?php endif; ?>
                                <?= formatPrice($item['price']) ?>
                            </div>
                            <?php if ($item['stock'] <= 0): ?>
                                <p class="text-danger small mt-1 mb-0"><i class="bi bi-x-circle"></i> Rupture de stock</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
