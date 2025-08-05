<?php
class AdminController
{
    public function __construct()
    {
        // Kiểm tra nếu chưa đăng nhập hoặc không phải admin thì chặn truy cập
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_user'] !== '1') {
            header("Location: index.php?controller=user&action=login");
            exit;
        }
    }

    // Trang dashboard hoặc trang chính admin
    public function index()
    {
        include_once 'views/admin/layouts/header.php';
        include_once 'views/admin/dashboard.php';  // tạo file này ở bước dưới
        include_once 'views/admin/layouts/footer.php';
    }

    public function logout()
{
    // Xóa tất cả session
    session_unset();
    session_destroy();

    // Chuyển hướng về trang chủ (hoặc trang đăng nhập)
    header("Location: index.php");
    exit;
}
    

    // Thêm các phương thức admin khác ở đây
}
