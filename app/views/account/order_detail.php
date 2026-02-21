<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/compte') ?>">Mon espace</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/compte/commandes') ?>">Mes commandes</a></li>
                <li class="breadcrumb-item active">Commande #<?= $order['id'] ?></li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="font-family:var(--font-title);">Commande #<?= $order['id'] ?></h2>
            <?= statusLabel($order['status']) ?>
        </div>

        <?= orderTracker($order['status']) ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table cart-table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <?php $odImg = safeImage($item['product_image'] ?? null); ?>
                                        <?php if ($odImg): ?>
                                            <img src="<?= $odImg ?>" alt="" class="cart-img">
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= e($item['product_name'] ?? 'Produit supprimé') ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td><?= formatPrice($item['unit_price']) ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td class="fw-bold"><?= formatPrice($item['unit_price'] * $item['quantity']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cart-summary">
                    <h4>Récapitulatif</h4>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total</span>
                        <span><?= formatPrice($order['total'] - $order['shipping_cost']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Livraison</span>
                        <span><?= $order['shipping_cost'] > 0 ? formatPrice($order['shipping_cost']) : 'Offerte' ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong style="font-size:1.1rem;">Total</strong>
                        <strong style="font-size:1.1rem;color:var(--gold-dark);"><?= formatPrice($order['total']) ?></strong>
                    </div>

                    <h6 class="mt-4">Adresse de livraison</h6>
                    <p class="text-muted small">
                        <?= nl2br(e($order['shipping_address'])) ?>
                        <?php if ($order['shipping_postal_code']): ?>
                            <br><?= e($order['shipping_postal_code']) ?> <?= e($order['shipping_city'] ?? '') ?>
                        <?php endif; ?>
                    </p>

                    <?php if ($order['tracking_number']): ?>
                    <h6>Suivi</h6>
                    <p class="text-muted small"><i class="bi bi-truck me-1"></i> <?= e($order['tracking_number']) ?></p>
                    <?php endif; ?>

                    <p class="text-muted small mt-3">
                        <i class="bi bi-calendar me-1"></i> Passée le <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?>
                    </p>
                </div>
            </div>
        </div>

        <a href="<?= url('/compte/commandes') ?>" class="btn btn-gold-outline mt-4"><i class="bi bi-arrow-left me-2"></i>Retour aux commandes</a>
    </div>
</main>
