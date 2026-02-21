<main class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div style="background:var(--blanc-pur);border:1px solid var(--gris-perle);padding:60px 40px;">
                    <div style="width:80px;height:80px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                        <i class="bi bi-check-lg" style="font-size:2.5rem;color:var(--blanc-pur);"></i>
                    </div>
                    <h2 style="font-family:var(--font-title);">Merci pour votre commande !</h2>
                    <p class="text-muted mb-4">
                        Votre commande <strong>#<?= $order['id'] ?></strong> a été enregistrée avec succès.
                        Vous recevrez un e-mail de confirmation sous peu.
                    </p>

                    <div class="row g-3 text-start mb-4" style="max-width:500px;margin:0 auto;">
                        <div class="col-6">
                            <small class="text-muted d-block">Numéro de commande</small>
                            <strong>#<?= $order['id'] ?></strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Date</small>
                            <strong><?= date('d/m/Y', strtotime($order['created_at'])) ?></strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Total</small>
                            <strong style="color:var(--gold-dark);"><?= formatPrice($order['total']) ?></strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Statut</small>
                            <?= statusLabel($order['status']) ?>
                        </div>
                    </div>

                    <?= orderTracker($order['status']) ?>

                    <hr>

                    <h5 style="font-family:var(--font-title);" class="mt-4">Articles commandés</h5>
                    <?php foreach ($order['items'] as $item): ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="max-width:500px;margin:0 auto;">
                        <span><?= e($item['product_name']) ?> <small class="text-muted">x<?= $item['quantity'] ?></small></span>
                        <strong><?= formatPrice($item['unit_price'] * $item['quantity']) ?></strong>
                    </div>
                    <?php endforeach; ?>

                    <div class="mt-4">
                        <a href="<?= url('/compte/commandes/' . $order['id']) ?>" class="btn btn-gold me-2">Suivre ma commande</a>
                        <a href="<?= url('/boutique') ?>" class="btn btn-gold-outline">Continuer mes achats</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
