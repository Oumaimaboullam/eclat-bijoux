<?php

require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/Order.php';

class AccountController {

    public function __construct() {
        AuthMiddleware::requireLogin();
    }

    public function dashboard(): void {
        $userModel = new User();
        $orderModel = new Order();
        $user = $userModel->findById(Session::userId());
        $recentOrders = $orderModel->getByUser(Session::userId());
        $recentOrders = array_slice($recentOrders, 0, 5);

        $pageTitle = 'Mon espace';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/account/dashboard.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function orders(): void {
        $orderModel = new Order();
        $orders = $orderModel->getByUser(Session::userId());

        $pageTitle = 'Mes commandes';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/account/orders.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function orderDetail(string $id): void {
        $orderModel = new Order();
        $order = $orderModel->findById((int)$id);

        if (!$order || $order['user_id'] !== Session::userId()) {
            Session::setFlash('error', 'Commande introuvable.');
            redirect('/compte/commandes');
        }

        $pageTitle = 'Commande #' . $order['id'];
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/account/order_detail.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function profile(): void {
        $userModel = new User();
        $user = $userModel->findById(Session::userId());

        $pageTitle = 'Mon profil';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/account/profile.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function updateProfile(): void {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $postal_code = trim($_POST['postal_code'] ?? '');

        $validator = new Validator();
        $validator->required('name', $name, 'Nom');

        if ($validator->hasErrors()) {
            Session::setFlash('error', $validator->firstError());
            redirect('/compte/profil');
        }

        $userModel = new User();
        $userModel->update(Session::userId(), [
            'name'        => $name,
            'phone'       => $phone,
            'address'     => $address,
            'city'        => $city,
            'postal_code' => $postal_code,
        ]);

        Session::set('user_name', $name);
        Session::setFlash('success', 'Profil mis à jour.');
        redirect('/compte/profil');
    }
}
