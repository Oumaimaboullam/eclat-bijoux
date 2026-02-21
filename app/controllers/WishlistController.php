<?php

require_once APP_PATH . '/models/Wishlist.php';

class WishlistController {

    public function index(): void {
        AuthMiddleware::requireLogin();
        $wishlistModel = new Wishlist();
        $items = $wishlistModel->getByUser(Session::userId());

        $pageTitle = 'Ma wishlist';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/account/wishlist.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function add(): void {
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter.']);
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        if (!$productId) {
            echo json_encode(['success' => false, 'message' => 'Produit invalide.']);
            return;
        }

        $wishlistModel = new Wishlist();
        $added = $wishlistModel->add(Session::userId(), $productId);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => $added ? 'Ajouté à votre wishlist !' : 'Déjà dans votre wishlist.',
        ]);
    }

    public function remove(): void {
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter.']);
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $wishlistModel = new Wishlist();
        $wishlistModel->remove(Session::userId(), $productId);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Retiré de votre wishlist.',
        ]);
    }
}
