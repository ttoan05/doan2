<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng Ký Tài Khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('resources/css/dangky.css') }}" />
</head>

<body>



    <!-- Slideshow -->

    <div class="register-container">
        <!-- Background image -->
        <div class="background-image"></div>

        <!-- Form đăng ký -->
        <div class="form-box">
            <h2>Đăng Ký</h2>
            <form id="registerForm">
                <div class="form-group">
                    <label for="username">Tên tài khoản</label>
                    <input type="text" id="username" name="username" required />
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required />
                </div>

                <div class="form-group password-container">
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" required />
                    <button type="button" id="togglePassword">Hiện</button>
                </div>

                <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" placeholder="Ví dụ: 0912345678"
                        required />
                </div>

                <div id="error" class="error-message hidden"></div>

                <button type="submit" id="registerButton">Đăng Ký</button>
            </form>

            <p class="register-link">
                Đã có tài khoản? <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
            </p>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="{{ asset('resources/js/dangky.js') }}"></script>
</body>

</html>