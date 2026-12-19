{{-- resources/views/chitiet.blade.php --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        var isLoggedIn = {{ session()->has('user') ? 'true' : 'false' }};
    </script>
    <link href="{{ asset('resources/css/trangchu.css') }}" rel="stylesheet">
    {{-- <link href="{{ asset('resources/css/thanhtoan.css') }}" rel="stylesheet">
    <link href="{{ asset('resources/css/quangcao.css') }}" rel="stylesheet"> --}}
    <!-- CSS riêng cho trang chi tiết sản phẩm -->
    <link href="{{ asset('resources/css/chitietsp.css') }}" rel="stylesheet">
    @php use Illuminate\Support\Str; @endphp
    <title>{{ $sanpham->tensanpham }} - THOITRANGSHOP</title>
</head>
<body>
    <!-- Header giống welcome.blade.php -->
   <header>
        <div class="logo">THOITRANGSHOP</div>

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


    <!-- Nội dung chi tiết sản phẩm -->
   

<div class="product-detail-container">
    <div class="product-image">
        @php
            $firstImage = $mausac[0]->hinhanh ?? $sanpham->hinhanh;
            $firstImageUrl = Str::startsWith($firstImage, ['http://', 'https://'])
                ? $firstImage
                : asset(ltrim($firstImage, '/'));
        @endphp

        <img
            id="main-image"
            src="{{ $firstImageUrl }}"
            alt="{{ $sanpham->tensanpham }}"
            data-default-src="{{ $firstImageUrl }}"
            style="max-width: 100%;"
        >
    </div>

    <div class="product-info">
        <div class="product-title">{{ $sanpham->tensanpham }}</div>

        <div class="product-rating">
            <span class="stars">★★★★★ 4.9</span>
            <span class="reviews">423 đánh giá</span>
        </div>

        <div class="flash-sale">FLASH SALE</div>

        <div class="price-section">
            <span class="original-price">
                {{ number_format($giaGoc, 0, ',', '.') }}đ
            </span>

            <span class="sale-price">
                {{ number_format($giaHienThi, 0, ',', '.') }}đ
            </span>

            @if($dangFlashSale)
                <span class="discount">🔥 Flash Sale -{{ $phantramGiam }}%</span>
            @else
                <span class="discount">-30%</span>
            @endif
        </div>

        <div class="voucher-section">
            <div class="voucher">Voucher Cửa hàng Giảm 10%</div>
            <div class="voucher">Giảm 10%</div>
            <div class="voucher">Giảm 10%</div>
        </div>

        <div class="shipping">
            Vận chuyển: Miễn phí vận chuyển cho đơn hàng từ 200k. Nhận hàng trong 2-3 ngày.
        </div>

        <div class="size-section">
            <label class="section-label">Size</label>
            <div class="size-options">
                <button type="button" class="size-btn" data-size="S">S</button>
                <button type="button" class="size-btn active" data-size="M">M</button>
                <button type="button" class="size-btn" data-size="L">L</button>
                <button type="button" class="size-btn" data-size="XL">XL</button>
                <button type="button" class="size-btn" data-size="XXL">XXL</button>
            </div>
        </div>

        <div class="color-section">
            <label class="section-label">Màu sắc</label>
            <div class="color-options">
                @foreach($mausac as $index => $mau)
                    @php
                        $imageUrl = Str::startsWith($mau->hinhanh, ['http://', 'https://'])
                            ? $mau->hinhanh
                            : asset(ltrim($mau->hinhanh, '/'));
                    @endphp

                    <button
                        type="button"
                        class="color-btn {{ $index == 0 ? 'active' : '' }}"
                        data-id="{{ $mau->id }}"
                        data-color="{{ $mau->ten_mau }}"
                        data-image="{{ $imageUrl }}"
                        style="background: {{ $mau->ma_mau }}; color: {{ $mau->mau_chu ?? 'white' }};"
                        
                        @if(isset($mau->so_luong) && $mau->so_luong == 0)
                            disabled
                        @endif
                    >
                        {{ $mau->ten_mau }}

                        @if(isset($mau->so_luong) && $mau->so_luong == 0)
                            (Hết hàng)
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <div class="quantity-section">
            <label class="section-label">Số lượng</label>
            <div class="quantity-input">
                <button type="button" class="quantity-btn" onclick="decreaseQty()">-</button>
                <input type="number" id="quantity" value="1" min="1" max="10">
                <button type="button" class="quantity-btn" onclick="increaseQty()">+</button>
            </div>
        </div>

        <div class="actions">
           <button type="button" class="btn-cart"
                onclick="handleAddCartAndGo(
                    {{ $sanpham->id }},
                    '{{ $sanpham->tensanpham }}',
                    {{ $giaHienThi }},
                    document.getElementById('main-image').src
                )">
                Thêm vào giỏ
            </button>
            <button type="button" class="btn-buy"
                onclick="buyNowFromDetail(
                    {{ $sanpham->id }},
                    '{{ $sanpham->tensanpham }}',
                    {{ $giaHienThi }},
                    document.getElementById('main-image').src
                ); window.location.href='{{ url('/thanhtoan') }}';">
                Mua ngay
            </button>
        </div>
    </div>
