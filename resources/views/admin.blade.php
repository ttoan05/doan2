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
                    <td>
                        <button class="edit-btn" onclick="editProduct({{ $sp->id }}, '{{ $sp->tensanpham }}', {{ $sp->gia }}, '{{ $sp->hinhanh }}', '{{ $sp->danhmuc }}', '{{ $sp->phanloai }}')">Sửa</button>
                        <form action="{{ url('admin/sanpham/'.$sp->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button  type="submit" class="delete-btn"  onclick="return confirm('Xóa sản phẩm này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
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
