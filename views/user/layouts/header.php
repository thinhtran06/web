<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
        }

        .header {
            width: 100%;
            background-color: #fff;
            border-bottom: 1px solid #ddd;
        }

        .header-address {
            background-color: #f1f1f1;
            text-align: center;
            font-size: 13px;
            color: #555;
            padding: 8px 0;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            padding: 10px 20px;
            border-bottom: 1px solid #eee;
        }

        .contact-info {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .contact-info i {
            color: #ff6a00;
        }

        .contact-info span,
        .contact-info a {
            color: #333;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            border-right: 1px solid #ddd;
            padding-right: 10px;
        }

        .nav-links a:last-child {
            border-right: none;
        }

        .header-middle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            height: 40px;
        }

        .logo span {
            font-size: 18px;
            font-weight: bold;
        }

        .search-bar {
            flex: 1;
            display: flex;
            margin: 0 30px;
            border: 1px solid #ddd;
            border-radius: 25px;
            padding: 5px 15px;
        }

        .search-bar input {
            flex: 1;
            border: none;
            outline: none;
        }

        .search-bar i {
            color: #888;
        }

        .icons {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .icons a {
            color: #333;
            text-decoration: none;
            font-size: 18px;
        }

        .icon-badge {
            position: relative;
        }

        .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #ff6a00;
            color: #fff;
            border-radius: 50%;
            font-size: 12px;
            padding: 2px 6px;
        }

        .header-bottom {
            background-color: #f7f7f7;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tp-main-menu-content {
            list-style: none;
            display: flex;
            gap: 25px;
            margin: 0;
            padding: 0;
        }

        .tp-main-menu-content li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .tp-main-menu-content li a:hover {
            color: #ff6600;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header class="header">
        <!-- Dòng địa chỉ và email -->
        <div class="header-address">
            13 P. Trịnh Văn Bô, Xuân Phương, Nam Từ Liêm, Hà Nội - Email: caodang@fpt.edu.vn
        </div>

        <!-- Header top -->
        <div class="header-top">
            <div class="contact-info">
                <span><i class="fa fa-phone"></i> 0123 456 789</span>
                <a href="#">Hỗ trợ</a>
            </div>
            <div class="nav-links">
<!-- layouts/header.php -->
<div class="nav-links">
    <ul>
        <?php if (isset($_SESSION['user'])): ?>
            <li>
                <span>👤 Xin chào, <?= htmlspecialchars($_SESSION['user']['name_user']) ?></span>
            </li>
            <?php if ($_SESSION['user']['role_user'] == 1): ?>
                <li><a href="index.php?controller=admin&action=dashboard">Quản trị</a></li>
            <?php endif; ?>
            <li><a href="index.php?controller=admin&action=logout">Đăng xuất</a></li>
        <?php else: ?>
            <li><a href="index.php?controller=user&action=showLoginForm">Đăng nhập</a></li>
            <li><a href="index.php?controller=user&action=showRegisterForm">Đăng ký</a></li>
        <?php endif; ?>
    </ul>
</div>




            </div>
        </div>

        <!-- Header giữa -->
        <div class="header-middle">
            <div class="logo">
                <img src="content/images/logo.png" alt="Logo">
                <span>Shop của bạn</span>
            </div>
            <form class="search-bar">
                <input type="text" placeholder="Tìm kiếm sản phẩm...">
                <i class="fa fa-search"></i>
            </form>
            <div class="icons">
                <a href="#"><i class="fa fa-user"></i></a>
                <a href="#"><i class="fa fa-heart"></i></a>
                <div class="icon-badge">
                    <a href="#"><i class="fa fa-shopping-cart"></i></a>
                    <span class="badge">3</span>
                </div>
            </div>
        </div>

        <!-- Navbar -->
        <nav class="header-bottom">
    <ul class="tp-main-menu-content">
        <li><a href="/duan5/index.php">Trang chủ</a></li>
        <li><a href="/duan5/index.php?action=products">Sản phẩm</a></li>
        <li><a href="/duan5/index.php?action=about">Giới thiệu</a></li>
        <li><a href="/duan5/index.php?action=contact">Liên hệ</a></li>
    </ul>
</nav>

    </header>
</body>
</html>
