<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />


    <link href="{{ asset('resources/css/trangchu.css') }}" rel="stylesheet">

    <link href="{{ asset('resources/css/thanhtoan.css') }}" rel="stylesheet">
    <link href="{{ asset('resources/css/quangcao.css') }}" rel="stylesheet">



    <title>webbanquanao</title>


</head>

<body>

    <header>
        <div class="logo">THOITRANGSHOP</div>
        <nav>
            <input type="text" id="searchInput" placeholder="Tìm kiếm sản phẩm..." />
            <button onclick="searchProducts()">🔍</button>

            @if(session()->has('user'))
            <a href="{{ url('/dangxuat') }}">Đăng xuất</a>
            @else
            <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
            @endif

            <a href="{{ url('/giohang') }}">Giỏ hàng (<span id="cartCount">0</span>)</a>
            <a href="{{ url('/lichsu') }}">Lịch sử mua</a>
            <a href="{{ url('/quangcao') }}">Thông tin vận chuyển và Đánh giá</a>
        </nav>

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
            <input type="text" id="supportInput" placeholder="Nhập tin nhắn..." onkeyup="searchProducts()" />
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

            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Unisex</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Quần jean slimfit" />
                    <p>Quần jean slimfit</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo Nam</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Áo Vest Tây Âu" />
                    <p>Áo Vest Tây Âu</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Unisex</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Quần jean slimfit" />
                    <p>Quần jean slimfit</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo Nam</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Áo thun Unisex" />
                    <p>Áo thun Unisex</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Quần jean slimfit" />
                    <p>Quần jean slimfit</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo Nam</p>
                </div>
            </a>

            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Quần jean slimfit" />
                    <p>Quần jean slimfit</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo Nam</p>
                </div>
            </a>
            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Quần jean slimfit" />
                    <p>Quần jean slimfit</p>
                </div>
            </a>


            <a href="{{ url('/thanhtoan') }}">
                <div class="category-card">
                    <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                        alt="Áo Polo Nam" />
                    <p>Áo Polo Nam</p>
                </div>
            </a>




        </div>
    </div>





    <main class="product-list" id="productList">
        <h2>Sản phẩm Dành riêng cho bạn</h2> <br>


        <div class="product-card" data-category="ao" data-subcategory="aothun">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.NvCVfKKp4DW6lYApeWpXzQHaHa?w=178&h=180&c=7&r=0&o=7&cb=12&dpr=1.3&pid=1.7&rm=3"
                alt="Áo thun Unisex" />
            <h3>Áo thun Unisex</h3>
            <p>199.000 VNĐ</p>
            <button onclick="addToCart('Áo thun Unisex', 199000)">Thêm vào giỏ</button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thun Unisex', 199000)">Muangay</button></a>

        </div>


        <div class="product-card" data-category="quan" data-subcategory="quanngan">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://file.hstatic.net/200000325151/article/pvl_z_cac-mau-jean-nam-8_b1088de046f7443e9c36923283e2d9d3.jpg"
                alt="Quần jean slimfit" />
            <h3>Quần jean slimfit</h3>
            <p>299.000 VNĐ</p>
            <button onclick="addToCart('Quần jean slimfit', 299000)">Thêm vào giỏ</button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Quần jean slimfit', 299000)">Muangay</button></a>



        </div>



        <div class="product-card" data-category="quan" data-subcategory="quandai">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://cdn.boo.vn/media/catalog/product/1/_/1.2.21.2.23.001.124.01.60600034_1__4.webp"
                alt="Quần jean " />
            <h3>Áo thun nam</h3>
            <p>499.000 VNĐ</p>
            <button onclick="addToCart('Áo thun nam', 499000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thun nam', 499000)">Mua ngay</button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aothun">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQsB4n4k1We5ryizOSTfbpWYmpqsqtwyL0LBA&s"
                alt="ao thun" />
            <h3>Áo thun nam</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Áo thun nam', 350000)">
                Thêm vào giỏ
            </button>

            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thun nam', 350000)">Mua ngay</button></a>
        </div>





        <div class="product-card" data-category="ao" data-subcategory="aovest">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://product.hstatic.net/1000402464/product/bz25ss03c-rg_navy__1__ccdbd3e352e14a31afb109defbcbe9b1_master.jpg"
                alt="Áo vest" />
            <h3>Áo vest Tây Âu</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Áo Thun Nam', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo Thun Nam', 350000)">Mua ngay</button> </a>
        </div>






        <div class="product-card" data-category="ao" data-subcategory="aothun">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://tse2.mm.bing.net/th/id/OIP.C3HcTXmNBzIlAIChOj83zwHaHa?pid=ImgDet&w=178&h=178&c=7&dpr=1.5&o=7&rm=3"
                alt="Túi xách" />
            <h3>Áo Polo Nam</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Áo Polo Nam', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"> <button onclick="buyNow('Áo Polo Nam', 350000)">Mua
                    ngay</button>
            </a>
        </div>



        <div class="product-card" data-category="mua" data-subcategory="he">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.yN52EYBBmOa-mGZkPfal9wHaJ4?w=202&h=269&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Quần dài nữ thời trang</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"> <button onclick="buyNow('Túi xách thời trang', 350000)">Mua
                    ngay</button>
            </a>
        </div>


        <div class="product-card" data-category="mua" data-subcategory="he">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th?id=OIF.Pr6bzz1E7%2b7ar95mugPeZw&w=202&h=202&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Quần jean nữ</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"> <button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button> </a>
        </div>





        <div class="product-card" data-category="mua" data-subcategory="dong">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.EX09SVbotPGJRG8aa7qVNAHaHa?w=190&h=191&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Áo kẻ Vai</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"> <button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button> </a>
        </div>




        <div class="product-card" data-category="quan" data-subcategory="quanngan">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.-I3rfn3GZIbSQuA1vGiPTAHaHa?w=192&h=191&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Quần ống rộng</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button> </a>
        </div>




        <div class="product-card" data-category="phongcach" data-subcategory="congso">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.jVzRhmBPuTVgyW7tXM5yMQHaHa?w=194&h=194&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Áo len</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="phongcach" data-subcategory="thethao">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.UxThhXxcxeEn5EaKc1gLLAHaHa?w=197&h=198&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Áo sơ mi</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="phongcach" data-subcategory="dutiec">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.45Moroja-YNjzq40CaA5_gHaHa?w=184&h=184&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Áo khoác nam</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aosomi">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.zbldfowBdGD4mcVOVi0pqwHaHa?w=169&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Áo thun nữ</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aokhoac">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.GAh4sTOB9tzfxVO-YOVmTQHaHa?w=217&h=217&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Quần tây âu</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="quan" data-subcategory="quandai">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.JA1g97ndedIBCn1NF6rfkQHaHa?w=202&h=202&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Áo hoodie</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="phongcach" data-subcategory="congso">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/sg-11134201-7rfi6-m367qlwb5b349e" alt="Túi xách" />
            <h3>Quần jogger</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="quan" data-subcategory="quanngan">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/sg-11134201-7rffw-m94dbb0d4rv942" alt="Túi xách" />
            <h3>Quần baggy</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aosomi">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://tse4.mm.bing.net/th/id/OIP.DSw0zemLLVViq370M2RyzgHaJS?pid=ImgDet&w=178&h=223&c=7&dpr=1.5&o=7&rm=3"
                alt="Túi xách" />
            <h3>Áo hai dây</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aokhoac">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://tse1.mm.bing.net/th/id/OIP.iQljQy08i2PpZ1JJUBEIFQHaHa?pid=ImgDet&w=178&h=178&c=7&dpr=1.5&o=7&rm=3"
                alt="Túi xách" />
            <h3>Áo Thun nam màu</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="quan" data-subcategory="quandai">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.QlYPcCRFoakhpPjqbJW3zwHaHa?w=195&h=195&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Quần Ống rộng</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aovest">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://tse4.mm.bing.net/th/id/OIP.yzM91mtp8Tu7jedVfaNAdAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3"
                alt="Túi xách" />
            <h3>Quần jean nữ</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aosomi">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://tse4.mm.bing.net/th/id/OIP.2Pv0hTG17wwQUmdB42cXkwHaHa?pid=ImgDet&w=178&h=178&c=7&dpr=1.5&o=7&rm=3"
                alt="Túi xách" />
            <h3>Áo thun rộng nữ</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>





        <div class="product-card" data-category="quan" data-subcategory="quanngan">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://tse2.mm.bing.net/th/id/OIP.XcjAFUMCvvA7tKuHuDLXBAHaHa?pid=ImgDet&w=178&h=178&c=7&dpr=1.5&o=7&rm=3"
                alt="Túi xách" />
            <h3>Áo Tây Âu Nam</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>





        <div class="product-card" data-category="ao" data-subcategory="aokhoac">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.4jNy5bS7F8ZVevQlDZf9gQHaHa?w=184&h=184&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Quần ngắn nữ</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Túi xách thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 350000)">
                    Mua ngay
                </button></a>
        </div>


        <div class="product-card" data-category="phongcach" data-subcategory="congso">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.CvXClYEQxUH2DUXz4g42vwHaJl?w=145&h=187&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Túi xách" />
            <h3>Quần đùi nam</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang nữ', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang nữ', 350000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="phongcach" data-subcategory="thethao">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://tse3.mm.bing.net/th/id/OIP.hmzROXTzaKD5Xf7fhOJGKgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3"
                alt="Túi xách" />
            <h3>Quần jean nữ </h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Quần thời trang nam', 250000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Quần thời trang nam', 250000)">
                    Mua ngay
                </button></a>
        </div>


        <div class="product-card" data-category="phongcach" data-subcategory="dutiec">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.7gB-7rHywVkTVoW8_AhvuAHaLH?w=141&h=211&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Áo" />
            <h3>Áo thời trang</h3>
            <p>450.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang nam', 450000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang nam', 450000)">Mua
                    ngay</button></a>
        </div>




        <div class="product-card" data-category="phongcach" data-subcategory="thethao">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://thuthuatnhanh.com/wp-content/uploads/2022/08/ao-thun-in-hinh-theo-yeu-cau.jpg" alt="ao" />
            <h3>Áo thời trang</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang nam', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang nam', 350000)">Mua
                    ngay</button></a>
        </div>




        <div class="product-card" data-category="mua" data-subcategory="he">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://tse4.mm.bing.net/th/id/OIP.kbCAifhDc7_6J0ee-NYlGQHaJI?pid=ImgDet&w=178&h=219&c=7&dpr=1.5&o=7&rm=3"
                alt="Á thời trang" />
            <h3>Áo khoác nữ</h3>
            <p>150.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang nam', 150000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang nam', 150000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="quan" data-subcategory="quandai">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://product.hstatic.net/200001016220/product/img_0522_d0be9df470dc413ea703f54b52b98ac4_master.jpg"
                alt="Quần" />
            <h3>Quần thời trang</h3>
            <p>250.000 VNĐ</p>
            <button onclick="addToCart('Quần thời trang', 250000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Quần thời trang', 250000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="quan" data-subcategory="quanngan">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th?id=OIF.lksSnefK203Y2lTi%2fdnInQ&w=215&h=196&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Quần" />
            <h3>Quần đùi nam</h3>
            <p>299.000 VNĐ</p>
            <button onclick="addToCart('Quần thời trang', 299000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Quần thời trang', 299000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aothun">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://tse1.mm.bing.net/th/id/OIP.Z7h0jrlQzJUog46eDFg6pgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3"
                alt="Giày sneakers" />
            <h3>Áo len nam</h3>
            <p>550.000 VNĐ</p>
            <button onclick="addToCart('Giày thể thao', 550000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Túi xách thời trang', 550000)">
                    Mua ngay
                </button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aokhoac">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://ae01.alicdn.com/kf/Sc7b305ea06ee40648ce772ea942631297.jpg" alt="Giày" />
            <h3>Áo thun đen</h3>
            <p>950.000 VNĐ</p>
            <button onclick="addToCart('Giày thể thao ', 950000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Giày thể thao ', 950000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="quan" data-subcategory="quandai">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIP.75QK1E1eu0m6dVeY3Ly4CgHaHZ?w=189&h=189&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Giày" />
            <h3>Quần caro</h3>
            <p>750.000 VNĐ</p>
            <button onclick="addToCart('Giày thể thao nữ', 750000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Giày thể thao nữ', 750000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aothun">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIF.a4Z5bQfAuVdCIOGOjwY6Yw?w=202&h=152&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Áo" />
            <h3>Áo phong cách nữ</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Áo phong cách nữ', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo phong cách nữ', 350000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aokhoac">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th?id=OIF.qqH%2bAVQW6Nkpxpet0TjmDA&w=197&h=205&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Áo" />
            <h3>Áo thời trang</h3>
            <p>150.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang', 150000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang', 150000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="phongcach" data-subcategory="congso">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIF.d8B2Kv0xqGKtxn6wI1U7EA?w=185&h=186&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Áo" />
            <h3>Áo thời trang</h3>
            <p>150.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang', 350000)">Mua
                    ngay</button></a>
        </div>




        <div class="product-card" data-category="phongcach" data-subcategory="thethao">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://th.bing.com/th/id/OIF.VHUcfskmhyyQRnA293mANQ?w=202&h=202&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3"
                alt="Quần" />
            <h3>Quần hoodie nữ</h3>
            <p>250.000 VNĐ</p>
            <button onclick="addToCart('Quần thời trang', 250000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Quần thời trang', 250000)">Mua
                    ngay</button></a>
        </div>




        <div class="product-card" data-category="quan" data-subcategory="quandai">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/vn-11134207-7ra0g-m8yk64jyngxa75.webp" alt="Quần" />
            <h3>Quần thời trang</h3>
            <p>150.000 VNĐ</p>
            <button onclick="addToCart('Quần thời trang', 150000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Quần thời trang', 150000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aovest">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/sg-11134201-7rauj-mb4uthxsclu844@resize_w900_nl.webp"
                alt="Áo" />
            <h3>Áo thời trang nam</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang', 350000)">Mua
                    ngay</button></a>
        </div>




        <div class="product-card" data-category="ao" data-subcategory="aosomi">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/vn-11134207-7r98o-lthnmiwj8c2559@resize_w900_nl.webp"
                alt="Áo" />
            <h3>Áo mùa hè</h3>
            <p>150.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang', 150000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang', 150000)">Mua
                    ngay</button></a>
        </div>




        <div class="product-card" data-category="mua" data-subcategory="dong">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/vn-11134207-7r98o-ltbue42zi7d056@resize_w900_nl.webp"
                alt="Áo" />
            <h3>Chân váy</h3>
            <p>250.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang', 250000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang', 250000)">Mua
                    ngay</button></a>
        </div>




        <div class="product-card" data-category="ao" data-subcategory="aovest">
            <span class=" wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/cn-11134207-7ras8-mbqdix87nt5l9b@resize_w900_nl.webp"
                alt="Phụ kiện" />
            <h3>Quần phong cách</h3>
            <p>250.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang', 250000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang', 250000)">Mua
                    ngay</button></a>
        </div>
        <!-- phần thêm test thử -->


        <div class="product-card" data-category="quan" data-subcategory="quanngan">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/vn-11134207-7ra0g-m8yk64jyngxa75.webp" alt="Quần" />
            <h3>Quần thời trang</h3>
            <p>150.000 VNĐ</p>
            <button onclick="addToCart('Quần thời trang', 150000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Quần thời trang', 150000)">Mua
                    ngay</button></a>
        </div>




        <div class="product-card" data-category="ao" data-subcategory="aokhoac">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/vn-11134207-7ra0g-m8yk64jyngxa75.webp" alt="Quần" />
            <h3>Quần nam caro</h3>
            <p>150.000 VNĐ</p>
            <button onclick="addToCart('Quần thời trang', 150000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Quần thời trang', 150000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="mua" data-subcategory="dong">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/vn-11134207-7ra0g-m8yk64jyngxa75.webp" alt="Quần" />
            <h3>Quần jeans</h3>
            <p>150.000 VNĐ</p>
            <button onclick="addToCart('Quần thời trang', 150000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Quần thời trang', 150000)">Mua
                    ngay</button></a>
        </div>



        <div class="product-card" data-category="ao" data-subcategory="aothun">
            <span class="wishlist" onclick="toggleFavorite(this)">♡</span>
            <img src="https://down-vn.img.susercontent.com/file/sg-11134201-7rauj-mb4uthxsclu844@resize_w900_nl.webp"
                alt="Áo" />
            <h3>Áo thời trang</h3>
            <p>350.000 VNĐ</p>
            <button onclick="addToCart('Áo thời trang', 350000)">
                Thêm vào giỏ
            </button>
            <a href="{{ url('/thanhtoan') }}"><button onclick="buyNow('Áo thời trang', 350000)">Mua
                    ngay</button></a>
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
            © 2025 Bản quyền thuộc về Shop Thời Trang. All rights reserved.
        </div>
    </footer>
    <!-- =========   js ========== -->
    <script src="{{asset('resources/js/trangchu.js')}}"></script>
    <script src="{{ asset('resources/js/cart.js') }}"></script>


</body>

</html>