</div>

    <!-- Gợi ý sản phẩm -->
    @if(isset($sanPhamLienQuan) && $sanPhamLienQuan->count())

    <div class="related-products-section">
        <h3 class="related-title">🔥 GỢI Ý SẢN PHẨM PHÙ HỢP</h3>

        <div class="related-products">
            @foreach($sanPhamLienQuan as $item)
            <a href="{{ url('/sanpham/' . $item->id) }}" class="related-card">
                <img src="{{ $item->hinhanh }}" alt="{{ $item->tensanpham }}">
                <div class="related-info">
                    <p class="related-name">{{ $item->tensanpham }}</p>
                    <div class="price-box">
                        <span class="original-price">
                            {{ number_format($item->gia, 0, ',', '.') }}đ
                        </span>

                        <span class="sale-price">
                            {{ number_format($item->gia_mac_dinh, 0, ',', '.') }}đ
                        </span>

                        <span class="discount-badge">
                            -{{ round((($item->gia - $item->gia_mac_dinh) / $item->gia) * 100) }}%
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif




    <!-- Phần tab cho chi tiết, mô tả và đánh giá (giống Shopee) -->
    <div class="product-tabs-section">
        <div class="tabs-container">
            <button class="tab-btn active" data-tab="details">CHI TIẾT SẢN PHẨM</button>
            <button class="tab-btn" data-tab="description">MÔ TẢ SẢN PHẨM</button>
            <button class="tab-btn" data-tab="reviews">ĐÁNH GIÁ SẢN PHẨM</button>
        </div>

        <!-- Tab: CHI TIẾT SẢN PHẨM (Thông số kỹ thuật) -->
        <div id="details" class="tab-content active">
            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">Danh mục:</span>
                    <span class="detail-value">Thời trang nam</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Thương hiệu:</span>
                    <span class="detail-value">THOITRANGSHOP</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Chất liệu:</span>
                    <span class="detail-value">Sợi vải</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Xuất xứ:</span>
                    <span class="detail-value">Việt Nam</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tên:</span>
                    <span class="detail-value">{{ $sanpham->tensanpham }}</span>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">Đặc điểm:</span>
                    <span class="detail-value">Đẹp dễ phối đồ</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Chiều dài:</span>
                    <span class="detail-value">fullsize</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Kiểu dáng:</span>
                    <span class="detail-value">Đa dạng</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Ngày thành lập:</span>
                    <span class="detail-value">13-05-2024</span>
                </div>
            </div>
        </div>

        <!-- Tab: MÔ TẢ SẢN PHẨM -->
     <div id="description" class="tab-content">
    <div class="description-content">
        <h4>Chất liệu vải</h4>
        <p>Vải mềm mịn, thoáng khí, co giãn nhẹ giúp thoải mái khi vận động. Chất liệu giữ màu tốt, không xù lông sau thời gian sử dụng.</p>

        <h4>Kiểu dáng</h4>
        <p>Thiết kế trẻ trung, hiện đại, phù hợp nhiều phong cách khác nhau. Tạo vẻ ngoài năng động nhưng vẫn thanh lịch.</p>

        <h4>Form áo / quần</h4>
        <p>Form chuẩn vừa vặn, tôn dáng và dễ phối đồ. Không quá rộng cũng không quá ôm, mang lại sự cân bằng hoàn hảo.</p>

        <h4>Màu sắc</h4>
        <p>Màu sắc thời trang, hài hòa và dễ kết hợp với các trang phục khác. Bảng màu trung tính giúp diện trong nhiều hoàn cảnh.</p>

        <h4>Tính ứng dụng</h4>
        <p>Phù hợp để mặc đi học, đi làm, dạo phố hoặc du lịch. Item đa năng có thể phối theo phong cách đơn giản hoặc cá tính.</p>
    </div>
