<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Quản Trị</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('resources/css/admin.css') }}">
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Shop Quần Áo</h2>
        <div class="menu-title">🏠 Trang chủ</div> <!-- Không nhấn được -->
        <a href="{{ url('admin/sanpham') }}" class="active"><i>🧾</i> Quản lý sản phẩm</a>
        <a href="{{ url('admin/thanhvien') }}"><i>👥</i> Quản lý thành viên</a>
        <a href="{{ url('admin/doanhthu') }}">📊 Quản lý doanh thu</a>
        <a href="{{ url('admin/duyethang') }}" >📦 Duyệt đơn hàng</a>
        <a href="{{ url('admin/khohang') }}" >🏬 Quản lý kho</a>
        <a href="{{ url('admin/chatadmin') }}" >💬 Chat Messger</a>
        <a href="{{ url('admin/saleadmin') }}" >🔥 Quản lý Sale</a>
        


    </div>

    <!-- Main -->
    <main>
        <header>
            <h1>Quản lý sản phẩm</h1>
            <div>
                <a href="{{ url('/') }}">Trang Sản Phẩm</a>
                <a href="{{ url('dangxuat') }}">Đăng xuất</a>
            </div>
        </header>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        <section>
            <h2>Thêm / Cập nhật sản phẩm</h2>
            <form id="productForm" action="{{ url('admin/sanpham/store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="productId">
                <input type="text" name="tensanpham" id="tensanpham" placeholder="Tên sản phẩm" required>
                <input type="number" name="gia" id="gia" placeholder="Giá" required>
                <input type="text" name="hinhanh" id="hinhanh" placeholder="Đường dẫn hình ảnh" required>
                <input type="text" name="danhmuc" id="danhmuc" placeholder="Danh mục" required>
                <input type="text" name="phanloai" id="phanloai" placeholder="Phân loại" required>
                <button type="submit" id="submitBtn">Thêm sản phẩm</button>
                <button type="reset">Hủy</button>
            </form>
        </section>

        <section>
            <h2>Danh sách sản phẩm</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Phân loại</th>
                    <th>Màu sắc</th>
                    <th>Hành động</th>
                </tr>
                @foreach($sanphams as $sp)
                <tr>
                    <td>{{ $sp->id }}</td>
                    <td><img src="{{ $sp->hinhanh }}" alt=""></td>
                    <td>{{ $sp->tensanpham }}</td>
                    <td>{{ number_format($sp->gia, 0, ',', '.') }} VNĐ</td>
                    <td>{{ $sp->danhmuc }}</td>
                    <td>{{ $sp->phanloai }}</td>
                    <!-- 👇 MÀU SẮC -->
                    <td>
                        <button onclick="toggleColor({{ $sp->id }})">Xem màu</button>

                        <div id="color-box-{{ $sp->id }}" style="display:none; margin-top:10px;">

                            <!-- FORM THÊM / SỬA MÀU -->
                            <form action="{{ url('admin/mausac/store/'.$sp->id) }}" method="POST">
                                @csrf
                                <input type="text" name="ten_mau" placeholder="Tên màu">
                                <input type="text" name="ma_mau" placeholder="#ff0000">
                                <input type="text" name="mau_chu" placeholder="Màu chữ (vd: black)">
                                <input type="text" name="hinhanh" placeholder="Link ảnh">
                                <input type="number" name="so_luong" placeholder="Số lượng">

                                <button type="submit" class="btn-submit-color">Thêm</button>
                            </form>

                            <hr>

                            <!-- DANH SÁCH MÀU -->
                            <div class="color-list">
                                @foreach($sp->mausac as $mau)
                                    <div class="color-item">

                                        <!-- ẢNH -->
                                        <img src="{{ $mau->hinhanh }}">

                                        <!-- PREVIEW MÀU -->
                                        <div class="color-preview" style="background: {{ $mau->ma_mau }}"></div>

                                        <!-- TÊN MÀU -->
                                        <div class="color-name" style="color: {{ $mau->mau_chu }}">
                                            {{ $mau->ten_mau }}
                                        </div>

                                        <!-- SỐ LƯỢNG -->
                                        <div class="color-sl">SL: {{ $mau->so_luong }}</div>

                                        <!-- ACTION -->
                                        <div class="color-actions">
                                            <button 
                                                onclick="editColor(
                                                    {{ $mau->id }},
                                                    '{{ $mau->ten_mau }}',
                                                    '{{ $mau->ma_mau }}',
                                                    '{{ $mau->mau_chu }}',
                                                    '{{ $mau->hinhanh }}',
                                                    {{ $mau->so_luong }},
                                                    {{ $sp->id }}
                                                )"
                                                class="btn-edit"
                                            >
                                                Sửa
                                            </button>

                                            <a href="{{ url('admin/mausac/delete/'.$mau->id) }}" class="btn-delete">
                                                Xóa
                                            </a>
                                        </div>

                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </td>

                    <!-- HÀNH ĐỘNG -->
                    <td>
                        <button class="edit-btn" onclick="editProduct({{ $sp->id }}, '{{ $sp->tensanpham }}', {{ $sp->gia }}, '{{ $sp->hinhanh }}', '{{ $sp->danhmuc }}', '{{ $sp->phanloai }}')">Sửa</button>

                        <form action="{{ url('admin/sanpham/'.$sp->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" onclick="return confirm('Xóa sản phẩm này?')">Xóa</button>
                        </form>
                    </td>
                
                @endforeach
            </table>
        </section>
    </main>

    <script>
        const BASE_URL = "{{ url('') }}";
    </script>
    <script src="{{ asset('resources/js/admin.js') }}"></script>
</body>
</html>
