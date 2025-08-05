<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController {

    public function index() {
        $productModel = new Product();
        $products = $productModel->getAll();
        include __DIR__ . '/../views/admin/product_list.php'; // hoặc sửa đúng theo view của bạn
    }

    public function create() {
        include __DIR__ . '/../views/admin/product_create.php'; // tùy bạn tổ chức file
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productModel = new Product();
            $productModel->create([
                'name_product' => $_POST['name_product'] ?? '',
                'price_product' => $_POST['price_product'] ?? '',
                'price_sale_product' => $_POST['price_sale_product'] ?? '',
                'img_product' => $_POST['img_product'] ?? '', // Hoặc xử lý file upload
                'id_category' => $_POST['id_category'] ?? null
            ]);

            header('Location: index.php?controller=product&action=index');
            exit;
        }
    }

    public function delete($id_product) {
        $productModel = new Product();
        $productModel->delete($id_product);

        header('Location: index.php?controller=product&action=index');
        exit;
    }

    
}
