<?php
require_once __DIR__ . '/../models/Category.php';


class Category {
    // Add your properties and other methods here

    // Lấy tất cả danh mục
    public function getAll() {
        // Giả sử bạn đã có kết nối PDO $conn
        // Thay thế bằng logic truy vấn thực tế của bạn
        $conn = new PDO('mysql:host=localhost;dbname=your_db', 'username', 'password');
        $stmt = $conn->query('SELECT * FROM categories');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
class CategoryController {

    // Hiển thị danh sách danh mục
    public function index() {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        include __DIR__ . '/../views/categories/index.php';
    }

    // Hiển thị form thêm danh mục
    public function create() {
        include __DIR__ . '/../views/categories/create.php';
    }

    // Xử lý thêm danh mục
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';

            $categoryModel = new Category();
            $categoryModel->create($name);

            header('Location: category.php?action=index');
            exit;
        }
    }

    // Xóa danh mục
    public function delete($id) {
        $categoryModel = new Category();
        $categoryModel->delete($id);

        header('Location: category.php?action=index');
        exit;
    }
}
