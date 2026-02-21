<?php

require_once APP_PATH . '/models/Order.php';

class OrderAdminController {

    public function __construct() {
        AdminMiddleware::requireAdmin();
    }

    public function index(): void {
        $orderModel = new Order();
        $status = $_GET['status'] ?? null;
        $orders = $orderModel->getAll(50, 0, $status);

        $statusCounts = [
            'all'             => $orderModel->countAll(),
            'en_attente'      => $orderModel->countAll('en_attente'),
            'en_preparation'  => $orderModel->countAll('en_preparation'),
            'expedie'         => $orderModel->countAll('expedie'),
            'livre'           => $orderModel->countAll('livre'),
            'annule'          => $orderModel->countAll('annule'),
        ];

        $pageTitle = 'Gestion des commandes';
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/orders/index.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    public function show(string $id): void {
        $orderModel = new Order();
        $order = $orderModel->findById((int)$id);

        if (!$order) {
            Session::setFlash('error', 'Commande introuvable.');
            redirect('/admin/commandes');
        }

        $pageTitle = 'Commande #' . $order['id'];
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/orders/show.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    public function updateStatus(string $id): void {
        $status = $_POST['status'] ?? '';
        $tracking = trim($_POST['tracking_number'] ?? '');

        $validStatuses = ['en_attente', 'en_preparation', 'expedie', 'livre', 'annule'];
        if (!in_array($status, $validStatuses)) {
            Session::setFlash('error', 'Statut invalide.');
            redirect('/admin/commandes/' . $id);
        }

        $orderModel = new Order();
        $orderModel->updateStatus((int)$id, $status);

        if ($tracking) {
            $orderModel->updateTracking((int)$id, $tracking);
        }

        Session::setFlash('success', 'Statut mis à jour.');
        redirect('/admin/commandes/' . $id);
    }
}
