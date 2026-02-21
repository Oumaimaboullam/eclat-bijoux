<!DOCTYPE html>
<html lang="<?= Lang::current() ?>" dir="<?= Lang::dir() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Éclat Bijoux') ?> — Éclat Bijoux</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <?php if (Lang::isRtl()): ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php else: ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>
    <link rel="icon" type="image/svg+xml" href="<?= asset('images/favicon.svg') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
    <script>var BASE_URL = '<?= BASE_URL_PATH ?>';</script>
</head>
<body>
<script>
(function(){
    var saved = localStorage.getItem('eb-theme') || 'light';
    document.documentElement.setAttribute('data-theme', saved);
})();
</script>

<!-- Promo Banner -->
<div class="promo-banner-urgent" id="promoBanner">
    <div class="container d-flex justify-content-center align-items-center flex-wrap gap-2">
        <span class="promo-fire">🔥</span>
        <span class="promo-label"><?= Lang::current() === 'ar' ? 'عروض رمضان' : 'Promotion Ramadan' ?></span>
        <span class="promo-sep">—</span>
        <span class="promo-discount"><?= Lang::current() === 'ar' ? 'خصم يصل إلى 30%' : "Jusqu'à -30%" ?></span>
        <span class="promo-sep">—</span>
        <span class="promo-timer-label"><?= Lang::current() === 'ar' ? 'ينتهي خلال' : 'Fin dans' ?></span>
        <span class="promo-timer" id="promoTimer">00:00:00</span>
        <a href="<?= url('/boutique') ?>" class="promo-btn"><?= Lang::current() === 'ar' ? 'تسوق الآن' : 'En profiter' ?></a>
        <button class="promo-close" id="promoClose" aria-label="<?= __('close') ?>">&times;</button>
    </div>
</div>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container d-flex justify-content-between align-items-center">
        <span><i class="bi bi-truck"></i> <?= __('top_shipping') ?> <?= formatPrice(SHIPPING_FREE_THRESHOLD) ?></span>
        <div class="d-flex gap-3">
            <a href="mailto:contact@eclat-bijoux.fr"><i class="bi bi-envelope"></i> <?= __('top_email') ?></a>
            <a href="tel:+33123456789"><i class="bi bi-telephone"></i> <?= __('top_phone') ?></a>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg main-nav sticky-top">
    <div class="container">
        <a class="navbar-brand brand-logo" href="<?= url('/') ?>">
            <span class="brand-name">Éclat</span> <span class="brand-sub">Bijoux</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?= isCurrentPage('/') ? 'active' : '' ?>" href="<?= url('/') ?>"><?= __('nav_home') ?></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= isCurrentSection('/boutique') || isCurrentSection('/categorie') ? 'active' : '' ?>" href="<?= url('/boutique') ?>" role="button" data-bs-toggle="dropdown">
                        <?= __('nav_shop') ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= url('/boutique') ?>"><?= __('nav_all') ?></a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php
                        $navCategories = Database::getInstance()->query("SELECT name, slug FROM categories WHERE parent_id IS NULL ORDER BY name")->fetchAll();
                        foreach ($navCategories as $cat): ?>
                            <li><a class="dropdown-item" href="<?= url('/categorie/' . e($cat['slug'])) ?>"><?= e($cat['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isCurrentPage('/a-propos') ? 'active' : '' ?>" href="<?= url('/a-propos') ?>"><?= __('nav_about') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isCurrentPage('/contact') ? 'active' : '' ?>" href="<?= url('/contact') ?>"><?= __('nav_contact') ?></a>
                </li>
            </ul>
            <div class="nav-icons d-flex align-items-center gap-3">
                <!-- Language Switcher -->
                <div class="dropdown lang-switcher">
                    <button class="lang-toggle" data-bs-toggle="dropdown" title="Langue">
                        <?= Lang::current() === 'fr' ? '🇫🇷' : '🇸🇦' ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end lang-dropdown">
                        <li>
                            <a class="dropdown-item <?= Lang::current() === 'fr' ? 'active' : '' ?>" href="<?= url('/lang/fr') ?>">
                                🇫🇷 Français
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?= Lang::current() === 'ar' ? 'active' : '' ?>" href="<?= url('/lang/ar') ?>">
                                🇸🇦 العربية
                            </a>
                        </li>
                    </ul>
                </div>
                <button class="theme-toggle" id="themeToggle" title="<?= __('nav_dark_mode') ?>">
                    <i class="bi bi-moon-stars"></i><i class="bi bi-sun"></i>
                </button>
                <?php if (Session::isLoggedIn()): ?>
                    <a href="<?= url('/compte/wishlist') ?>" class="nav-icon" title="<?= __('nav_wishlist') ?>"><i class="bi bi-heart"></i></a>
                <?php endif; ?>
                <a href="<?= url('/panier') ?>" class="nav-icon position-relative" title="<?= __('nav_cart') ?>">
                    <i class="bi bi-bag"></i>
                    <?php $cartCount = getCartCount(); ?>
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>
                <?php if (Session::isLoggedIn()): ?>
                    <div class="dropdown">
                        <a class="nav-icon dropdown-toggle" href="#" data-bs-toggle="dropdown" title="<?= __('nav_account') ?>">
                            <i class="bi bi-person"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text fw-bold"><?= e(Session::get('user_name', '')) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= url('/compte') ?>"><i class="bi bi-speedometer2 me-2"></i><?= __('nav_my_space') ?></a></li>
                            <li><a class="dropdown-item" href="<?= url('/compte/commandes') ?>"><i class="bi bi-box me-2"></i><?= __('nav_orders') ?></a></li>
                            <li><a class="dropdown-item" href="<?= url('/compte/wishlist') ?>"><i class="bi bi-heart me-2"></i><?= __('nav_my_wishlist') ?></a></li>
                            <?php if (Session::isAdmin()): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= url('/admin') ?>"><i class="bi bi-gear me-2"></i><?= __('nav_admin') ?></a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= url('/deconnexion') ?>"><i class="bi bi-box-arrow-right me-2"></i><?= __('nav_logout') ?></a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= url('/connexion') ?>" class="nav-icon" title="<?= __('nav_login') ?>"><i class="bi bi-person"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php if ($flash = Session::getFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show m-0 rounded-0 border-0" role="alert">
        <div class="container"><i class="bi bi-check-circle me-2"></i><?= e($flash) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($flash = Session::getFlash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show m-0 rounded-0 border-0" role="alert">
        <div class="container"><i class="bi bi-exclamation-circle me-2"></i><?= e($flash) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
