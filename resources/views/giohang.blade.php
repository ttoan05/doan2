{{-- resources/views/giohang.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        var isLoggedIn = {{ session()->has('user') ? 'true' : 'false' }};
    </script>
    <link rel="stylesheet" href="{{ asset('resources/css/giohang.css') }}">
    <title>Giỏ Hàng</title>
</head>

<body>
    <header class="cart-header">
    <h2>Giỏ hàng của bạn</h2>

    <!-- Nút 3 gạch -->
    <div class="menu-toggle" onclick="toggleMenu()">
        &#9776; <!-- icon 3 gạch -->
    </div>

    <!-- Menu xổ xuống -->
    <div class="dropdown-menu" id="dropdownMenu">
        <a href="{{ url('/') }}">Trang chủ</a>
        @if(session()->has('user'))
            <a href="{{ url('/dangxuat') }}">Đăng xuất</a>
        @else
            <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
        @endif
    </div>
</header>


    <h2>Danh sách sản phẩm</h2>
    <div class="cart-container">
        <div id="cartItems">
            <!-- Các sản phẩm sẽ được thêm bằng JavaScript -->
        </div>

        <div id="emptyCart" class="empty-cart" style="display: none;">
            <h3>Giỏ hàng trống</h3>
            <p>Bạn chưa có sản phẩm nào trong giỏ hàng.</p>
            <a href="{{ url('/') }}">← Quay lại mua sắm</a>
        </div>

        <div class="cart-total" id="cartTotal">
            Tổng cộng: <span id="totalAmount">0 VNĐ</span>
        </div>

        <a href="{{ url('/thanhtoan') }}" class="checkout-btn" id="checkoutBtn">Thanh toán</a>
    </div>

    <div class="success-message" id="successMsg" style="display:none;">
        <h3>✅ Đơn hàng của bạn đã được ghi nhận!</h3>
        <p>Cảm ơn bạn đã mua sắm tại cửa hàng. Chúng tôi sẽ liên hệ với bạn sớm nhất.</p>
        <div>
            <a href="{{ url('/') }}">← Quay lại trang chủ</a>
            <a href="{{ url('/giohang') }}">Xem giỏ hàng</a>
        </div>
    </div>

    <footer>© 2025 Bán hàng trên ứng dụng</footer>

   
    <script src="{{ asset('resources/js/giohang.js') }}"></script>
    <script>
    function toggleMenu() {
        let menu = document.getElementById("dropdownMenu");
        menu.style.display = (menu.style.display === "block") ? "none" : "block";
    }

    // Ẩn menu khi click ra ngoài
    document.addEventListener("click", function(event) {
        let menu = document.getElementById("dropdownMenu");
        let toggle = document.querySelector(".menu-toggle");

        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            menu.style.display = "none";
        }
    });
</script>


</body>

</html>