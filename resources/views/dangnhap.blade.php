<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cửa Hàng Thời Trang</title>

    <!-- Swiper CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('resources/css/dangnhap.css') }}" />
</head>

<body>
    <!-- Container chính -->
    <div class="login-container">
        <!-- Ảnh nền -->
        <div class="background-image"></div>

        <div class="container">
            <h2>Đăng Nhập</h2>

            <!-- Form login thật (Laravel xử lý) -->
            <form action="{{ url('/dangnhap') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Tên đăng nhập hoặc Email</label>
                    <input type="text" id="email" name="email" placeholder="Nhập email..." required />
                </div>

                <div class="form-group password-container">
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" placeholder="Nhập mật khẩu..." required />
                    <button type="button" id="togglePassword">Hiện</button>
                </div>

                <div id="error" class="error-message hidden"></div>

                <button type="submit" id="loginButton">Đăng Nhập</button>
            </form>

            <div class="demo-account">
                <strong>Tài khoản demo:</strong><br />
                Email: toan@example.com<br />
                Mật khẩu: 123456
            </div>

            <p class="register-link">
                Chưa có tài khoản? <a href="{{ url('/dangky') }}">Đăng ký</a>
            </p>
        </div>
    </div>

    <!-- Swiper JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="{{ asset('resources/js/dangnhap.js') }}"></script>

    <script>
    // Ẩn/hiện mật khẩu
    const togglePassword = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("password");
    togglePassword.addEventListener("click", () => {
        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);
        togglePassword.textContent = type === "password" ? "Hiện" : "Ẩn";
    });
    </script>
</body>

</html>