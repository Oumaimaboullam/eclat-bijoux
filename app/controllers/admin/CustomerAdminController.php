<?php

require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/Order.php';

class CustomerAdminController {

    public function __construct() {
        AdminMiddleware::requireAdmin();
    }

    public function index(): void {
        $userModel = new User();
        $customers = $userModel->getClients(100, 0);

        $pageTitle = 'Gestion des clients';
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/customers/index.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    public function show(string $id): void {
        $userModel = new User();
        $customer = $userModel->findById((int)$id);

        if (!$customer) {
            Session::setFlash('error', 'Client introuvable.');
            redirect('/admin/clients');
        }

        $orderModel = new Order();
        $orders = $orderModel->getByUser((int)$id);

        $pageTitle = 'Client : ' . $customer['name'];
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/customers/show.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }
}
