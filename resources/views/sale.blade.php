<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔥 Sale Sập Sàn</title>

    <link href="{{ asset('resources/css/sale.css') }}" rel="stylesheet">
</head>

<body>

<!-- ===== HEADER ===== -->
<header class="header">
    <div class="logo">🔥 Sale Sập Sàn</div>

    <div class="menu-icon" onclick="toggleMenu()">☰</div>

    <div class="dropdown-menu" id="dropdownMenu">
        <a href="{{ url('/') }}">Trang chủ</a>
        @if(session()->has('user'))
            <a href="{{ url('/dangxuat') }}">Đăng xuất</a>
        @else
            <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
        @endif
    </div>
</header>

<!-- ===== MAIN ===== -->
<main class="sale-container">

    <h2 class="sale-title">🔥 Sản phẩm đang Sale (20% – 70%)</h2>
    <div class="countdown-box">
        ⏰ Kết thúc sau:
        <span id="countdown">--:--:--</span>
    </div>


    <div class="product-list">
        @foreach($sanphamSale as $sp)
            <div class="product-card">
                <span class="sale-badge">-{{ $sp->phantram_giam }}%</span>


                <img src="{{ $sp->hinhanh }}" alt="{{ $sp->tensanpham }}">

                <h3>{{ $sp->tensanpham }}</h3>

                @php
                    $giaGoc = $sp->gia;
                    $phantram = $sp->phantram_giam;
                    $giaSale = $giaGoc - ($giaGoc * $phantram / 100);
                @endphp

                <p class="old-price">
                    {{ number_format($giaGoc, 0, ',', '.') }} VNĐ
                </p>

                <p class="price">
                    {{ number_format($giaSale, 0, ',', '.') }} VNĐ
                </p>

                <span class="sale-badge">
                    Flash Sale -{{ $sp->phantram_giam }}%
                </span>




                <a href="{{ url('/sanpham/' . $sp->id . '?from=sale') }}">
                    <button class="btn-buy">Chi tiết sản phẩm</button>
                </a>


            </div>
        @endforeach
    </div>

</main>

<footer>
    © 2025 Shop Thời Trang – Sale mỗi ngày
</footer>


<script>
    window.saleEndTime = {{ $saleEndTime ?? 'null' }};
</script>

<script src="{{ asset('resources/js/sale.js') }}"></script>

</body>
</html>
