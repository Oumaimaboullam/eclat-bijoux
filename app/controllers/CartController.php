<?php

require_once APP_PATH . '/models/Cart.php';
require_once APP_PATH . '/models/Product.php';

class CartController {

    public function index(): void {
        $cartModel = new Cart();

        if (Session::isLoggedIn()) {
            $items = $cartModel->getItems(Session::userId());
        } else {
            $items = $cartModel->getItems(null, session_id());
        }

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $shippingCost = $subtotal >= SHIPPING_FREE_THRESHOLD ? 0 : SHIPPING_STANDARD_COST;
        $total = $subtotal + $shippingCost;

        $pageTitle = 'Mon panier';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/cart/index.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function add(): void {
        header('Content-Type: application/json');

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));

        if (!$productId) {
            echo json_encode(['success' => false, 'message' => 'Produit invalide.']);
            return;
        }

        $productModel = new Product();
        $product = $productModel->findById($productId);
        if (!$product || $product['stock'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Stock insuffisant.']);
            return;
        }

        $cartModel = new Cart();
        if (Session::isLoggedIn()) {
            $cartModel->addItem(Session::userId(), null, $productId, $quantity);
            $cartCount = $cartModel->getCount(Session::userId());
        } else {
            $cartModel->addItem(null, session_id(), $productId, $quantity);
            $cartCount = $cartModel->getCount(null, session_id());
        }

        echo json_encode([
            'success'   => true,
            'message'   => 'Produit ajouté au panier !',
            'cartCount' => $cartCount,
        ]);
    }

    public function update(): void {
        header('Content-Type: application/json');

        $itemId = (int)($_POST['item_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));

        if (!$itemId) {
            echo json_encode(['success' => false, 'message' => 'Article invalide.']);
            return;
        }

        $cartModel = new Cart();
        $cartModel->updateQuantity($itemId, $quantity);

        echo json_encode(['success' => true]);
    }

    public function remove(): void {
        header('Content-Type: application/json');

        $itemId = (int)($_POST['item_id'] ?? 0);
        if (!$itemId) {
            echo json_encode(['success' => false]);
            return;
        }

        $cartModel = new Cart();
        $cartModel->removeItem($itemId);

        echo json_encode(['success' => true]);
    }
}
