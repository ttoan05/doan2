{{-- resources/views/thanhtoan.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        var isLoggedIn = {{ session()->has('user') ? 'true' : 'false' }};
        // Truyền tên từ session (fallback cho lần đầu)
        var userName = @json(session('user')->name ?? session('user')->fullname ?? '');
        // Truyền userId để lưu localStorage riêng cho từng tài khoản
        var userId = @json(session('user')->id ?? '');
    </script>
    <link rel="stylesheet" href="{{ asset('resources/css/thanh.css') }}">

    <title>Document</title>
</head>

<body>
    <header class="page-header">
        <div class="header-content">
            <h1>Giỏ hàng của bạn</h1>

            <!-- Nút menu 3 gạch -->
            <div class="menu-icon" onclick="toggleMenu()">
                ☰
            </div>

            <!-- Menu xổ xuống -->
            <div class="nav-menu" id="navMenu">
                <a href="{{ url('/') }}">Trang chủ</a>

                @if(session()->has('user'))
                    <a href="{{ url('/dangxuat') }}">Đăng xuất</a>
                @else
                    <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
                @endif
            </div>
        </div>
    </header>


    {{-- <div class="checkout-container">
        <div class="order-summary">
            <h3>Tóm tắt đơn hàng</h3>
            <div id="orderItems">
                <!-- Các sản phẩm sẽ được hiển thị ở đây -->
            </div>
        </div>
        <form id="checkoutForm">
            <div class="form-section">
                <h3>Thông tin giao hàng</h3>
                <label for="buyerName">Họ tên người nhận:</label>
                <input type="text" id="buyerName" placeholder="Nhập tên người mua" required value="">

                <label for="phone">Số điện thoại:</label>
                <input type="tel" id="phone" placeholder="Nhập số điện thoại" required>

                <label for="address">Địa chỉ giao hàng:</label>
                <textarea id="address" required></textarea>
            </div>


            <form id="checkoutForm" method="POST" action="{{ url('/checkout') }}">
                @csrf

                <input type="hidden" name="amount" id="amount">

                <div class="form-section">
                <h3>Phương thức thanh toán</h3>

                <label for="paymentMethod">Chọn phương thức:</label>

                <select id="paymentMethod" name="payment_method">
                <option value="cod">Thanh toán khi nhận hàng</option>
                <option value="momo">Ví MoMo</option>
                <option value="vnpay">Chuyển khoản</option>
                
                </select>

                </div>

                <div class="form-section">

                <label for="note">Ghi chú</label>

                <textarea id="note" name="note"></textarea>

                </div>

                <button type="submit">
                Xác nhận thanh toán
                </button>

            </form>

        <div class="success-message" id="successMsg" style="display:none;">
            <h3>✅ Đơn hàng của bạn đã được ghi nhận!</h3>
            <p>Cảm ơn bạn đã mua sắm tại cửa hàng. Chúng tôi sẽ liên hệ với bạn sớm nhất.</p>
            <div>
                <a href="{{ url('/') }}">← Quay lại trang chủ</a>
                <a href="{{ url('/giohang') }}">Xem giỏ hàng</a>
            </div>
        </div>
    </div> --}}
    
   <form id="checkoutForm" method="POST" action="{{ url('/checkout') }}">
        @csrf
        <input type="hidden" name="amount" id="amount">

        <div class="checkout-layout">

            <!-- LEFT -->
            <div class="checkout-left">

                <!-- Thông tin giao hàng -->
                <div class="card">
                    <h3>📦 Thông tin giao hàng</h3>

                    <label for="buyerName">Họ tên người nhận</label>
                    <input type="text" id="buyerName" name="buyerName" required>

                    <label for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" required>

                    <label for="address">Địa chỉ giao hàng</label>
                    <textarea id="address" name="address" required></textarea>
                </div>

                <!-- Phương thức thanh toán -->
                <div class="card">
                    <h3>💳 Phương thức thanh toán</h3>

                    <label for="paymentMethod">Chọn phương thức</label>
                    <select id="paymentMethod" name="payment_method">
                        <option value="cod">Thanh toán khi nhận hàng</option>
                        <option value="momo">Ví MoMo</option>
                        <option value="vnpay">Chuyển khoản</option>
                    </select>

                    <label for="note">Ghi chú</label>
                    <textarea id="note" name="note"></textarea>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="checkout-right">
                <div class="card">
                    <h3>🛒 Đơn hàng của bạn</h3>

                    <div id="orderItems"></div>

                    <div class="total-box">
                        <span>Tổng cộng:</span>
                        <strong id="totalPrice">0đ</strong>
                    </div>

                    <button type="submit" class="btn-checkout">
                        Xác nhận thanh toán
                    </button>
                </div>
            </div>

        </div>
    </form>

    <!-- SUCCESS -->
    <div class="success-message" id="successMsg" style="display:none;">
        <h3>✅ Đơn hàng đã được ghi nhận!</h3>
        <p>Cảm ơn bạn đã mua sắm</p>
        <a href="{{ url('/') }}">Về trang chủ</a>
    </div>


    <footer>© 2025 Bán hàng trên ứng dụng</footer>

    <!-- ---- js ---- -->
    <script>
    const THANH_TOAN_URL = "{{ url('/thanhtoan') }}";
    </script>
    <script src="{{ asset('resources/js/thanhtoan.js') }}"></script>
</body>

</html> 


