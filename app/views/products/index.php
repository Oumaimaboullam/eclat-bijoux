<!-- Breadcrumb -->
<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Accueil</a></li>
                <li class="breadcrumb-item active">Boutique</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-lg-3">
                <form id="filter-form" method="get" action="<?= url('/boutique') ?>">
                    <!-- Search -->
                    <div class="filter-section">
                        <h5><i class="bi bi-search me-2"></i>Rechercher</h5>
                        <input type="text" name="q" class="form-control" placeholder="Nom du bijou..." value="<?= e($_GET['q'] ?? '') ?>">
                    </div>

                    <!-- Categories -->
                    <div class="filter-section">
                        <h5><i class="bi bi-grid me-2"></i>Catégories</h5>
                        <?php foreach ($categories as $cat): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="category" id="cat-<?= $cat['id'] ?>"
                                   value="<?= $cat['id'] ?>" <?= (($_GET['category'] ?? '') == $cat['id']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="cat-<?= $cat['id'] ?>"><?= e($cat['name']) ?></label>
                        </div>
                        <?php endforeach; ?>
                        <?php if (!empty($_GET['category'])): ?>
                        <a href="<?= url('/boutique') ?>" class="text-muted small"><i class="bi bi-x"></i> Effacer le filtre</a>
                        <?php endif; ?>
                    </div>

                    <!-- Price Range -->
                    <div class="filter-section price-range">
                        <h5><i class="bi bi-currency-euro me-2"></i>Budget Maximum</h5>
                        <input type="range" id="price-range" name="price_max" min="0" max="<?= ceil($maxPrice) ?>"
                               value="<?= $_GET['price_max'] ?? ceil($maxPrice) ?>" step="50">
                        <div class="d-flex justify-content-between mt-2">
                            <span class="small text-muted">0 €</span>
                            <span class="small fw-bold" id="price-display"><?= number_format($_GET['price_max'] ?? $maxPrice, 0, ',', ' ') ?> €</span>
                        </div>
                    </div>

                    <!-- Materials -->
                    <?php if (!empty($materials)): ?>
                    <div class="filter-section">
                        <h5><i class="bi bi-palette me-2"></i>Matériaux</h5>
                        <select name="material" class="form-select form-select-sm">
                            <option value="">Tous les matériaux</option>
                            <?php foreach ($materials as $mat): ?>
                            <option value="<?= e($mat) ?>" <?= ($_GET['material'] ?? '') === $mat ? 'selected' : '' ?>><?= e($mat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <!-- Stones -->
                    <?php if (!empty($stones)): ?>
                    <div class="filter-section">
                        <h5><i class="bi bi-diamond me-2"></i>Pierres</h5>
                        <select name="stone" class="form-select form-select-sm">
                            <option value="">Toutes les pierres</option>
                            <?php foreach ($stones as $s): ?>
                            <option value="<?= e($s) ?>" <?= ($_GET['stone'] ?? '') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <button type="submit" class="btn btn-gold w-100">Appliquer les filtres</button>
                </form>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p class="text-muted mb-0"><?= $totalProducts ?> bijou<?= $totalProducts > 1 ? 'x' : '' ?> trouvé<?= $totalProducts > 1 ? 's' : '' ?></p>
                    <select class="form-select form-select-sm" style="width:auto;" onchange="location.href=this.value">
                        <option value="<?= url('/boutique') ?>?sort=newest&<?= http_build_query(array_diff_key($_GET, ['sort'=>'','page'=>''])) ?>" <?= ($_GET['sort'] ?? '') === 'newest' ? 'selected' : '' ?>>Plus récents</option>
                        <option value="<?= url('/boutique') ?>?sort=price_asc&<?= http_build_query(array_diff_key($_GET, ['sort'=>'','page'=>''])) ?>" <?= ($_GET['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Prix croissant</option>
                        <option value="<?= url('/boutique') ?>?sort=price_desc&<?= http_build_query(array_diff_key($_GET, ['sort'=>'','page'=>''])) ?>" <?= ($_GET['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                        <option value="<?= url('/boutique') ?>?sort=name_asc&<?= http_build_query(array_diff_key($_GET, ['sort'=>'','page'=>''])) ?>" <?= ($_GET['sort'] ?? '') === 'name_asc' ? 'selected' : '' ?>>Nom A-Z</option>
                    </select>
                </div>

                <?php if (empty($products)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-search" style="font-size:3rem;color:var(--gris-moyen);"></i>
                        <h4 class="mt-3">Aucun bijou trouvé</h4>
                        <p class="text-muted">Essayez de modifier vos critères de recherche.</p>
                        <a href="<?= url('/boutique') ?>" class="btn btn-gold">Voir tous les bijoux</a>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($products as $product): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="product-card fade-in">
                                <?php if ($product['old_price']): ?>
                                    <span class="product-badge">Promo</span>
                                <?php endif; ?>
                                <?php if ($product['stock'] <= 0): ?>
                                    <span class="product-badge out-of-stock">Épuisé</span>
                                <?php endif; ?>
                                <div class="card-img-wrapper">
                                    <?php $img = safeImage($product['primary_image']); ?>
                                    <?php if ($img): ?>
                                        <img src="<?= $img ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                                    <?php else: ?>
                                        <div style="width:100%;height:100%;background:var(--gris-perle);display:flex;align-items:center;justify-content:center;">
                                            <i class="bi bi-gem" style="font-size:3rem;color:var(--gris-moyen);"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="card-overlay">
                                        <?php if ($product['stock'] > 0): ?>
                                        <button class="icon-btn btn-add-cart" data-product-id="<?= $product['id'] ?>" title="Ajouter au panier">
                                            <i class="bi bi-bag-plus"></i>
                                        </button>
                                        <?php endif; ?>
                                        <a href="<?= url('/boutique/' . e($product['slug'])) ?>" class="icon-btn" title="Voir le détail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (Session::isLoggedIn()): ?>
                                        <button class="icon-btn btn-wishlist" data-product-id="<?= $product['id'] ?>" data-action="ajouter" title="Wishlist">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="card-category"><?= e($product['category_name'] ?? '') ?></div>
                                    <h5 class="card-title"><a href="<?= url('/boutique/' . e($product['slug'])) ?>"><?= e($product['name']) ?></a></h5>
                                    <?php if (isset($ratingsMap[$product['id']])): ?>
                                    <div class="card-rating">
                                        <?= renderStars($ratingsMap[$product['id']]['average']) ?>
                                        <span class="card-rating-count">(<?= $ratingsMap[$product['id']]['total'] ?>)</span>
                                    </div>
                                    <?php endif; ?>
                                    <div class="card-price">
                                        <?php if ($product['old_price']): ?>
                                            <span class="old-price"><?= formatPrice($product['old_price']) ?></span>
                                        <?php endif; ?>
                                        <?= formatPrice($product['price']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <nav class="mt-5 d-flex justify-content-center">
                        <ul class="pagination">
                            <?php if ($page > 1): ?>
                                <li class="page-item"><a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">&laquo;</a></li>
                            <?php endif; ?>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            <?php if ($page < $totalPages): ?>
                                <li class="page-item"><a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">&raquo;</a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
