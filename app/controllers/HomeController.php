<?php

require_once APP_PATH . '/models/Product.php';
require_once APP_PATH . '/models/Category.php';

class HomeController {
    public function index(): void {
        $productModel = new Product();
        $categoryModel = new Category();

        $featuredProducts = $productModel->getFeatured(8);
        $latestProducts = $productModel->getLatest(4);
        $categories = $categoryModel->getParentCategories();

        $pageTitle = 'Accueil';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/home.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }
}
