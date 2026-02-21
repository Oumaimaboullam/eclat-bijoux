<h2 style="font-family:var(--font-title);">Client : <?= e($customer['name']) ?></h2>
<p class="text-muted mb-4">Inscrit le <?= date('d/m/Y', strtotime($customer['created_at'])) ?></p>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card">
            <h5><i class="bi bi-person me-2"></i>Informations</h5>
            <table class="table table-sm table-borderless">
                <tr><td class="text-muted">Nom</td><td><strong><?= e($customer['name']) ?></strong></td></tr>
                <tr><td class="text-muted">E-mail</td><td><?= e($customer['email']) ?></td></tr>
                <tr><td class="text-muted">Téléphone</td><td><?= e($customer['phone'] ?? '—') ?></td></tr>
                <tr><td class="text-muted">Adresse</td><td><?= e($customer['address'] ?? '—') ?></td></tr>
                <tr><td class="text-muted">Ville</td><td><?= e(($customer['postal_code'] ?? '') . ' ' . ($customer['city'] ?? '—')) ?></td></tr>
                <tr><td class="text-muted">Rôle</td><td><span class="badge bg-<?= $customer['role'] === 'admin' ? 'warning text-dark' : 'secondary' ?>"><?= ucfirst($customer['role']) ?></span></td></tr>
            </table>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card">
            <h5><i class="bi bi-box-seam me-2"></i>Commandes (<?= count($orders) ?>)</h5>
            <?php if (empty($orders)): ?>
                <p class="text-muted">Aucune commande passée.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Statut</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                                <td class="fw-bold"><?= formatPrice($order['total']) ?></td>
                                <td><?= statusLabel($order['status']) ?></td>
                                <td><a href="<?= url('/admin/commandes/' . $order['id']) ?>" class="btn btn-sm btn-outline-primary">Voir</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<a href="<?= url('/admin/clients') ?>" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left me-2"></i>Retour aux clients</a>
