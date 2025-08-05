<?php
require_once __DIR__ . '/../config/ConnectDatabase.php';

class Variant {
    private $conn;

    public function __construct() {
        $db = new ConnectDatabase();
        $this->conn = $db->getConnection();
    }

    public function getByProductId($productId) {
        $sql = "SELECT * FROM variant WHERE id_product = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
