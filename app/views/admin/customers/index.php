<h2 style="font-family:var(--font-title);">Clients</h2>
<p class="text-muted mb-4"><?= count($customers) ?> client<?= count($customers) > 1 ? 's' : '' ?> enregistré<?= count($customers) > 1 ? 's' : '' ?></p>

<div class="table-responsive admin-table">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>E-mail</th>
                <th>Téléphone</th>
                <th>Inscription</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $c): ?>
            <tr>
                <td>#<?= $c['id'] ?></td>
                <td><strong><?= e($c['name']) ?></strong></td>
                <td><?= e($c['email']) ?></td>
                <td><?= e($c['phone'] ?? '—') ?></td>
                <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                <td>
                    <a href="<?= url('/admin/clients/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
