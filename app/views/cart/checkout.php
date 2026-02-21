<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/panier') ?>">Panier</a></li>
                <li class="breadcrumb-item active">Finaliser la commande</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <h2 class="mb-4" style="font-family:var(--font-title);">Finaliser ma commande</h2>

        <form method="POST" action="<?= url('/commande') ?>">
            <?= csrfField() ?>
            <div class="row g-4">
                <div class="col-lg-7">
                    <!-- Shipping Address -->
                    <div style="background:var(--blanc-pur);border:1px solid var(--gris-perle);padding:30px;" class="mb-4">
                        <h5 style="font-family:var(--font-title);"><i class="bi bi-geo-alt me-2" style="color:var(--gold);"></i>Adresse de livraison</h5>
                        <hr>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="address" class="form-label">Adresse complète</label>
                                <input type="text" class="form-control" id="address" name="address"
                                       value="<?= e($user['address'] ?? '') ?>" placeholder="12 rue de la Paix" required>
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="city" name="city"
                                       value="<?= e($user['city'] ?? '') ?>" placeholder="Paris" required>
                            </div>
                            <div class="col-md-6">
                                <label for="postal_code" class="form-label">Code postal</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code"
                                       value="<?= e($user['postal_code'] ?? '') ?>" placeholder="75001" required>
                            </div>
                            <div class="col-12">
                                <label for="notes" class="form-label">Instructions de livraison (optionnel)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Digicode, étage, etc."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment simulation -->
                    <div style="background:var(--blanc-pur);border:1px solid var(--gris-perle);padding:30px;">
                        <h5 style="font-family:var(--font-title);"><i class="bi bi-credit-card me-2" style="color:var(--gold);"></i>Paiement</h5>
                        <hr>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="card_number" class="form-label">Numéro de carte</label>
                                <input type="text" class="form-control" id="card_number" placeholder="4242 4242 4242 4242" maxlength="19">
                            </div>
                            <div class="col-md-6">
                                <label for="card_expiry" class="form-label">Date d'expiration</label>
                                <input type="text" class="form-control" id="card_expiry" placeholder="MM/AA" maxlength="5">
                            </div>
                            <div class="col-md-6">
                                <label for="card_cvv" class="form-label">CVV</label>
                                <input type="text" class="form-control" id="card_cvv" placeholder="123" maxlength="4">
                            </div>
                        </div>
                        <p class="small text-muted mt-3 mb-0">
                            <i class="bi bi-shield-lock me-1"></i>
                            Vos données de paiement sont protégées par un chiffrement SSL 256 bits.
                        </p>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="cart-summary" style="position:sticky;top:100px;">
                        <h4>Votre commande</h4>
                        <?php foreach ($items as $item): ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <?php $chkImg = safeImage($item['image'] ?? null); ?>
                                <?php if ($chkImg): ?>
                                    <img src="<?= $chkImg ?>" alt="" style="width:50px;height:50px;object-fit:cover;">
                                <?php endif; ?>
                                <div>
                                    <small class="d-block fw-bold"><?= e($item['name']) ?></small>
                                    <small class="text-muted">x<?= $item['quantity'] ?></small>
                                </div>
                            </div>
                            <span class="fw-bold"><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total</span>
                            <span><?= formatPrice($subtotal) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Livraison</span>
                            <span><?= $shippingCost > 0 ? formatPrice($shippingCost) : '<span class="text-success">Offerte</span>' ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong style="font-size:1.2rem;">Total</strong>
                            <strong style="font-size:1.2rem;color:var(--gold-dark);"><?= formatPrice($total) ?></strong>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-3">
                            <i class="bi bi-lock me-2"></i>Confirmer et payer <?= formatPrice($total) ?>
                        </button>
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" height="24">
                            <img src="https://img.icons8.com/color/48/mastercard-logo.png" alt="Mastercard" height="24">
                            <img src="https://img.icons8.com/color/48/paypal.png" alt="PayPal" height="24">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>
