<?php

require_once APP_PATH . '/models/Product.php';
require_once APP_PATH . '/models/Category.php';

class ProductAdminController {

    public function __construct() {
        AdminMiddleware::requireAdmin();
    }

    public function index(): void {
        $productModel = new Product();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $products = $productModel->getAll([], $limit, $offset);
        $totalProducts = $productModel->countAll();
        $totalPages = ceil($totalProducts / $limit);

        $pageTitle = 'Gestion des produits';
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/products/index.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    public function create(): void {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $pageTitle = 'Ajouter un produit';
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/products/form.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    public function store(): void {
        $data = $this->getFormData();

        $validator = new Validator();
        $validator->required('name', $data['name'], 'Nom du produit')
                  ->required('price', (string)$data['price'], 'Prix')
                  ->positive('price', (string)$data['price'], 'Le prix');

        if ($validator->hasErrors()) {
            Session::setFlash('error', $validator->firstError());
            redirect('/admin/produits/creer');
        }

        $productModel = new Product();
        $productId = $productModel->create($data);

        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
                $file = [
                    'name'     => $_FILES['images']['name'][$i],
                    'type'     => $_FILES['images']['type'][$i],
                    'tmp_name' => $tmp,
                    'size'     => $_FILES['images']['size'][$i],
                ];
                $path = uploadImage($file);
                if ($path) {
                    $productModel->addImage($productId, $path, $i === 0);
                }
            }
        }

        Session::setFlash('success', 'Produit ajouté avec succès.');
        redirect('/admin/produits');
    }

    public function edit(string $id): void {
        $productModel = new Product();
        $product = $productModel->findById((int)$id);

        if (!$product) {
            Session::setFlash('error', 'Produit introuvable.');
            redirect('/admin/produits');
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $pageTitle = 'Modifier le produit';
        require VIEWS_PATH . '/layouts/admin_layout.php';
        require VIEWS_PATH . '/admin/products/form.php';
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    public function update(string $id): void {
        $data = $this->getFormData();

        $validator = new Validator();
        $validator->required('name', $data['name'], 'Nom du produit')
                  ->required('price', (string)$data['price'], 'Prix')
                  ->positive('price', (string)$data['price'], 'Le prix');

        if ($validator->hasErrors()) {
            Session::setFlash('error', $validator->firstError());
            redirect('/admin/produits/modifier/' . $id);
        }

        $productModel = new Product();
        $productModel->update((int)$id, $data);

        if (!empty($_FILES['images']['name'][0])) {
            $existingImages = $productModel->getImages((int)$id);
            foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
                $file = [
                    'name'     => $_FILES['images']['name'][$i],
                    'type'     => $_FILES['images']['type'][$i],
                    'tmp_name' => $tmp,
                    'size'     => $_FILES['images']['size'][$i],
                ];
                $path = uploadImage($file);
                if ($path) {
                    $productModel->addImage((int)$id, $path, empty($existingImages) && $i === 0);
                }
            }
        }

        Session::setFlash('success', 'Produit mis à jour.');
        redirect('/admin/produits');
    }

    public function delete(string $id): void {
        $productModel = new Product();
        $productModel->delete((int)$id);
        Session::setFlash('success', 'Produit supprimé.');
        redirect('/admin/produits');
    }

    private function getFormData(): array {
        return [
            'name'        => trim($_POST['name'] ?? ''),
            'slug'        => slugify(trim($_POST['name'] ?? '')),
            'description' => trim($_POST['description'] ?? ''),
            'price'       => (float)($_POST['price'] ?? 0),
            'old_price'   => (float)($_POST['old_price'] ?? 0),
            'material'    => trim($_POST['material'] ?? ''),
            'stone'       => trim($_POST['stone'] ?? ''),
            'size_guide'  => trim($_POST['size_guide'] ?? ''),
            'stock'       => (int)($_POST['stock'] ?? 0),
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'featured'    => isset($_POST['featured']) ? 1 : 0,
        ];
    }
}
