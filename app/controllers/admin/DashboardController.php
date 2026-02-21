<?php

require_once APP_PATH . '/models/Order.php';
require_once APP_PATH . '/models/Product.php';
require_once APP_PATH . '/models/User.php';

class DashboardController {

    public function __construct() {
        AdminMiddleware::requireAdmin();
    }

    public function index(): void {
        $orderModel = new Order();
        $productModel = new Product();
        $userModel = new User();

        $totalRevenue = $orderModel->getTotalRevenue();
        $totalOrders = $orderModel->countAll();
        $pendingOrders = $orderModel->countAll('en_attente');
        $totalClients = $userModel->countAll();
        $averageOrder = $orderModel->getAverageOrderValue();
        $recentOrders = $orderModel->getRecentOrders(8);
        $bestSellers = $productModel->getBestSellers(5);
        $revenueByMonth = $orderModel->getRevenueByMonth(6);

        $db = Database::getInstance();
        $lowStock = $db->query("SELECT id, name, stock FROM products WHERE stock <= 3 AND stock > 0 ORDER BY stock ASC LIMIT 5")->fetchAll();
        $outOfStock = (int)$db->query("SELECT COUNT(*) FROM products WHERE stock = 0")->fetchColumn();

        $pageTitle = 'Tableau de bord';
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/dashboard.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }
}