</div>

        <!-- Tab: ĐÁNH GIÁ SẢN PHẨM -->
        <div id="reviews" class="tab-content">
            <h3 class="section-label">Đánh giá sản phẩm ({{ $sanpham->reviews_count ?? 423 }})</h3>
            <div class="overall-rating">
                <span class="stars">★★★★★ 4.9</span>
                <span class="review-count">Dựa trên 423 đánh giá</span>
            </div>
            <div class="reviews-list">
                <!-- Review mẫu 1 -->
                <div class="review-item">
                    <div class="review-header">
                        <span class="reviewer-name">Nguyễn Văn A</span>
                        <span class="review-date">28/11/2025</span>
                        <span class="review-stars">★★★★★</span>
                    </div>
                    <p class="review-content">Sản phẩm chất lượng tốt, mặc thoải mái, size chuẩn form. Rất hài lòng!</p>
                </div>
                <!-- Review mẫu 2 -->
                <div class="review-item">
                    <div class="review-header">
                        <span class="reviewer-name">Trần Thị B</span>
                        <span class="review-date">25/11/2025</span>
                        <span class="review-stars">★★★★☆</span>
                    </div>
                    <p class="review-content">Màu sắc đẹp, nhưng vải hơi mỏng. Tổng thể vẫn ok cho giá tiền.</p>
                </div>
                <!-- Review mẫu 3 -->
                <div class="review-item">
                    <div class="review-header">
                        <span class="reviewer-name">Lê Văn C</span>
                        <span class="review-date">20/11/2025</span>
                        <span class="review-stars">★★★★★</span>
                    </div>
                    <p class="review-content">Giao hàng nhanh, sản phẩm đúng như hình. Sẽ mua tiếp!</p>
                </div>
            </div>
            @if(session()->has('user'))
            <div class="add-review">
                <h4>Thêm đánh giá của bạn</h4>
                <form action="{{ url('/danhgia/' . $sanpham->id) }}" method="POST">
                    @csrf
                    <div class="stars-input">
                        <label>Đánh giá sao:</label>
                        <span class="star" data-value="1">★</span>
                        <span class="star" data-value="2">★</span>
                        <span class="star" data-value="3">★</span>
                        <span class="star" data-value="4">★</span>
                        <span class="star" data-value="5">★</span>
                        <input type="hidden" name="rating" id="rating" value="0">
                    </div>
                    <textarea name="comment" placeholder="Viết đánh giá của bạn..." rows="4"></textarea>
                    <button type="submit">Gửi đánh giá</button>
                </form>
            </div>
            @else
            <p class="login-to-review"><a href="{{ url('/dangnhap') }}">Đăng nhập</a> để thêm đánh giá.</p>
            @endif
        </div>
    </div>

    <!-- Footer giống welcome.blade.php -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-info">
                <h3>Thông tin liên hệ</h3>
                <p>📍 Địa chỉ: Nguyễn Văn Cừ, P.Ninh Kiều, TP.Cần Thơ</p>
                <p>📞 Hotline: 0666666666</p>
                <p>✉️ Email: bachubao2233@gmail.vn</p>
            </div>
            <div class="footer-links">
                <h3>Liên kết nhanh</h3>
                <ul>
                    <li><a href="{{ url('/') }}">Trang chủ</a></li>
                    <li><a href="{{ url('/') }}">Sản phẩm</a></li>
                    <li><a href="#">Khuyến mãi</a></li>
                    <li><a href="#">Chính sách vận chuyển</a></li>
                    <li><a href="#">Đánh giá khách hàng</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <h3>Kết nối với chúng tôi</h3>
                <p>
                    <a href="#">🌐 Facebook</a> | <a href="#">📸 Instagram</a> |
                    <a href="#">🎥 YouTube</a>
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            © 2025 Bản quyền thuộc về Shop Thời Trang.
        </div>
    </footer>

    <!-- Scripts giống welcome, cộng thêm JS riêng cho chi tiết và tabs -->
    
    <script src="{{asset('resources/js/trangchu.js')}}"></script>
    <script src="{{ asset('resources/js/chitietsp.js') }}"></script>
    <script src="{{ asset('resources/js/giohang.js') }}"></script>
    <script>
        // JS cho tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const tabId = this.dataset.tab;
                // Remove active from all
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                // Add active to clicked
                this.classList.add('active');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Xử lý chọn sao đánh giá
        document.querySelectorAll('.star').forEach(star => {
            star.addEventListener('click', function() {
                const value = this.dataset.value;
                document.getElementById('rating').value = value;
                // Highlight sao
                document.querySelectorAll('.star').forEach(s => s.classList.remove('selected'));
                for(let i = 1; i <= value; i++) {
                    document.querySelector(`.star[data-value="${i}"]`).classList.add('selected');
                }
            });
        });
    </script>
</body>
</html>
