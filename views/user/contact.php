<div class="container">
    <div class="title">
        <h1>Chào mừng bạn đến với trang Liên hệ của chúng tôi!</h1>
        <p>
            Đây là nơi bạn có thể liên hệ trực tiếp với chúng tôi để chia sẻ câu hỏi, ý kiến hoặc yêu cầu của bạn. 
            Chúng tôi cam kết bảo mật thông tin và luôn sẵn sàng hỗ trợ bạn trong mọi vấn đề liên quan đến sản phẩm của chúng tôi.
        </p>
    </div>

    <h2 style="margin-top: 40px;">Liên hệ trực tiếp</h2>
    <div class="grid">
        <div class="card">
            <h3>Liên hệ</h3>
            <p>TDT SMART</p>
            <p>(+84) 0313-728-397</p>
        </div>
        <div class="card">
            <h3>Địa chỉ</h3>
            <p>19 liền kề 23, Khu đô thị Vân Canh</p>
            <p>Hoài Đức, Nam Từ Liêm, Hà Nội</p>
        </div>
        <div class="card">
            <h3>Tuyển dụng</h3>
            <p>Gửi CV về email: hr@tdtsmart.com</p>
        </div>
        <div class="card">
            <h3>Dịch vụ khách hàng</h3>
            <p>TDT SMART</p>
            <p>(+84) 0313-728-397</p>
        </div>
        <div class="card">
            <h3>Quảng cáo</h3>
            <p>TDT SMART</p>
            <p>(+84) 0313-728-397</p>
        </div>
        <div class="card">
            <h3>Hỗ trợ</h3>
            <p>TDT SMART</p>
            <p>(+84) 0313-728-397</p>
        </div>
    </div>
</div>

<!-- Form liên hệ -->
<div class="containerr">
    <h2>Gửi liên hệ cho chúng tôi</h2>
    <form method="post" action="#">
        <div class="form-group">
            <label for="name">Họ tên*</label>
            <input type="text" id="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email*</label>
            <input type="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="subject">Chủ đề*</label>
            <input type="text" id="subject" required>
        </div>
        <div class="form-group">
            <label for="message">Nội dung</label>
            <textarea id="message" rows="5"></textarea>
        </div>
        <button type="submit" class="btn">Gửi liên hệ</button>
    </form>
</div>

<!-- Bản tin -->
<div class="bantin">
    <div class="bantin_title">
        <h2>Bản tin</h2>
        <p>Đăng ký nhận thông tin mới nhất về sản phẩm và khuyến mãi</p>
    </div>
    <div class="bantin_search">
        <input type="text" placeholder="Nhập email của bạn...">
        <button type="submit">Đăng ký</button>
    </div>
</div>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 1000px;
    margin: auto;
    background: #fff;
    padding: 30px;
}

.title h1 {
    color: #222;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.card {
    background-color: #fff8e1;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.containerr {
    max-width: 600px;
    margin: 40px auto;
    background-color: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.containerr h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #444;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.btn {
    background-color: #ffc107;
    color: #fff;
    border: none;
    padding: 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    width: 100%;
}

.btn:hover {
    background-color: #e0a800;
}

.bantin {
    max-width: 700px;
    margin: 50px auto;
    text-align: center;
    padding: 30px;
    background: #fff3cd;
    border-radius: 10px;
}

.bantin_title h2 {
    margin-bottom: 10px;
}

.bantin_search {
    margin-top: 20px;
    display: flex;
    justify-content: center;
}

.bantin_search input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px 0 0 5px;
    width: 300px;
}

.bantin_search button {
    padding: 10px 20px;
    background-color: #ffc107;
    color: #fff;
    border: none;
    border-radius: 0 5px 5px 0;
    cursor: pointer;
}

.bantin_search button:hover {
    background-color: #e0a800;
}
</style>
