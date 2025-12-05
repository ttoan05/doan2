<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('resources/css/quangcao.css') }}">
    <title>Vận Chuyển & Đánh Giá</title>
</head>

<body>
    <header class="header">
        <h2>Vận Chuyển & Đánh Giá</h2>

        <!-- Nút 3 gạch -->
        <div class="menu-toggle" onclick="toggleMenu()">
            &#9776;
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




    <section>
        <h2>📦 Thông Tin Vận Chuyển</h2>
        <p>Chúng tôi cung cấp dịch vụ giao hàng trên toàn quốc với thời gian giao hàng từ 2–5 ngày làm việc tùy theo khu
            vực. Phí vận chuyển được tính tự động tại bước thanh toán.</p>
        <ul>
            <li>Miễn phí giao hàng cho đơn từ 500.000đ.</li>
            <li>Giao nhanh trong ngày tại TP.HCM (áp dụng cho đơn đặt trước 11h sáng).</li>
            <li>Hỗ trợ đổi trả trong vòng 7 ngày với sản phẩm lỗi.</li>
        </ul>
    </section>

    <section>
        <h2>🌟 Đánh Giá Khách Hàng</h2>

        <div class="review">
            <strong>Mai Linh</strong>
            <p>Sản phẩm tốt, đóng gói kỹ, ship nhanh, 5 sao!</p>
        </div>
        <div class="review">
            <strong>Hoàng Long</strong>
            <p>Giao đúng hẹn, nhân viên nhiệt tình. Rất hài lòng.</p>
        </div>

        <form id="reviewForm">
            <h3>Gửi đánh giá của bạn</h3>
            <input type="text" id="name" placeholder="Tên của bạn" required>
            <textarea id="message" placeholder="Nội dung đánh giá..." rows="4" required></textarea>
            <button type="submit">Gửi đánh giá</button>
        </form>
    </section>

    <footer>
        &copy; 2025 Hệ Thống Bán Hàng Trên Ứng Dụng.
    </footer>

    <!-- ----- js ---- -->
    <script src="{{ asset('resources/js/quangcao.js') }}"></script>

</body>

</html>