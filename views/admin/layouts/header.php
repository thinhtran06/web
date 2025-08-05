<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang quản trị - Admin</title>
    <link rel="stylesheet" href="content/admin/style.css"> <!-- bạn có thể đổi theo đường dẫn thật -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: Arial; background-color: #f4f4f4; margin: 0; }
        .admin-header { background-color: #2c3e50; color: #fff; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .admin-header a { color: #fff; margin-left: 15px; text-decoration: none; }
        .admin-nav { background-color: #34495e; padding: 10px; }
        .admin-nav a { color: #ecf0f1; margin-right: 20px; text-decoration: none; }
        .admin-nav a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="admin-header">
    <div><strong>Admin Dashboard</strong></div>
    <div>
        <a href="index.php">Trang người dùng</a>
        <a href="index.php?controller=user&action=logout">Đăng xuất</a>
    </div>
</div>

<div class="admin-nav">
    <a href="index.php?controller=product&action=index">Quản lý sản phẩm</a>
    <a href="index.php?controller=user&action=index">Quản lý người dùng</a>
    <a href="index.php?controller=order&action=index">Quản lý đơn hàng</a>
</div>

<div class="admin-content" style="padding: 20px;">
