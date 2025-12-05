{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        var isLoggedIn = {{ session()->has('user') ? 'true' : 'false' }};
    </script>

    <link href="{{ asset('resources/css/trangchu.css') }}" rel="stylesheet">
   
    <link href="{{ asset('resources/css/quangcao.css') }}" rel="stylesheet">

    <title>webbanquanao</title>
</head>

<body>
    <header>
        <div class="logo">THOITRANGSHOP</div>

        <nav>
            <input type="text" id="searchInput" placeholder="Tìm kiếm sản phẩm..." />
            <button onclick="searchProducts()">🔍</button>
        </nav>

        <!-- ICON 3 GẠCH -->
        <div class="menu-toggle" onclick="toggleMenu()">
            &#9776;
        </div>

        <!-- MENU XỔ XUỐNG -->
        <div class="dropdown-menu" id="dropdownMenu">
            <a href="{{ url('/giohang') }}" class="cart-icon">
                Giỏ hàng (<span id="cartCount">0</span>)
            </a>
            <a href="{{ url('/damuahang') }}">Hàng Đã Mua</a>
            <a href="{{ url('/lichsu') }}">Lịch Sử Mua</a>  
            <a href="{{ url('/quangcao') }}">Thông tin Vận chuyển và đánh giá</a>
            
            @if(session()->has('user'))
                <a href="{{ url('/dangxuat') }}">Đăng xuất</a>
            @else
                <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
            @endif
        </div>
    </header>

    <div class="ad-slide active">
        <img src="https://roselinlin.com/image/catalog/activity/RupPfUjcki1715765617.webp" alt="Khuyến mãi mùa hè" />
    </div>
    <div class="ad-slide">
        <img src="https://img3.thuthuatphanmem.vn/uploads/2019/10/14/banner-thoi-trang-giam-gia_113856960.jpg"
            alt="Fashion Sale 30%" />
    </div>
    <div class="ad-slide">
        <img src="https://cdn.santino.com.vn/storage/upload/news/2023/05/mau-ao-so-mi-nam-dep-02.jpg"
            alt="Giảm giá đặc biệt" />
    </div>
    <title>Biểu tượng tư vấn hỗ trợ</title>
    <!-- Biểu tượng cố định hỗ trợ -->
    <div class="support-icon" onclick="toggleSupportBox()">📞</div>

    <!-- Hộp chat hỗ trợ cố định -->
    <div class="support-box" id="supportBox">
        <div class="support-header">🎧 Hỗ trợ khách hàng</div>
        <div class="support-body" id="supportBody">
            <div class="message bot">Xin chào! Bạn cần tư vấn gì ạ?</div>
        </div>
        <div class="support-footer">
            <input type="text" id="supportInput" placeholder="Nhập tin nhắn..." onkeyup="handleSupportKey(event)" />
            <button onclick="sendSupportMessage()">Gửi</button>
        </div>
    </div>

    <nav class="navbar">
        <div class="nav-container">
            <ul class="nav-menu">
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="filterProducts('all')">
                        Tất cả
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" onclick="filterProducts('ao')">
                        Áo
                        <span class="dropdown-icon">▼</span>
                    </a>
                    <div class="dropdown-content">
                        <a href="#" class="dropdown-item" onclick="filterProducts('aothun')">Áo thun</a>
                        <a href="#" class="dropdown-item" onclick="filterProducts('aosomi')">Áo sơ mi</a>
                        <a href="#" class="dropdown-item" onclick="filterProducts('aovest')">Áo vest</a>
                        <a href="#" class="dropdown-item" onclick="filterProducts('aokhoac')">Áo khoác</a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" onclick="filterProducts('quan')">
                        Quần
                        <span class="dropdown-icon">▼</span>
                    </a>
                    <div class="dropdown-content">
                        <a href="#" class="dropdown-item" onclick="filterProducts('quandai')">Quần dài</a>
                        <a href="#" class="dropdown-item" onclick="filterProducts('quanngan')">Quần ngắn</a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" onclick="filterProducts('phongcach')">
                        Phong cách
                        <span class="dropdown-icon">▼</span>
                    </a>
                    <div class="dropdown-content">
                        <a href="#" class="dropdown-item" onclick="filterProducts('congso')">Công sở</a>
                        <a href="#" class="dropdown-item" onclick="filterProducts('thethao')">Thể thao</a>
                        <a href="#" class="dropdown-item" onclick="filterProducts('dutiec')">Dự tiệc</a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" onclick="filterProducts('mua')">
                        Mùa
                        <span class="dropdown-icon">▼</span>
                    </a>
                    <div class="dropdown-content">
                        <a href="#" class="dropdown-item" onclick="filterProducts('he')">Hè</a>
                        <a href="#" class="dropdown-item" onclick="filterProducts('dong')">Đông</a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <div class="section">
        <h2>Các sản phẩm bán chạy</h2>
        <div class="category-list">


            {{-- Các category card giữ nguyên, nhưng sửa link từ /thanhtoan thành JS buyNow nếu cần --}}
            <a href="{{ url('/thanhtoan') }}" onclick="buyNow(1, 'Áo thun Unisex', 200000, 'https:dosi-in.com/file/detailed/384/dosiin-aothunsdvn-ao-thun-unisex-nam-nu-form-rong-sdvn-urban-384307384307.jpg?w=1000&h=1000&fit=fill&fm=webp')">
                <div class="category-card">
                    <img src="https://dosi-in.com/file/detailed/384/dosiin-aothunsdvn-ao-thun-unisex-nam-nu-form-rong-sdvn-urban-384307384307.jpg?w=1000&h=1000&fit=fill&fm=webp"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Unisex</p>
                </div>
            </a>



            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(2, 'Áo thun Unisex', 300000, 'https:pos.nvncdn.com/492284-9176/ps/20241110_9edosBcfN5.jpeg?v=1731227374')">
                <div class="category-card">
                    <img src="https://pos.nvncdn.com/492284-9176/ps/20241110_9edosBcfN5.jpeg?v=1731227374"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Unisex</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(3, 'Áo thun Unisex', 300000, 'https:pos.nvncdn.com/492284-9176/ps/20241110_9edosBcfN5.jpeg?v=1731227374')">
                <div class="category-card">
                    <img src="https://zizoou.com/cdn/shop/products/Quan-Baggy-Jean-nam-nu-2b-1-Quan-ong-rong-xanh-classic-ZiZoou-Store_4472x.jpg?v=1680283265"
                        alt="Quần jean slimfit" />
                    <p>Quần jean slimfit</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(4, 'Áo thun Unisex', 300000, 'https:pos.nvncdn.com/492284-9176/ps/20241110_9edosBcfN5.jpeg?v=1731227374')">
                <div class="category-card">
                    <img src="https://dongphuchaianh.vn/wp-content/uploads/2022/07/ao-polo-tay-lo-local-brand.jpg"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo Nữ</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(5, 'Áo thun Unisex', 300000, 'https:pos.nvncdn.com/492284-9176/ps/20241110_9edosBcfN5.jpeg?v=1731227374')">
                <div class="category-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRqn1xCes-iujqF2UPcQKEtrhYt9hMgT6Rif6lIUrY_wJz_KwF8Nb0c3E9egQ7UCvZhoRw&usqp=CAU"
                        alt="Áo Vest Tây Âu" />
                    <p>Áo Vest Tây Âu</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(6, 'Áo thun Roblox', 250000, 'https:encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhBo3d4e58gVfYRy0Pb6PUFjFjzi2AYFDSmw&s')">
                <div class="category-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhBo3d4e58gVfYRy0Pb6PUFjFjzi2AYFDSmw&s"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Roblox</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(7, 'Áo Polo Tommy', 150000, 'https:pos.nvncdn.com/492284-9176/ps/20230823_hCRqmT37ek.jpeg?v=1692792715')">
                <div class="category-card">
                    <img src="https://pos.nvncdn.com/492284-9176/ps/20230823_hCRqmT37ek.jpeg?v=1692792715"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo Tommy</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(8, 'Áo thun Tommy Hilfiger', 170000, 'https:aothunmy.com/kcfinder/upload/images/Ao-thun-co-tron-Tommy-Jeans-Xam.jpg')">
                <div class="category-card">
                    <img src="https://aothunmy.com/kcfinder/upload/images/Ao-thun-co-tron-Tommy-Jeans-Xam.jpg"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Tommy Hilfiger</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(9, 'Quần jean Ống Rộng', 200000, 'https:product.hstatic.net/1000008082/product/ass1_3fdd485b850a4003afc8641002e1d7f3_master.jpg')">
                <div class="category-card">
                    <img src="https://product.hstatic.net/1000008082/product/ass1_3fdd485b850a4003afc8641002e1d7f3_master.jpg"
                        alt="Quần jean slimfit" />
                    <p>Quần jean Ống Rộng</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(10, 'Áo Polo ralph lauren', 150000, 'https:bizweb.dktcdn.net/thumb/1024x1024/100/534/573/products/frame-4411.jpg?v=1732723775230')">
                <div class="category-card">
                    <img src="https://bizweb.dktcdn.net/thumb/1024x1024/100/534/573/products/frame-4411.jpg?v=1732723775230"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo ralph lauren</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(11, 'Quần jean Ống Suôn', 300000, 'https:dongphuchaianh.vn/wp-content/uploads/2022/05/quan-nam-ong-rong.jpg')">
                <div class="category-card">
                    <img src="https://dongphuchaianh.vn/wp-content/uploads/2022/05/quan-nam-ong-rong.jpg"
                        alt="Quần jean slimfit" />
                    <p>Quần jean Ống Suôn</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}"onclick="buyNow(12, 'Áo thun Unisex', 300000, 'https:pos.nvncdn.com/492284-9176/ps/20241110_9edosBcfN5.jpeg?v=1731227374')">
                <div class="category-card">
                    <img src="https://bizweb.dktcdn.net/thumb/1024x1024/100/442/302/products/anh-sp-8-4-1719110272786.png?v=1749869710410"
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
                    <img src="{{ $sp->hinhanh }}" alt="{{ $sp->tensanpham }}">
                    <h3>{{ $sp->tensanpham }}</h3>
                    <p class="price">{{ number_format($sp->gia, 0, ',', '.') }} <span>VNĐ</span></p>

                    <div class="actions">
                        <button onclick='addToCart({{ $sp->id }}, @json($sp->tensanpham), {{ $sp->gia }}, @json($sp->hinhanh))'>
                            Thêm vào giỏ
                        </button>
                        <a href="{{ url('/sanpham/' . $sp->id) }}">
                            <button class="btn-buy">Xem chi tiết & Mua ngay</button>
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
    <script src="{{ asset('resources/js/giohang.js') }}"></script>
</body>

</html>