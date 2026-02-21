<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/compte') ?>">Mon espace</a></li>
                <li class="breadcrumb-item active">Mes commandes</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <h2 class="mb-4" style="font-family:var(--font-title);">Mes Commandes</h2>

        <?php if (empty($orders)): ?>
            <div class="text-center py-5" style="background:var(--blanc-pur);border:1px solid var(--gris-perle);">
                <i class="bi bi-bag-x" style="font-size:3rem;color:var(--gris-moyen);"></i>
                <h4 class="mt-3">Aucune commande</h4>
                <p class="text-muted">Vous n'avez pas encore passé de commande.</p>
                <a href="<?= url('/boutique') ?>" class="btn btn-gold">Découvrir nos bijoux</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr style="background:var(--beige-fonce);color:var(--text);">
                            <th class="border-0">Commande</th>
                            <th class="border-0">Date</th>
                            <th class="border-0">Articles</th>
                            <th class="border-0">Total</th>
                            <th class="border-0">Statut</th>
                            <th class="border-0"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                            <td><?= $order['item_count'] ?> article<?= $order['item_count'] > 1 ? 's' : '' ?></td>
                            <td class="fw-bold"><?= formatPrice($order['total']) ?></td>
                            <td><?= statusLabel($order['status']) ?></td>
                            <td><a href="<?= url('/compte/commandes/' . $order['id']) ?>" class="btn btn-sm btn-gold-outline">Voir</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>
