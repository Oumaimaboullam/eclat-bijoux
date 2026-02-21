<?php

require_once APP_PATH . '/models/Review.php';
require_once APP_PATH . '/models/Product.php';

class ReviewController {

    public function store(): void {
        AuthMiddleware::requireLogin();

        $productId = (int)($_POST['product_id'] ?? 0);
        $rating    = (int)($_POST['rating'] ?? 0);
        $title     = trim($_POST['title'] ?? '');
        $comment   = trim($_POST['comment'] ?? '');

        $productModel = new Product();
        $product = $productModel->findById($productId);

        if (!$product) {
            Session::setFlash('error', 'Produit introuvable.');
            redirect('/boutique');
        }

        if ($rating < 1 || $rating > 5) {
            Session::setFlash('error', 'Veuillez sélectionner une note entre 1 et 5 étoiles.');
            redirect('/boutique/' . $product['slug'] . '#reviews');
        }

        $reviewModel = new Review();

        if ($reviewModel->hasReviewed($productId, Session::userId())) {
            Session::setFlash('error', 'Vous avez déjà donné votre avis sur ce produit.');
            redirect('/boutique/' . $product['slug'] . '#reviews');
        }

        $reviewModel->create([
            'product_id' => $productId,
            'user_id'    => Session::userId(),
            'rating'     => $rating,
            'title'      => $title,
            'comment'    => $comment,
        ]);

        Session::setFlash('success', 'Merci pour votre avis !');
        redirect('/boutique/' . $product['slug'] . '#reviews');
    }

    public function delete(): void {
        AuthMiddleware::requireLogin();

        $reviewId  = (int)($_POST['review_id'] ?? 0);
        $slug      = $_POST['product_slug'] ?? '';

        $reviewModel = new Review();
        $reviewModel->delete($reviewId, Session::userId());

        Session::setFlash('success', 'Avis supprimé.');
        redirect('/boutique/' . e($slug) . '#reviews');
    }
}
