<?php
class ConnectDatabase {
    private $host = "localhost";
    private $db = "duan_m";
    private $user = "root";
    private $pass = "";
    private $conn;

    public function getConnection() {
        if (!$this->conn) {
            try {
                $this->conn = new PDO(
                    "mysql:host={$this->host};dbname={$this->db};charset=utf8",
                    $this->user,
                    $this->pass
                );
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Lỗi kết nối DB: " . $e->getMessage());
            }
        }
        return $this->conn;
    }
}
