<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm - Admin</title>
    <link rel="stylesheet" href="{{ asset('resources/css/admin.css') }}">
</head>

<body>
    <header class="admin-header">
        <h1>Trang Quản Trị - Shop Quần Áo</h1>
        <nav>
            <a href="{{ url('/') }}">Trang bán hàng</a>
            <a href="{{ url('/dangnhap') }}">Đăng xuất</a>
        </nav>
    </header>

    <main class="admin-container">
        <!-- Form thêm sản phẩm -->
        <section class="add-product">
            <h2>Thêm sản phẩm mới</h2>
            <form id="productForm">
                <input type="text" id="name" placeholder="Tên sản phẩm" required>
                <input type="number" id="price" placeholder="Giá sản phẩm" required>
                <input type="text" id="category" placeholder="Danh mục (áo/quần/giày/phụ kiện)" required>
                <input type="url" id="image" placeholder="Link hình ảnh" required>
                <button type="submit">➕ Thêm sản phẩm</button>
            </form>
        </section>

        <!-- Danh sách sản phẩm -->
        <section class="product-list-admin">
            <h2>Danh sách sản phẩm</h2>
            <table id="adminProductTable">
                <thead>
                    <tr>
                        <th>Hình ảnh</th>
                        <th>Tên</th>
                        <th>Giá</th>
                        <th>Danh mục</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dữ liệu JS render -->
                </tbody>
            </table>
        </section>
    </main>

    <script src="{{ asset('resources/js/admin.js') }}"></script>
</body>

</html>