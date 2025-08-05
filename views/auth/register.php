<!-- views/auth/register.php -->


<div class="register-container" style="max-width: 500px; margin: 50px auto; font-family: Arial;">
    <div class="register-title" style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">
        Đăng ký tài khoản mới
    </div>

    <form action="index.php?controller=user&action=handleRegister" method="POST">
        <!-- Tên người dùng -->
        <input
            type="text"
            name="name"
            class="input-field"
            placeholder="Họ và tên"
            required
            style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;"
        >

        <!-- Email -->
        <input
            type="email"
            name="email"
            class="input-field"
            placeholder="Email"
            required
            style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;"
        >

        <!-- Mật khẩu -->
        <input
            type="password"
            name="password"
            class="input-field"
            placeholder="Mật khẩu"
            required
            style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;"
        >

        <!-- Nhập lại mật khẩu -->
        <input
            type="password"
            name="confirm_password"
            class="input-field"
            placeholder="Nhập lại mật khẩu"
            required
            style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px;"
        >

        <!-- Nút đăng ký -->
        <button
            type="submit"
            class="register-button"
            style="width: 100%; padding: 10px; background-color: #27ae60; color: #fff; border: none; border-radius: 5px; font-weight: bold;"
        >
            Đăng ký
        </button>
    </form>

    <!-- Link quay lại đăng nhập -->
    <div class="register-links" style="margin-top: 15px; text-align: right;">
        <a href="index.php?controller=user&action=showLoginForm" style="color: #3498db;">Đã có tài khoản? Đăng nhập</a>
    </div>
</div>
