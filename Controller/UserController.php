<?php

require_once __DIR__ . '/../models/User.php';


class UserController
{
    // Hiển thị form đăng nhập
    public function showLoginForm()
    {
        include __DIR__ . '/../views/user/layouts/header.php';
        include __DIR__ . '/../views/auth/login.php';
        include __DIR__ . '/../views/user/layouts/footer.php';
    }

    // Xử lý đăng nhập
public function login()
{
    // Kiểm tra nếu không phải phương thức POST thì hiển thị form
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        include 'views/auth/login.php';
        return;
    }

    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    $user = User::findByEmail($email);

    if ($user && $password === $user['password_user']) {
        $_SESSION['user'] = $user;

        if ((int)$user['role_user'] == 1) {
            header("Location: index.php?controller=admin&action=dashboard");
        } else {
            header("Location: index.php"); // hoặc trang chủ user
        }
        exit;
    } else {
        $error = "Sai tài khoản hoặc mật khẩu!";
        include 'views/user/login.php'; // Gửi lại thông báo
    }
}



    // Hiển thị form đăng ký
    public function showRegisterForm()
    {
        include 'views/auth/register.php';
    }

    // Xử lý đăng ký (phiên bản cũ, có thể không dùng)
    public function register()
    {
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'] ?? 'user';

        require_once 'Model/User.php';
        User::create($email, $password, $role);
        header("Location: index.php?controller=user&action=showLoginForm");
    }

    // Xử lý đăng ký (dùng trong MVC thủ công)
    public function handleRegister()
    {
       

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = trim($_POST["name"] ?? '');
            $email = trim($_POST["email"] ?? '');
            $password = trim($_POST["password"] ?? '');
            $confirm_password = trim($_POST["confirm_password"] ?? '');

            if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
                echo "Vui lòng điền đầy đủ thông tin.";
                return;
            }

            require_once "config/ConnectDatabase.php";
            $db = new ConnectDatabase();
            $conn = $db->getConnection();

            try {
                // Kiểm tra email đã tồn tại chưa
                $stmt = $conn->prepare("SELECT * FROM user WHERE email_user = ?");
                $stmt->execute([$email]);

                if ($stmt->rowCount() > 0) {
                    echo "Email đã được sử dụng.";
                    return;
                }

                // ✅ Mã hóa mật khẩu trước khi lưu vào database
                // $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $hashedPassword = $password; // Không mã hóa


                // Gán quyền mặc định là user (0 = user, 1 = admin)
                $role = '0'; // 0 là ng dùng ,1 là admin

                // Chèn user mới
               $insert = $conn->prepare("INSERT INTO user (name_user, email_user, password_user, role_user) VALUES (?, ?, ?, ?)");
$insert->execute([$name, $email, $hashedPassword, $role]);

                echo "Đăng ký thành công. <a href='index.php?controller=user&action=showLoginForm'>Đăng nhập</a>";
            } catch (PDOException $e) {
                echo "Lỗi: " . $e->getMessage();
            }
        }
    }

public function logout()
{
    session_destroy(); // Xoá toàn bộ session
    header('Location: index.php'); // Chuyển hướng về trang chủ
    exit(); // Đảm bảo dừng toàn bộ xử lý sau khi chuyển hướng
}


}
