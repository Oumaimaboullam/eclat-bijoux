<?php

class Review {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByProduct(int $productId): array {
        $stmt = $this->db->prepare(
            "SELECT r.*, u.name as user_name
             FROM reviews r JOIN users u ON r.user_id = u.id
             WHERE r.product_id = ?
             ORDER BY r.created_at DESC"
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getAverageRating(int $productId): ?array {
        $stmt = $this->db->prepare(
            "SELECT AVG(rating) as avg_rating, COUNT(*) as total
             FROM reviews WHERE product_id = ?"
        );
        $stmt->execute([$productId]);
        $row = $stmt->fetch();
        if (!$row || $row['total'] == 0) return null;
        return [
            'average' => round((float)$row['avg_rating'], 1),
            'total'   => (int)$row['total'],
        ];
    }

    public function getRatingBreakdown(int $productId): array {
        $stmt = $this->db->prepare(
            "SELECT rating, COUNT(*) as count FROM reviews WHERE product_id = ? GROUP BY rating ORDER BY rating DESC"
        );
        $stmt->execute([$productId]);
        $rows = $stmt->fetchAll();
        $breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($rows as $row) {
            $breakdown[(int)$row['rating']] = (int)$row['count'];
        }
        return $breakdown;
    }

    public function getAverageRatings(array $productIds): array {
        if (empty($productIds)) return [];
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT product_id, AVG(rating) as avg_rating, COUNT(*) as total
             FROM reviews WHERE product_id IN ($placeholders)
             GROUP BY product_id"
        );
        $stmt->execute($productIds);
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['product_id']] = [
                'average' => round((float)$row['avg_rating'], 1),
                'total'   => (int)$row['total'],
            ];
        }
        return $result;
    }

    public function hasReviewed(int $productId, int $userId): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM reviews WHERE product_id = ? AND user_id = ?"
        );
        $stmt->execute([$productId, $userId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO reviews (product_id, user_id, rating, title, comment) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['product_id'],
            $data['user_id'],
            $data['rating'],
            $data['title'] ?: null,
            $data['comment'] ?: null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM reviews WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }
}
