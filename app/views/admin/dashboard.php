<h2 style="font-family:var(--font-title);">Tableau de bord</h2>
<p class="text-muted mb-4">Vue d'ensemble de votre activité</p>

<!-- KPI Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-currency-euro"></i></div>
            <div class="stat-value"><?= formatPrice($totalRevenue) ?></div>
            <div class="stat-label">Chiffre d'affaires</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            <div class="stat-value"><?= $totalOrders ?></div>
            <div class="stat-label">Commandes totales</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-bag-check"></i></div>
            <div class="stat-value"><?= formatPrice($averageOrder) ?></div>
            <div class="stat-label">Panier moyen</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div class="stat-value"><?= $totalClients ?></div>
            <div class="stat-label">Clients inscrits</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Pending Orders Alert -->
    <?php if ($pendingOrders > 0): ?>
    <div class="col-md-6">
        <div class="admin-card" style="border-left:4px solid var(--gold);">
            <h5><i class="bi bi-exclamation-triangle text-warning me-2"></i>Commandes en attente</h5>
            <p class="mb-2"><strong><?= $pendingOrders ?></strong> commande<?= $pendingOrders > 1 ? 's' : '' ?> en attente de traitement.</p>
            <a href="<?= url('/admin/commandes?status=en_attente') ?>" class="btn btn-gold btn-sm">Traiter les commandes</a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Stock Alerts -->
    <div class="col-md-6">
        <div class="admin-card" style="border-left:4px solid <?= ($outOfStock > 0 || !empty($lowStock)) ? '#dc3545' : '#198754' ?>;">
            <h5><i class="bi bi-box me-2"></i>Alertes de stock</h5>
            <?php if ($outOfStock > 0): ?>
                <p class="text-danger mb-1"><i class="bi bi-x-circle me-1"></i><strong><?= $outOfStock ?></strong> produit<?= $outOfStock > 1 ? 's' : '' ?> en rupture de stock</p>
            <?php endif; ?>
            <?php if (!empty($lowStock)): ?>
                <p class="text-warning mb-2"><i class="bi bi-exclamation-circle me-1"></i>Stock faible :</p>
                <ul class="list-unstyled ms-3 small">
                    <?php foreach ($lowStock as $item): ?>
                        <li class="mb-1">
                            <strong><?= e($item['name']) ?></strong> — <?= $item['stock'] ?> restant<?= $item['stock'] > 1 ? 's' : '' ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <?php if ($outOfStock === 0 && empty($lowStock)): ?>
                <p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i>Tous les stocks sont en ordre.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Revenue Chart -->
<?php if (!empty($revenueByMonth)): ?>
<div class="admin-card mb-4">
    <h5><i class="bi bi-graph-up me-2"></i>Chiffre d'affaires mensuel</h5>
    <div class="table-responsive">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Mois</th>
                    <th>Commandes</th>
                    <th>Revenu</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $maxRev = max(array_column($revenueByMonth, 'revenue')); ?>
                <?php foreach ($revenueByMonth as $month): ?>
                <tr>
                    <td><strong><?= date('M Y', strtotime($month['month'] . '-01')) ?></strong></td>
                    <td><?= $month['order_count'] ?></td>
                    <td><?= formatPrice($month['revenue']) ?></td>
                    <td style="width:40%;">
                        <div style="background:var(--gris-perle);height:20px;position:relative;">
                            <div style="background:var(--gold);height:100%;width:<?= $maxRev > 0 ? round($month['revenue'] / $maxRev * 100) : 0 ?>%;"></div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-lg-7">
        <div class="admin-card">
            <h5><i class="bi bi-clock-history me-2"></i>Dernières commandes</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Client</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= e($order['user_name'] ?? 'N/A') ?></td>
                            <td class="fw-bold"><?= formatPrice($order['total']) ?></td>
                            <td><?= statusLabel($order['status']) ?></td>
                            <td><a href="<?= url('/admin/commandes/' . $order['id']) ?>" class="btn btn-sm btn-outline-secondary">Voir</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a href="<?= url('/admin/commandes') ?>" class="btn btn-gold btn-sm mt-2">Toutes les commandes</a>
        </div>
    </div>

    <!-- Best Sellers -->
    <div class="col-lg-5">
        <div class="admin-card">
            <h5><i class="bi bi-trophy me-2"></i>Produits les plus vendus</h5>
            <?php if (empty($bestSellers)): ?>
                <p class="text-muted">Aucune vente enregistrée.</p>
            <?php else: ?>
                <?php foreach ($bestSellers as $i => $p): ?>
                <div class="d-flex align-items-center gap-3 py-2 <?= $i < count($bestSellers) - 1 ? 'border-bottom' : '' ?>">
                    <span class="fw-bold text-muted" style="width:20px;">#<?= $i + 1 ?></span>
                    <?php $bsImg = safeImage($p['primary_image']); ?>
                    <?php if ($bsImg): ?>
                        <img src="<?= $bsImg ?>" alt="" class="thumb-sm">
                    <?php endif; ?>
                    <div class="flex-grow-1">
                        <strong class="d-block small"><?= e($p['name']) ?></strong>
                        <small class="text-muted"><?= $p['total_sold'] ?> vendu<?= $p['total_sold'] > 1 ? 's' : '' ?></small>
                    </div>
                    <span class="fw-bold" style="color:var(--gold-dark);"><?= formatPrice($p['price']) ?></span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
