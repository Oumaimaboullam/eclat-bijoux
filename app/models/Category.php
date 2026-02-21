<?php

class Category {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findBySlug(string $slug): ?array {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    public function getAll(): array {
        return $this->db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
    }

    public function getParentCategories(): array {
        return $this->db->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY name")->fetchAll();
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO categories (name, slug, description, image, parent_id) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['name'],
            $data['slug'] ?? slugify($data['name']),
            $data['description'] ?? null,
            $data['image'] ?? null,
            $data['parent_id'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void {
        $stmt = $this->db->prepare(
            "UPDATE categories SET name = ?, slug = ?, description = ?, image = ?, parent_id = ? WHERE id = ?"
        );
        $stmt->execute([
            $data['name'],
            $data['slug'] ?? slugify($data['name']),
            $data['description'] ?? null,
            $data['image'] ?? null,
            $data['parent_id'] ?? null,
            $id,
        ]);
    }

    public function delete(int $id): void {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function getProductCount(int $categoryId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        return (int)$stmt->fetchColumn();
    }
}
