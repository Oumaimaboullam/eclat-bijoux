<h2 style="font-family:var(--font-title);">Commandes</h2>
<p class="text-muted mb-4"><?= $statusCounts['all'] ?> commande<?= $statusCounts['all'] > 1 ? 's' : '' ?> au total</p>

<!-- Status Tabs -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?= !$status ? 'active' : '' ?>" href="<?= url('/admin/commandes') ?>">
            Toutes <span class="badge bg-secondary"><?= $statusCounts['all'] ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $status === 'en_attente' ? 'active' : '' ?>" href="<?= url('/admin/commandes?status=en_attente') ?>">
            En attente <span class="badge bg-warning text-dark"><?= $statusCounts['en_attente'] ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $status === 'en_preparation' ? 'active' : '' ?>" href="<?= url('/admin/commandes?status=en_preparation') ?>">
            En préparation <span class="badge bg-info"><?= $statusCounts['en_preparation'] ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $status === 'expedie' ? 'active' : '' ?>" href="<?= url('/admin/commandes?status=expedie') ?>">
            Expédié <span class="badge bg-primary"><?= $statusCounts['expedie'] ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $status === 'livre' ? 'active' : '' ?>" href="<?= url('/admin/commandes?status=livre') ?>">
            Livré <span class="badge bg-success"><?= $statusCounts['livre'] ?></span>
        </a>
    </li>
</ul>

<?php if (empty($orders)): ?>
    <div class="text-center py-5 admin-card">
        <i class="bi bi-inbox" style="font-size:3rem;color:var(--gris-moyen);"></i>
        <p class="text-muted mt-3">Aucune commande <?= $status ? 'avec ce statut' : '' ?>.</p>
    </div>
<?php else: ?>
<div class="table-responsive admin-table">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Date</th>
                <th>Articles</th>
                <th>Total</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><strong>#<?= $order['id'] ?></strong></td>
                <td>
                    <div><?= e($order['user_name'] ?? 'N/A') ?></div>
                    <small class="text-muted"><?= e($order['user_email'] ?? '') ?></small>
                </td>
                <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                <td><?= $order['item_count'] ?></td>
                <td class="fw-bold"><?= formatPrice($order['total']) ?></td>
                <td><?= statusLabel($order['status']) ?></td>
                <td>
                    <a href="<?= url('/admin/commandes/' . $order['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
