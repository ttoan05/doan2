<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cửa Hàng Thời Trang </title>
    <!-- Swiper CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('resources/css/dangnhap.css') }}" />
</head>

<body>



    <!-- Slideshow -->
    <div class="login-container">
        <!-- Ảnh nền -->
        <div class="background-image"></div>


        <div class="container">
            <h2>Đăng Nhập</h2>
            <form id="loginForm">
                <div class="form-group">
                    <label for="username">Tên đăng nhập</label>
                    <input type="text" id="username" required />
                </div>
                <div class="form-group password-container">
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" required />
                    <button type="button" id="togglePassword">Hiện</button>
                </div>
                <div id="error" class="error-message hidden"></div>
                <button type="submit" id="loginButton">Đăng Nhập</button>
            </form>
            <div class="demo-account">
                <strong>Tài khoản demo:</strong><br />
                Tên đăng nhập: admin<br />
                Mật khẩu: 123456
            </div>
            <p class="register-link">
                Chưa có tài khoản? <a href="{{ url('/dangky') }}">Đăng ký</a>
            </p>
        </div>

        <!-- Swiper JS CDN -->


        <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
        <script src="{{ asset('resources/js/dangnhap.js') }}"></script>

    </div>
</body>

</html>