<?php
require_once __DIR__ . '/../models/Product.php';

class HomeController {
    public function index() {
        include './views/user/layouts/header.php';
        include './views/user/index.php';
        include './views/user/layouts/footer.php';
    }

    public function products() {
    require_once './models/Product.php';
    $productModel = new Product();
    $products = $productModel->getAll();

    include './views/user/layouts/header.php';
    include './views/user/products.php'; // ✅ KHÔNG CẦN index.php
    include './views/user/layouts/footer.php';
}

      public function about() {
        include './views/user/layouts/header.php';
        include './views/user/about.php';   // ✅ Trang giới thiệu
        include './views/user/layouts/footer.php';
    }

    public function contact() {
        include './views/user/layouts/header.php';
        include './views/user/contact.php'; // ✅ Trang liên hệ
        include './views/user/layouts/footer.php';
    }

   public function productDetail() {
    require_once __DIR__ . '/../models/Product.php';
    require_once __DIR__ . '/../models/Variant.php';

    $productModel = new Product();
    $variantModel = new Variant();

    // Lấy ID sản phẩm từ URL
    $id = $_GET['id'] ?? null;

    if ($id) {
        $product = $productModel->getById($id);
        $variants = $variantModel->getByProductId($id);

        if ($product) {
            include './views/user/layouts/header.php';
            include './views/user/product_detail.php';
            include './views/user/layouts/footer.php';
        } else {
            echo "❌ Không tìm thấy sản phẩm.";
        }
    } else {
        echo "⚠️ Thiếu ID sản phẩm.";
    }
}



}
