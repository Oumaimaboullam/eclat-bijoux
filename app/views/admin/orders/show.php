<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-family:var(--font-title);">Commande #<?= $order['id'] ?></h2>
        <p class="text-muted mb-0">Passée le <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></p>
    </div>
    <?= statusLabel($order['status']) ?>
</div>

<?= orderTracker($order['status']) ?>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Order Items -->
        <div class="admin-card">
            <h5>Articles commandés</h5>
            <div class="table-responsive">
                <table class="table table-sm">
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
                                <div class="d-flex align-items-center gap-2">
                                    <?php $osImg = safeImage($item['product_image'] ?? null); ?>
                                    <?php if ($osImg): ?>
                                        <img src="<?= $osImg ?>" alt="" class="thumb-sm">
                                    <?php endif; ?>
                                    <strong><?= e($item['product_name'] ?? 'Produit supprimé') ?></strong>
                                </div>
                            </td>
                            <td><?= formatPrice($item['unit_price']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td class="fw-bold"><?= formatPrice($item['unit_price'] * $item['quantity']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end">Sous-total</td>
                            <td class="fw-bold"><?= formatPrice($order['total'] - $order['shipping_cost']) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end">Livraison</td>
                            <td><?= $order['shipping_cost'] > 0 ? formatPrice($order['shipping_cost']) : 'Offerte' ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total</strong></td>
                            <td><strong style="color:var(--gold-dark);font-size:1.1rem;"><?= formatPrice($order['total']) ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Client Info -->
        <div class="admin-card">
            <h5><i class="bi bi-person me-2"></i>Client</h5>
            <p class="mb-1"><strong><?= e($order['user_name']) ?></strong></p>
            <p class="text-muted small mb-0"><?= e($order['user_email']) ?></p>
            <a href="<?= url('/admin/clients/' . $order['user_id']) ?>" class="btn btn-sm btn-outline-secondary mt-2">Voir le profil</a>
        </div>

        <!-- Shipping -->
        <div class="admin-card">
            <h5><i class="bi bi-truck me-2"></i>Livraison</h5>
            <p class="mb-1"><?= nl2br(e($order['shipping_address'])) ?></p>
            <?php if ($order['shipping_postal_code']): ?>
                <p class="mb-1"><?= e($order['shipping_postal_code']) ?> <?= e($order['shipping_city'] ?? '') ?></p>
            <?php endif; ?>
            <?php if ($order['tracking_number']): ?>
                <p class="mt-2 mb-0"><strong>N° suivi :</strong> <?= e($order['tracking_number']) ?></p>
            <?php endif; ?>
            <?php if ($order['notes']): ?>
                <p class="mt-2 mb-0 text-muted small"><strong>Notes :</strong> <?= e($order['notes']) ?></p>
            <?php endif; ?>
        </div>

        <!-- Update Status -->
        <div class="admin-card">
            <h5><i class="bi bi-gear me-2"></i>Modifier le statut</h5>
            <form method="POST" action="<?= url('/admin/commandes/' . $order['id'] . '/statut') ?>">
                <?= csrfField() ?>
                <div class="mb-3">
                    <select name="status" class="form-select">
                        <option value="en_attente" <?= $order['status'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                        <option value="en_preparation" <?= $order['status'] === 'en_preparation' ? 'selected' : '' ?>>En préparation</option>
                        <option value="expedie" <?= $order['status'] === 'expedie' ? 'selected' : '' ?>>Expédié</option>
                        <option value="livre" <?= $order['status'] === 'livre' ? 'selected' : '' ?>>Livré</option>
                        <option value="annule" <?= $order['status'] === 'annule' ? 'selected' : '' ?>>Annulé</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tracking_number" class="form-label">N° de suivi</label>
                    <input type="text" class="form-control" id="tracking_number" name="tracking_number"
                           value="<?= e($order['tracking_number'] ?? '') ?>" placeholder="Ex: FR123456789">
                </div>
                <button type="submit" class="btn btn-gold w-100">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>

<a href="<?= url('/admin/commandes') ?>" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left me-2"></i>Retour aux commandes</a>
