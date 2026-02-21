<?php

class Product {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name, c.slug as category_slug
             FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?"
        );
        $stmt->execute([$id]);
        $product = $stmt->fetch() ?: null;
        if ($product) {
            $product['images'] = $this->getImages($id);
        }
        return $product;
    }

    public function findBySlug(string $slug): ?array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name, c.slug as category_slug
             FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ?"
        );
        $stmt->execute([$slug]);
        $product = $stmt->fetch() ?: null;
        if ($product) {
            $product['images'] = $this->getImages($product['id']);
        }
        return $product;
    }

    public function getAll(array $filters = [], int $limit = 12, int $offset = 0): array {
        $where = [];
        $params = [];

        if (!empty($filters['category_id'])) {
            $where[] = "p.category_id = ?";
            $params[] = $filters['category_id'];
        }
        if (!empty($filters['material'])) {
            $where[] = "p.material LIKE ?";
            $params[] = '%' . $filters['material'] . '%';
        }
        if (!empty($filters['stone'])) {
            $where[] = "p.stone LIKE ?";
            $params[] = '%' . $filters['stone'] . '%';
        }
        if (isset($filters['price_max']) && $filters['price_max'] > 0) {
            $where[] = "p.price <= ?";
            $params[] = $filters['price_max'];
        }
        if (!empty($filters['search'])) {
            $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $orderBy = "p.created_at DESC";
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc': $orderBy = "p.price ASC"; break;
                case 'price_desc': $orderBy = "p.price DESC"; break;
                case 'name_asc': $orderBy = "p.name ASC"; break;
                case 'newest': $orderBy = "p.created_at DESC"; break;
            }
        }

        $sql = "SELECT p.*, c.name as category_name,
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                $whereClause ORDER BY $orderBy LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(array $filters = []): int {
        $where = [];
        $params = [];

        if (!empty($filters['category_id'])) {
            $where[] = "category_id = ?";
            $params[] = $filters['category_id'];
        }
        if (!empty($filters['material'])) {
            $where[] = "material LIKE ?";
            $params[] = '%' . $filters['material'] . '%';
        }
        if (!empty($filters['stone'])) {
            $where[] = "stone LIKE ?";
            $params[] = '%' . $filters['stone'] . '%';
        }
        if (isset($filters['price_max']) && $filters['price_max'] > 0) {
            $where[] = "price <= ?";
            $params[] = $filters['price_max'];
        }
        if (!empty($filters['search'])) {
            $where[] = "(name LIKE ? OR description LIKE ?)";
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products $whereClause");
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function getFeatured(int $limit = 8): array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name,
             (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
             FROM products p LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.featured = 1 AND p.stock > 0 ORDER BY p.created_at DESC LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getLatest(int $limit = 4): array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name,
             (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
             FROM products p LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.stock > 0 ORDER BY p.created_at DESC LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getImages(int $productId): array {
        $stmt = $this->db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO products (name, slug, description, price, old_price, material, stone, size_guide, stock, category_id, featured)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['name'],
            $data['slug'] ?? slugify($data['name']),
            $data['description'] ?? null,
            $data['price'],
            $data['old_price'] ?: null,
            $data['material'] ?? null,
            $data['stone'] ?? null,
            $data['size_guide'] ?? null,
            $data['stock'] ?? 0,
            $data['category_id'] ?: null,
            $data['featured'] ?? 0,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void {
        $stmt = $this->db->prepare(
            "UPDATE products SET name=?, slug=?, description=?, price=?, old_price=?,
             material=?, stone=?, size_guide=?, stock=?, category_id=?, featured=? WHERE id=?"
        );
        $stmt->execute([
            $data['name'],
            $data['slug'] ?? slugify($data['name']),
            $data['description'] ?? null,
            $data['price'],
            $data['old_price'] ?: null,
            $data['material'] ?? null,
            $data['stone'] ?? null,
            $data['size_guide'] ?? null,
            $data['stock'] ?? 0,
            $data['category_id'] ?: null,
            $data['featured'] ?? 0,
            $id,
        ]);
    }

    public function delete(int $id): void {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function addImage(int $productId, string $path, bool $isPrimary = false): void {
        $stmt = $this->db->prepare(
            "INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, ?)"
        );
        $stmt->execute([$productId, $path, $isPrimary ? 1 : 0]);
    }

    public function deleteImage(int $imageId): void {
        $stmt = $this->db->prepare("DELETE FROM product_images WHERE id = ?");
        $stmt->execute([$imageId]);
    }

    public function decrementStock(int $productId, int $quantity): void {
        $stmt = $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $stmt->execute([$quantity, $productId, $quantity]);
    }

    public function getMaterials(): array {
        return $this->db->query("SELECT DISTINCT material FROM products WHERE material IS NOT NULL ORDER BY material")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getStones(): array {
        return $this->db->query("SELECT DISTINCT stone FROM products WHERE stone IS NOT NULL ORDER BY stone")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getMaxPrice(): float {
        return (float)$this->db->query("SELECT MAX(price) FROM products")->fetchColumn();
    }

    public function getBestSellers(int $limit = 4): array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name,
             (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image,
             COALESCE(SUM(oi.quantity), 0) as total_sold
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN order_items oi ON p.id = oi.product_id
             GROUP BY p.id ORDER BY total_sold DESC LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}
