{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('') }}">

    
    <script>
        var isLoggedIn = {{ session()->has('user') ? 'true' : 'false' }};
    </script>

    <link href="{{ asset('resources/css/shop-modern.css') }}" rel="stylesheet">
   
    <link href="{{ asset('resources/css/quangcao.css') }}" rel="stylesheet">
    

    <title>webbanquanao</title>
</head>

<body>
    <!-- ===== HEADER ===== -->
    <header class="header">
        <a href="{{ url('/') }}" class="logo">THOITRANGSHOP</a>

        <div class="header-right">
            <div class="search-box">
            <input
                type="text"
                id="searchInput"
                placeholder="Tìm kiếm sản phẩm..."
                autocomplete="off"
            />
            <button onclick="searchProducts()">🔍</button>

            <!-- Box gợi ý -->
            <div class="search-suggest" id="searchSuggest"></div>
        </div>


            <!-- ICON 3 GẠCH -->
            <div class="menu-toggle" onclick="toggleMenu()">☰</div>
        </div>

        <!-- MENU XỔ XUỐNG -->
        <div class="dropdown-menu" id="dropdownMenu">
            <a href="{{ url('/giohang') }}" class="cart-icon">
                Giỏ hàng (<span id="cartCount">0</span>)
            </a>
            <a href="{{ url('/sale') }}">Sale Sập Sàn</a>
            <a href="{{ url('/damuahang') }}">Hàng Đã Mua</a>
            <!--    <a href="">Lịch Sử Mua</a> -->
            <a href="{{ url('/quangcao') }}">Thông tin Vận chuyển & đánh giá</a>

            @if(session()->has('user'))
                <a href="{{ url('/dangxuat') }}">Đăng xuất</a>
            @else
                <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
            @endif
        </div>
    </header>

    <div class="slider">
        <div class="ad-slide active">
            <img src="https://roselinlin.com/image/catalog/activity/RupPfUjcki1715765617.webp"
                alt="Khuyến mãi mùa hè">
        </div>

        <div class="ad-slide">
            <img src="https://img3.thuthuatphanmem.vn/uploads/2019/10/14/banner-thoi-trang-giam-gia_113856960.jpg"
                alt="Fashion Sale 30%">
        </div>

        <div class="ad-slide">
            <img src="https://cdn.santino.com.vn/storage/upload/news/2023/05/mau-ao-so-mi-nam-dep-02.jpg"
                alt="Giảm giá đặc biệt">
        </div>
    </div>

    <title>Biểu tượng tư vấn hỗ trợ</title>

    <!-- Biểu tượng cố định hỗ trợ -->
    <!-- ICON CHAT -->
    <div class="support-icon" onclick="toggleSupportBox()">💬</div>

    <!-- BOX CHAT -->
    <div class="support-box" id="supportBox" style="display:none">

        <div class="support-header">
            🎧 Hỗ trợ khách hàng
        </div>

        <div class="support-body" id="supportBody">
            <div class="message bot">Xin chào! Bạn cần hỗ trợ gì?</div>
        </div>

        <div class="support-footer">
            <input id="supportInput"
                placeholder="Nhập tin nhắn..."
                onkeydown="handleSupportKey(event)">

            <button onclick="sendSupportMessage()">Gửi</button>
        </div>

    </div>




    <!-- ===== NAVBAR GREEN ===== -->
    <nav class="navbar">
        <div class="nav-container">
            <ul class="nav-menu">
                <li class="nav-item">
                    <a class="nav-link" onclick="filterProducts('all')">Tất cả</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link">Áo <span class="dropdown-icon">▼</span></a>
                    <div class="dropdown-content">
                        <a class="dropdown-item" onclick="filterProducts('aothun')">Áo thun</a>
                        <a class="dropdown-item" onclick="filterProducts('aosomi')">Áo sơ mi</a>
                        <a class="dropdown-item" onclick="filterProducts('aovest')">Áo vest</a>
                        <a class="dropdown-item" onclick="filterProducts('aokhoac')">Áo khoác</a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link">Quần <span class="dropdown-icon">▼</span></a>
                    <div class="dropdown-content">
                        <a class="dropdown-item" onclick="filterProducts('quandai')">Quần dài</a>
                        <a class="dropdown-item" onclick="filterProducts('quanngan')">Quần ngắn</a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link">Phong cách <span class="dropdown-icon">▼</span></a>
                    <div class="dropdown-content">
                        <a class="dropdown-item" onclick="filterProducts('congso')">Công sở</a>
                        <a class="dropdown-item" onclick="filterProducts('thethao')">Thể thao</a>
                        <a class="dropdown-item" onclick="filterProducts('dutiec')">Dự tiệc</a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link">Mùa <span class="dropdown-icon">▼</span></a>
                    <div class="dropdown-content">
                        <a class="dropdown-item" onclick="filterProducts('he')">Hè</a>
                        <a class="dropdown-item" onclick="filterProducts('dong')">Đông</a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    

    <div class="section">
        <h2>Các sản phẩm bán chạy</h2>
        <div class="category-list">


            {{-- Các category card giữ nguyên, nhưng sửa link từ /thanhtoan thành JS buyNow nếu cần --}}
            <a href="{{ url('/thanhtoan') }}" onclick="buyNow(1, 'Áo thun Unisex', 200000, 'https:/jteeman.com/wp-content/uploads/2022/03/Ao-phong-tay-lo-Ao-thun-Unisex-nam-nu-form-rong-JTeeMan-phong-cach-HipHop-duong-pho-vai-cotton-thoang-mat-JT1-Xam-2-600x526.jpg.webp')">
                <div class="category-card">
                    <img src="https://jteeman.com/wp-content/uploads/2022/03/Ao-phong-tay-lo-Ao-thun-Unisex-nam-nu-form-rong-JTeeMan-phong-cach-HipHop-duong-pho-vai-cotton-thoang-mat-JT1-Xam-2-600x526.jpg.webp"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Unisex</p>
                </div>
            </a>



            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(2, 'Áo thun Unisex', 300000, 'https:/jteeman.com/wp-content/uploads/2023/03/Ao-thun-Unisex-tay-lo-in-chu-Sleep-Come-Back-ao-phong-Unisex-Freesize-ao-thun-Unisex-cotton-nam-nu-JTeeMan-JT31-2-600x600.jpg.webp')">
                <div class="category-card">
                    <img src="https://jteeman.com/wp-content/uploads/2023/03/Ao-thun-Unisex-tay-lo-in-chu-Sleep-Come-Back-ao-phong-Unisex-Freesize-ao-thun-Unisex-cotton-nam-nu-JTeeMan-JT31-2-600x600.jpg.webp"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Unisex</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(4, 'Áo thun Unisex', 300000, 'https:/zizoou.com/cdn/shop/products/Quan-Baggy-Jean-nam-nu-2b-1-Quan-ong-rong-xanh-classic-ZiZoou-Store_4472x.jpg?v=1680283265')">
                <div class="category-card">
                    <img src="https://zizoou.com/cdn/shop/products/Quan-Baggy-Jean-nam-nu-2b-1-Quan-ong-rong-xanh-classic-ZiZoou-Store_4472x.jpg?v=1680283265"
                        alt="Quần jean slimfit" />
                    <p>Quần jean slimfit</p>
                </div>
            </a>

            


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(7, 'Áo thun Unisex', 300000, 'https:/dongphuchaianh.vn/wp-content/uploads/2022/07/ao-polo-tay-lo-local-brand.jpg')">
                <div class="category-card">
                    <img src="https://dongphuchaianh.vn/wp-content/uploads/2022/07/ao-polo-tay-lo-local-brand.jpg"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo Nữ</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(10, 'Áo thun Unisex', 300000, 'https:/down-vn.img.susercontent.com/file/vn-11134207-7r98o-luivv5tn2nte23@resize_w450_nl.webp')">
                <div class="category-card">
                    <img src="https://down-vn.img.susercontent.com/file/vn-11134207-7r98o-luivv5tn2nte23@resize_w450_nl.webp"
                        alt="Áo Vest Tây Âu" />
                    <p>Áo Vest Tây Âu</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(11, 'Áo thun Roblox', 250000, 'https:/jteeman.com/wp-content/uploads/2022/03/Ao-thun-unisex-form-rong-ao-thun-unisex-tay-lo-Bring-On-The-Night-phong-tron-nam-nu-ao-thun-unisex-vai-cotton-JT28-Den-1-600x600.png.webp')">
                <div class="category-card">
                    <img src="https://jteeman.com/wp-content/uploads/2022/03/Ao-thun-unisex-form-rong-ao-thun-unisex-tay-lo-Bring-On-The-Night-phong-tron-nam-nu-ao-thun-unisex-vai-cotton-JT28-Den-1-600x600.png.webp"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Roblox</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(12, 'Áo Polo Tommy', 150000, 'https:/down-vn.img.susercontent.com/file/vn-11134207-81ztc-mkbw6f9bgop286@resize_w450_nl.webp')">
                <div class="category-card">
                    <img src="https://down-vn.img.susercontent.com/file/vn-11134207-81ztc-mkbw6f9bgop286@resize_w450_nl.webp"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo Tommy</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(14, 'Áo thun Tommy Hilfiger', 170000, 'https:/jteeman.com/wp-content/uploads/2022/03/Ao-thun-Unisex-tay-lo-form-rong-in-2-ban-tay-ao-phong-Unisex-ca-tinh-ao-thun-Unisex-vai-cotton-cao-cap-JTeeMan-JT26-Den-2-600x600.png.webp')">
                <div class="category-card">
                    <img src="https://jteeman.com/wp-content/uploads/2022/03/Ao-thun-Unisex-tay-lo-form-rong-in-2-ban-tay-ao-phong-Unisex-ca-tinh-ao-thun-Unisex-vai-cotton-cao-cap-JTeeMan-JT26-Den-2-600x600.png.webp"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Tommy Hilfiger</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(15, 'Quần jean Ống Rộng', 200000, 'https:/down-vn.img.susercontent.com/file/vn-11134207-81ztc-mkhvxn1l7ocjd8@resize_w450_nl.webp')">
                <div class="category-card">
                    <img src="https://down-vn.img.susercontent.com/file/vn-11134207-81ztc-mkhvxn1l7ocjd8@resize_w450_nl.webp"
                        alt="Quần jean slimfit" />
                    <p>Quần jean Ống Rộng</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(16, 'Áo Polo ralph lauren', 150000, 'https:/down-vn.img.susercontent.com/file/vn-11134207-820l4-mhr1srcatyx4ad@resize_w450_nl.webp')">
                <div class="category-card">
                    <img src="https://down-vn.img.susercontent.com/file/vn-11134207-820l4-mhr1srcatyx4ad@resize_w450_nl.webp"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo ralph lauren</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(20, 'Quần jean Ống Suôn', 300000, 'https:/dongphuchaianh.vn/wp-content/uploads/2022/05/quan-nam-ong-rong.jpg')">
                <div class="category-card">
                    <img src="https://dongphuchaianh.vn/wp-content/uploads/2022/05/quan-nam-ong-rong.jpg"
                        alt="Quần jean slimfit" />
                    <p>Quần jean Ống Suôn</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(21, 'Áo Polo Lacoste', 300000, 'https:/down-vn.img.susercontent.com/file/vn-11134207-7r98o-lusq1hfh8zdx81@resize_w450_nl.webp')">
                <div class="category-card">
                    <img src="https://down-vn.img.susercontent.com/file/vn-11134207-7r98o-lusq1hfh8zdx81@resize_w450_nl.webp"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo lacoste</p>
                </div>
            </a>


            {{-- Tương tự cho các card khác, thay href bằng onclick buyNow với dữ liệu mẫu --}}
            {{-- ... (lặp lại cho tất cả 12 card, sử dụng dữ liệu tương ứng) --}}
        </div>
    </div>

    <main class="product-list" id="productList">

        <h2>Sản phẩm Dành riêng cho bạn</h2> <br>

        <div class="product-list">

            @foreach($sanpham as $sp)
                <div class="product-card" data-category="{{ strtolower($sp->phanloai) }}">

                    <div class="product-img">
                            <img src="{{ $sp->hinhanh }}" alt="{{ $sp->tensanpham }}">
                            <span class="sale-badge">-30%</span>
                        </div>

                        <h3>{{ $sp->tensanpham }}</h3>

                        @php
                            $giaSauGiam = $sp->gia_mac_dinh;
                            $giaGoc = $giaSauGiam / 0.7;
                        @endphp

                        <p class="price">
                            <span class="old-price">
                                {{ number_format($giaGoc, 0, ',', '.') }}đ
                            </span>

                            <span class="new-price">
                                {{ number_format($giaSauGiam, 0, ',', '.') }}đ
                            </span>
                        </p>

                    <div class="product-actions">
                        @php
                            $mauMacDinhId = DB::table('sanpham_mausac')
                                ->where('sanpham_id', $sp->id)
                                ->orderBy('id', 'asc')
                                ->value('id');
                        @endphp

                        <button onclick='addToCart({{ $sp->id }}, @json($sp->tensanpham), {{ $sp->gia_mac_dinh }}, @json($sp->hinhanh), {{ $mauMacDinhId ?? "null" }})'>
                            🛒
                        </button>
                        <a href="{{ url('/sanpham/' . $sp->id) }}">
                            <button class="btn-buy">Xem chi tiết </button>
                        </a>
                    </div> 

                </div>
            @endforeach

        </div>
    </main>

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
                    <li><a href="#">Trang chủ</a></li>
                    <li><a href="#">Sản phẩm</a></li>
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
    <!-- =========   js ========== -->
    
    <script src="{{asset('resources/js/trangchu.js')}}"></script>
    <script src="{{asset('resources/js/timkiemsp.js')}}"></script>
    <script src="{{asset('resources/js/chitietsp.js')}}"></script>
    <script src="{{asset('resources/js/chatuser.js')}}"></script>
    <script src="{{asset('resources/js/giohang.js')}}"></script>
    
    

    
</body>

</html>