<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng Nhập</title>

    <!-- Swiper CSS -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('resources/css/dangnhap.css') }}" />
</head>

<body>
    <div class="login-container">
        <!-- Ảnh nền -->
        <div class="background-image"></div>

        <div class="container">
            <h2>Đăng Nhập</h2>

            <form action="{{ route('dangnhap.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Tên đăng nhập hoặc Email</label>
                    <input type="text" id="email" name="email" placeholder="Nhập email hoặc tên đăng nhập..."
                        required />
                </div>

               
                

                <div class="form-group password-container">
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" placeholder="Nhập mật khẩu..." required />
                    <button type="button" id="togglePassword">Hiện</button>
                </div>

                <!-- Hiển thị thông báo -->
                @if (session('error'))
                <div class="alert error-message">
                    {{ session('error') }}
                </div>
                @endif

                @if (session('success'))
                <div class="alert success-message">
                    {{ session('success') }}
                </div>
                @endif

                <button type="submit" id="loginButton">Đăng Nhập</button>

            </form>

            <p class="register-link">
                Chưa có tài khoản? <a href="{{ url('/dangky') }}">Đăng ký</a>
            </p>
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="{{ asset('resources/js/dangnhap.js') }}"></script>



</body>

</html>