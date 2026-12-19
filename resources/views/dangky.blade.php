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
    <div class="register-container">
        <div class="background-image"></div>

        <div class="loginForm">
            <h2>Đăng Ký</h2>

            {{-- FORM ĐĂNG KÝ --}}
            <form method="POST" action="{{ route('dangky.post') }}">
                @csrf

                <div class="form-group">
                    <label for="username">Tên tài khoản</label>
                    <input type="text" name="taikhoan" id="username" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="Nhập tài khoản email" required>
                </div>

                <div class="form-group password-container">
                    <label for="password">Mật khẩu</label>
                    <input type="password" name="matkhau" id="password" required>
                    <button type="button" id="togglePassword">Hiện</button>
                </div>

                {{-- Hiển thị thông báo lỗi --}}
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Hiển thị thông báo thành công --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <button type="submit" id="registerButton">Đăng Ký</button>
            </form>

            <p class="register-link">
                Đã có tài khoản?
                <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
            </p>
        </div>
    </div>

    <script src="{{ asset('resources/js/dangky.js') }}"></script>
</body>
</html>
