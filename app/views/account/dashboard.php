<!-- Breadcrumb -->
<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Accueil</a></li>
                <li class="breadcrumb-item active">Mon espace</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="account-sidebar">
                    <div class="text-center mb-4 p-3" style="background:var(--beige-fonce);color:var(--text);">
                        <i class="bi bi-person-circle d-block mb-2" style="font-size:2.5rem;color:var(--gold);"></i>
                        <h6 class="mb-0" style="color:var(--gold);"><?= e($user['name']) ?></h6>
                        <small class="text-muted"><?= e($user['email']) ?></small>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="<?= url('/compte') ?>" class="list-group-item list-group-item-action active">
                            <i class="bi bi-speedometer2 me-2"></i>Tableau de bord
                        </a>
                        <a href="<?= url('/compte/commandes') ?>" class="list-group-item list-group-item-action">
                            <i class="bi bi-box me-2"></i>Mes commandes
                        </a>
                        <a href="<?= url('/compte/wishlist') ?>" class="list-group-item list-group-item-action">
                            <i class="bi bi-heart me-2"></i>Ma wishlist
                        </a>
                        <a href="<?= url('/compte/profil') ?>" class="list-group-item list-group-item-action">
                            <i class="bi bi-person me-2"></i>Mon profil
                        </a>
                        <a href="<?= url('/deconnexion') ?>" class="list-group-item list-group-item-action text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <h2 class="mb-4" style="font-family:var(--font-title);">Bienvenue, <?= e($user['name']) ?></h2>

                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="p-4 text-center" style="background:var(--blanc-pur);border:1px solid var(--gris-perle);">
                            <i class="bi bi-box d-block mb-2" style="font-size:1.8rem;color:var(--gold);"></i>
                            <h3 style="font-family:var(--font-title);"><?= count($recentOrders) ?></h3>
                            <p class="text-muted mb-0">Commandes</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4 text-center" style="background:var(--blanc-pur);border:1px solid var(--gris-perle);">
                            <i class="bi bi-bag d-block mb-2" style="font-size:1.8rem;color:var(--gold);"></i>
                            <h3 style="font-family:var(--font-title);"><?= getCartCount() ?></h3>
                            <p class="text-muted mb-0">Articles au panier</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <a href="<?= url('/compte/wishlist') ?>" class="text-decoration-none">
                            <div class="p-4 text-center" style="background:var(--blanc-pur);border:1px solid var(--gris-perle);">
                                <i class="bi bi-heart d-block mb-2" style="font-size:1.8rem;color:var(--gold);"></i>
                                <h3 style="font-family:var(--font-title);color:var(--text);">Wishlist</h3>
                                <p class="text-muted mb-0">Voir mes favoris</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Recent Orders -->
                <h4 style="font-family:var(--font-title);">Dernières commandes</h4>
                <?php if (empty($recentOrders)): ?>
                    <div class="text-center py-4" style="background:var(--blanc-pur);border:1px solid var(--gris-perle);">
                        <i class="bi bi-bag-x d-block mb-2" style="font-size:2rem;color:var(--gris-moyen);"></i>
                        <p class="text-muted">Aucune commande pour le moment.</p>
                        <a href="<?= url('/boutique') ?>" class="btn btn-gold">Commencer vos achats</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr style="background:var(--beige-fonce);color:var(--text);">
                                    <th>N°</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Statut</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td><strong>#<?= $order['id'] ?></strong></td>
                                    <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                                    <td><?= formatPrice($order['total']) ?></td>
                                    <td><?= statusLabel($order['status']) ?></td>
                                    <td><a href="<?= url('/compte/commandes/' . $order['id']) ?>" class="btn btn-sm btn-gold-outline">Détail</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
