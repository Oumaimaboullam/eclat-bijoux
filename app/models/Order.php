<?php

class Order {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT o.*, u.name as user_name, u.email as user_email
             FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?"
        );
        $stmt->execute([$id]);
        $order = $stmt->fetch() ?: null;
        if ($order) {
            $order['items'] = $this->getItems($id);
        }
        return $order;
    }

    public function getItems(int $orderId): array {
        $stmt = $this->db->prepare(
            "SELECT oi.*, p.name as product_name, p.slug as product_slug,
             (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as product_image
             FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?"
        );
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, notes)
             VALUES (?, ?, ?, 'en_attente', ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['user_id'],
            $data['total'],
            $data['shipping_cost'],
            $data['shipping_address'],
            $data['shipping_city'] ?? null,
            $data['shipping_postal_code'] ?? null,
            $data['notes'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function addItem(int $orderId, int $productId, int $quantity, float $unitPrice): void {
        $stmt = $this->db->prepare(
            "INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$orderId, $productId, $quantity, $unitPrice]);
    }

    public function updateStatus(int $id, string $status): void {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }

    public function updateTracking(int $id, string $trackingNumber): void {
        $stmt = $this->db->prepare("UPDATE orders SET tracking_number = ? WHERE id = ?");
        $stmt->execute([$trackingNumber, $id]);
    }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT o.*, COUNT(oi.id) as item_count
             FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id
             WHERE o.user_id = ? GROUP BY o.id ORDER BY o.created_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getAll(int $limit = 50, int $offset = 0, ?string $status = null): array {
        $where = '';
        $params = [];
        if ($status) {
            $where = 'WHERE o.status = ?';
            $params[] = $status;
        }
        $params[] = $limit;
        $params[] = $offset;
        $stmt = $this->db->prepare(
            "SELECT o.*, u.name as user_name, u.email as user_email, COUNT(oi.id) as item_count
             FROM orders o LEFT JOIN users u ON o.user_id = u.id
             LEFT JOIN order_items oi ON o.id = oi.order_id
             $where GROUP BY o.id ORDER BY o.created_at DESC LIMIT ? OFFSET ?"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(?string $status = null): int {
        if ($status) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM orders WHERE status = ?");
            $stmt->execute([$status]);
            return (int)$stmt->fetchColumn();
        }
        return (int)$this->db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    public function getTotalRevenue(): float {
        return (float)$this->db->query(
            "SELECT COALESCE(SUM(total), 0) FROM orders WHERE status != 'annule'"
        )->fetchColumn();
    }

    public function getRevenueByMonth(int $months = 6): array {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month,
                    SUM(total) as revenue, COUNT(*) as order_count
             FROM orders WHERE status != 'annule'
             AND created_at >= DATE_SUB(NOW(), INTERVAL ? MONTH)
             GROUP BY month ORDER BY month"
        );
        $stmt->execute([$months]);
        return $stmt->fetchAll();
    }

    public function getAverageOrderValue(): float {
        return (float)$this->db->query(
            "SELECT COALESCE(AVG(total), 0) FROM orders WHERE status != 'annule'"
        )->fetchColumn();
    }

    public function getRecentOrders(int $limit = 5): array {
        $stmt = $this->db->prepare(
            "SELECT o.*, u.name as user_name
             FROM orders o LEFT JOIN users u ON o.user_id = u.id
             ORDER BY o.created_at DESC LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}
