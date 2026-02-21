<?php

require_once APP_PATH . '/models/Category.php';

class CategoryAdminController {

    public function __construct() {
        AdminMiddleware::requireAdmin();
    }

    public function index(): void {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        foreach ($categories as &$cat) {
            $cat['product_count'] = $categoryModel->getProductCount($cat['id']);
        }

        $pageTitle = 'Gestion des catégories';
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/categories/index.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    public function create(): void {
        $categoryModel = new Category();
        $parentCategories = $categoryModel->getParentCategories();

        $pageTitle = 'Ajouter une catégorie';
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/categories/form.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    public function store(): void {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $parentId = (int)($_POST['parent_id'] ?? 0) ?: null;

        $validator = new Validator();
        $validator->required('name', $name, 'Nom de la catégorie');
        if ($validator->hasErrors()) {
            Session::setFlash('error', $validator->firstError());
            redirect('/admin/categories/creer');
        }

        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $image = uploadImage($_FILES['image']);
        }

        $categoryModel = new Category();
        $categoryModel->create([
            'name'        => $name,
            'slug'        => slugify($name),
            'description' => $description,
            'image'       => $image,
            'parent_id'   => $parentId,
        ]);

        Session::setFlash('success', 'Catégorie créée.');
        redirect('/admin/categories');
    }

    public function edit(string $id): void {
        $categoryModel = new Category();
        $category = $categoryModel->findById((int)$id);

        if (!$category) {
            Session::setFlash('error', 'Catégorie introuvable.');
            redirect('/admin/categories');
        }

        $parentCategories = $categoryModel->getParentCategories();

        $pageTitle = 'Modifier la catégorie';
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/categories/form.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    public function update(string $id): void {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $parentId = (int)($_POST['parent_id'] ?? 0) ?: null;

        $validator = new Validator();
        $validator->required('name', $name, 'Nom de la catégorie');
        if ($validator->hasErrors()) {
            Session::setFlash('error', $validator->firstError());
            redirect('/admin/categories/modifier/' . $id);
        }

        $categoryModel = new Category();
        $existing = $categoryModel->findById((int)$id);
        $image = $existing['image'];

        if (!empty($_FILES['image']['name'])) {
            $newImage = uploadImage($_FILES['image']);
            if ($newImage) $image = $newImage;
        }

        $categoryModel->update((int)$id, [
            'name'        => $name,
            'slug'        => slugify($name),
            'description' => $description,
            'image'       => $image,
            'parent_id'   => $parentId,
        ]);

        Session::setFlash('success', 'Catégorie mise à jour.');
        redirect('/admin/categories');
    }

    public function delete(string $id): void {
        $categoryModel = new Category();
        $categoryModel->delete((int)$id);
        Session::setFlash('success', 'Catégorie supprimée.');
        redirect('/admin/categories');
    }
}
