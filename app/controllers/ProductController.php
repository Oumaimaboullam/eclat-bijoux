<?php

require_once APP_PATH . '/models/Product.php';
require_once APP_PATH . '/models/Category.php';

class ProductController {

    public function index(): void {
        $productModel = new Product();
        $categoryModel = new Category();

        $filters = [
            'category_id' => $_GET['category'] ?? null,
            'material'    => $_GET['material'] ?? null,
            'stone'       => $_GET['stone'] ?? null,
            'price_max'   => $_GET['price_max'] ?? null,
            'search'      => $_GET['q'] ?? null,
            'sort'        => $_GET['sort'] ?? null,
        ];

        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $limit;

        $products = $productModel->getAll($filters, $limit, $offset);
        $totalProducts = $productModel->countAll($filters);
        $totalPages = ceil($totalProducts / $limit);

        $categories = $categoryModel->getAll();
        $materials = $productModel->getMaterials();
        $stones = $productModel->getStones();
        $maxPrice = $productModel->getMaxPrice();

        require_once APP_PATH . '/models/Review.php';
        $reviewModel = new Review();
        $productIds = array_column($products, 'id');
        $ratingsMap = $reviewModel->getAverageRatings($productIds);

        $pageTitle = 'Boutique';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/products/index.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function show(string $slug): void {
        $productModel = new Product();
        $product = $productModel->findBySlug($slug);

        if (!$product) {
            http_response_code(404);
            require VIEWS_PATH . '/layouts/header.php';
            echo '<main class="container py-5 text-center"><h1>Produit introuvable</h1><a href="/boutique" class="btn btn-gold mt-3">Retour à la boutique</a></main>';
            require VIEWS_PATH . '/layouts/footer.php';
            return;
        }

        $relatedProducts = $productModel->getAll(
            ['category_id' => $product['category_id']], 4, 0
        );
        $relatedProducts = array_filter($relatedProducts, fn($p) => $p['id'] !== $product['id']);
        $relatedProducts = array_slice($relatedProducts, 0, 4);

        $inWishlist = false;
        if (Session::isLoggedIn()) {
            require_once APP_PATH . '/models/Wishlist.php';
            $wishlistModel = new Wishlist();
            $inWishlist = $wishlistModel->isInWishlist(Session::userId(), $product['id']);
        }

        require_once APP_PATH . '/models/Review.php';
        $reviewModel = new Review();
        $reviews = $reviewModel->getByProduct($product['id']);
        $ratingInfo = $reviewModel->getAverageRating($product['id']);
        $ratingBreakdown = $reviewModel->getRatingBreakdown($product['id']);
        $hasReviewed = Session::isLoggedIn() ? $reviewModel->hasReviewed($product['id'], Session::userId()) : false;

        $pageTitle = $product['name'];
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/products/show.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function byCategory(string $slug): void {
        $categoryModel = new Category();
        $category = $categoryModel->findBySlug($slug);

        if (!$category) {
            http_response_code(404);
            require VIEWS_PATH . '/layouts/header.php';
            echo '<main class="container py-5 text-center"><h1>Catégorie introuvable</h1></main>';
            require VIEWS_PATH . '/layouts/footer.php';
            return;
        }

        $_GET['category'] = $category['id'];
        $this->index();
    }
}
