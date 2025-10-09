<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('resources/css/giohang.css') }}">
    <title>Giỏ Hàng</title>
</head>

<body>
    <header>
        <div class="header-nav">
            <div>🛒 Giỏ hàng của bạn</div>
            <div>
                <a href="/webbanquanao">Trang chủ</a>
                <a href="{{ url('/dangxuat') }}">Đăng xuất</a>
            </div>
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
    </div>





    <footer>© 2025 Bán hàng trên ứng dụng - Nhóm 3</footer>

    <!-- --- js --- -->
    <script src="{{ asset('resources/js/giohang.js') }}"></script>
</body>

</html>