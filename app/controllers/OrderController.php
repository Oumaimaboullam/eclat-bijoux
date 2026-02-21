<?php

require_once APP_PATH . '/models/Cart.php';
require_once APP_PATH . '/models/Order.php';
require_once APP_PATH . '/models/Product.php';
require_once APP_PATH . '/models/User.php';

class OrderController {

    public function checkout(): void {
        AuthMiddleware::requireLogin();

        $cartModel = new Cart();
        $items = $cartModel->getItems(Session::userId());

        if (empty($items)) {
            Session::setFlash('error', 'Votre panier est vide.');
            redirect('/panier');
        }

        $userModel = new User();
        $user = $userModel->findById(Session::userId());

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $shippingCost = $subtotal >= SHIPPING_FREE_THRESHOLD ? 0 : SHIPPING_STANDARD_COST;
        $total = $subtotal + $shippingCost;

        $pageTitle = 'Finaliser ma commande';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/cart/checkout.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function placeOrder(): void {
        AuthMiddleware::requireLogin();

        $cartModel = new Cart();
        $items = $cartModel->getItems(Session::userId());

        if (empty($items)) {
            Session::setFlash('error', 'Votre panier est vide.');
            redirect('/panier');
        }

        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        $validator = new Validator();
        $validator->required('address', $address, 'L\'adresse');

        if ($validator->hasErrors()) {
            Session::setFlash('error', $validator->firstError());
            redirect('/commande');
        }

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $shippingCost = $subtotal >= SHIPPING_FREE_THRESHOLD ? 0 : SHIPPING_STANDARD_COST;
        $total = $subtotal + $shippingCost;

        $orderModel = new Order();
        $productModel = new Product();

        $orderId = $orderModel->create([
            'user_id'              => Session::userId(),
            'total'                => $total,
            'shipping_cost'        => $shippingCost,
            'shipping_address'     => $address,
            'shipping_city'        => $city,
            'shipping_postal_code' => $postalCode,
            'notes'                => $notes,
        ]);

        foreach ($items as $item) {
            $orderModel->addItem($orderId, $item['product_id'], $item['quantity'], $item['price']);
            $productModel->decrementStock($item['product_id'], $item['quantity']);
        }

        $cartModel->clear(Session::userId());

        Session::setFlash('success', 'Commande #' . $orderId . ' passée avec succès !');
        redirect('/commande/confirmation/' . $orderId);
    }

    public function confirmation(string $id): void {
        AuthMiddleware::requireLogin();

        $orderModel = new Order();
        $order = $orderModel->findById((int)$id);

        if (!$order || $order['user_id'] !== Session::userId()) {
            redirect('/compte/commandes');
        }

        $pageTitle = 'Confirmation de commande';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/cart/confirmation.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }
}
