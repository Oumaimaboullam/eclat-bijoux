<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Administration') ?> — Éclat Bijoux Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/admin.css') ?>" rel="stylesheet">
    <script>var BASE_URL = '<?= BASE_URL_PATH ?>';</script>
</head>
<body>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <a href="<?= url('/admin') ?>"><i class="bi bi-gem"></i> Éclat Bijoux</a>
            <small>Administration</small>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= url('/admin') ?>" class="sidebar-link <?= isCurrentPage('/admin') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Tableau de bord
            </a>
            <a href="<?= url('/admin/produits') ?>" class="sidebar-link <?= isCurrentSection('/admin/produits') ? 'active' : '' ?>">
                <i class="bi bi-gem"></i> Produits
            </a>
            <a href="<?= url('/admin/categories') ?>" class="sidebar-link <?= isCurrentSection('/admin/categories') ? 'active' : '' ?>">
                <i class="bi bi-grid"></i> Catégories
            </a>
            <a href="<?= url('/admin/commandes') ?>" class="sidebar-link <?= isCurrentSection('/admin/commandes') ? 'active' : '' ?>">
                <i class="bi bi-box-seam"></i> Commandes
            </a>
            <a href="<?= url('/admin/clients') ?>" class="sidebar-link <?= isCurrentSection('/admin/clients') ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Clients
            </a>
            <hr class="sidebar-divider">
            <a href="<?= url('/') ?>" class="sidebar-link"><i class="bi bi-shop"></i> Voir la boutique</a>
            <a href="<?= url('/deconnexion') ?>" class="sidebar-link text-danger"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="admin-main">
        <header class="admin-header">
            <button class="btn btn-sm d-lg-none" id="sidebarToggle"><i class="bi bi-list fs-4"></i></button>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <span class="text-muted">Bonjour, <strong><?= e(Session::get('user_name', 'Admin')) ?></strong></span>
                <a href="<?= url('/compte') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-person"></i></a>
            </div>
        </header>

        <!-- Flash messages -->
        <?php if ($flash = Session::getFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mx-4 mt-3" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= e($flash) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($flash = Session::getFlash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i><?= e($flash) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="admin-content">
