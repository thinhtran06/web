<?php
class User {
    public static function getConnection() {
        return new PDO("mysql:host=localhost;dbname=duan_m;charset=utf8", "root", "");
    }

    public static function findByEmail($email) {
        $db = self::getConnection();
        $stmt = $db->prepare("SELECT * FROM user WHERE email_user = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($email, $password, $role) {
        $db = self::getConnection();
        $stmt = $db->prepare("INSERT INTO user (email_user, password, role) VALUES (?, ?, ?)");
        return $stmt->execute([$email, $password, $role]);
    }
}
