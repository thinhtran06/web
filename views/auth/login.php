<!-- views/auth/login.php -->

<div class="login-container" style="max-width: 400px; margin: 50px auto; font-family: Arial;">
    <div class="login-title" style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">
        Đăng nhập vào tài khoản của bạn
    </div>

    <!-- Form đăng nhập -->
    <form action="index.php?controller=user&action=login" method="POST">

        <!-- Nhập tài khoản -->
        <input
            type="text"
            name="email"
            class="input-field"
            placeholder="Email hoặc Số điện thoại"
            required
            style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;"
        >

        <!-- Nhập mật khẩu -->
        <input
            type="password"
            name="password"
            class="input-field"
            placeholder="Mật khẩu"
            required
            style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;"
        >

        <!-- Nút đăng nhập -->
        <button
            type="submit"
            class="login-button"
            style="width: 100%; padding: 10px; background-color: #e74c3c; color: #fff; border: none; border-radius: 5px; font-weight: bold;"
        >
            Đăng nhập
        </button>
    </form>

    <!-- Link quên mật khẩu và đăng ký -->
    <div class="login-links" style="margin-top: 15px; display: flex; justify-content: space-between;">
        <a href="#" style="color: #3498db;">Quên mật khẩu?</a>
        <a href="index.php?controller=user&action=showRegisterForm" style="color: #3498db;">Đăng ký tài khoản</a>
    </div>
</div>
