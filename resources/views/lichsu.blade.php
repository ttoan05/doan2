<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <script>
        var isLoggedIn = {{ session()->has('user') ? 'true' : 'false' }};
        const API_LICHSU_URL = "{{ url('/api/lichsu') }}";
    </script> --}}
    <link rel="stylesheet" href="{{ asset('resources/css/lichsu.css') }}">
    <title>Lịch sử mua hàng</title>
</head>
<body>
    <div class="header-bar">
        <div class="left-space"></div>

        <h1>Lịch sử mua hàng</h1>

        <!-- Nút 3 gạch -->
        <div class="menu-toggle" onclick="toggleMenu()">&#9776;</div>

        <!-- Menu xổ xuống -->
        <div class="dropdown-menu" id="dropdownMenu">
            <a href="{{ url('/') }}">Trang chủ</a>
            <a href="{{ url('/giohang') }}">Giỏ Hàng</a>

            @if(session()->has('user'))
                <a href="{{ url('/dangxuat') }}">Đăng xuất</a>
            @else
                <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
            @endif
        </div>
    </div>


    <table id="historyTable">
        <thead>
            <tr>
                <th>ID đơn hàng</th>
                <th>Số điện thoại</th>
                <th>Địa chỉ</th>
                <th>Thanh toán</th>
                <th>Tổng tiền</th>
                <th>Ngày đặt</th>
                

            </tr>
        </thead>
        <tbody id="historyContainer">

            @if(!session()->has('user'))
                <tr><td colspan="9" class="empty">Bạn cần <a href="{{ url('/dangnhap') }}">đăng nhập</a> để xem lịch sử mua hàng.</td></tr>
            @else
                <tr><td colspan="9" class="empty">Đang tải dữ liệu...</td></tr>
            @endif
        </tbody>
    </table>

    
    <script>
        const API_LICHSU_URL = "{{ url('/api/lichsu') }}";
        var isLoggedIn = {{ session()->has('user') ? 'true' : 'false' }};
    </script>

    @if(session()->has('user'))
        <script src="{{ asset('resources/js/lichsu.js') }}"></script>
    @endif
</body>
</html>