<?php

class Cart {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getItems(?int $userId = null, ?string $sessionId = null): array {
        if ($userId) {
            $stmt = $this->db->prepare(
                "SELECT ci.*, p.name, p.price, p.stock, p.slug,
                 (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                 FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.user_id = ?"
            );
            $stmt->execute([$userId]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT ci.*, p.name, p.price, p.stock, p.slug,
                 (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                 FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.session_id = ?"
            );
            $stmt->execute([$sessionId]);
        }
        return $stmt->fetchAll();
    }

    public function addItem(?int $userId, ?string $sessionId, int $productId, int $quantity = 1): bool {
        if ($userId) {
            $stmt = $this->db->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);
        } else {
            $stmt = $this->db->prepare("SELECT id, quantity FROM cart_items WHERE session_id = ? AND product_id = ?");
            $stmt->execute([$sessionId, $productId]);
        }

        $existing = $stmt->fetch();
        if ($existing) {
            $stmt = $this->db->prepare("UPDATE cart_items SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$quantity, $existing['id']]);
        } else {
            $stmt = $this->db->prepare(
                "INSERT INTO cart_items (user_id, session_id, product_id, quantity) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$userId, $sessionId, $productId, $quantity]);
        }
        return true;
    }

    public function updateQuantity(int $itemId, int $quantity): void {
        $stmt = $this->db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        $stmt->execute([$quantity, $itemId]);
    }

    public function removeItem(int $itemId): void {
        $stmt = $this->db->prepare("DELETE FROM cart_items WHERE id = ?");
        $stmt->execute([$itemId]);
    }

    public function clear(?int $userId = null, ?string $sessionId = null): void {
        if ($userId) {
            $stmt = $this->db->prepare("DELETE FROM cart_items WHERE user_id = ?");
            $stmt->execute([$userId]);
        } else {
            $stmt = $this->db->prepare("DELETE FROM cart_items WHERE session_id = ?");
            $stmt->execute([$sessionId]);
        }
    }

    public function getTotal(?int $userId = null, ?string $sessionId = null): float {
        $items = $this->getItems($userId, $sessionId);
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function getCount(?int $userId = null, ?string $sessionId = null): int {
        if ($userId) {
            $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?");
            $stmt->execute([$userId]);
        } else {
            $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE session_id = ?");
            $stmt->execute([$sessionId]);
        }
        return (int)$stmt->fetchColumn();
    }

    public function migrateSessionToUser(string $sessionId, int $userId): void {
        $stmt = $this->db->prepare("UPDATE cart_items SET user_id = ?, session_id = NULL WHERE session_id = ?");
        $stmt->execute([$userId, $sessionId]);
    }
}
