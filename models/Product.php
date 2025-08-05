<?php
require_once __DIR__ . '/../config/ConnectDatabase.php';

class Product {
    private $conn;

    public function __construct() {
        $this->conn = (new ConnectDatabase())->getConnection();
    }

    // Lấy toàn bộ sản phẩm
    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM products ORDER BY id_product DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tạo sản phẩm mới
    public function create($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO products (name_product, price_product, price_sale_product, img_product, id_category)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['name_product'],
            $data['price_product'],
            $data['price_sale_product'],
            $data['img_product'],
            $data['id_category']
        ]);
    }

    // Xoá sản phẩm
    public function delete($id_product) {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id_product = ?");
        return $stmt->execute([$id_product]);
    }

    public function getById($id) {
    $sql = "SELECT * FROM products WHERE id_product = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);

}

public function getVariants($productId) {
    $stmt = $this->conn->prepare("SELECT * FROM variant WHERE id_product = ?");
    $stmt->execute([$productId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



}
