<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duyệt đơn hàng</title>
    <link rel="stylesheet" href="{{ asset('resources/css/duyethang.css') }}">
</head>
<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <h1>Duyệt đơn hàng</h1>

        <div class="topbar-buttons">
            <a href="{{ url('/') }}" class="btn-blue">Trang sản phẩm</a>
            <a href="{{ url('/dangxuat') }}" class="btn-red">Đăng xuất</a>
        </div>
    </div>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Shop Quần Áo</h2>
        <a href="{{ url('/admin') }}">🧾 Quản lý sản phẩm</a>
        <a href="{{ url('admin/thanhvien') }}">👥 Quản lý thành viên</a>
        <a href="{{ url('admin/doanhthu') }}">📊 Quản lý doanh thu</a>
        <a href="{{ url('admin/duyethang') }}" class="active">📦 Duyệt đơn hàng</a>
        <a href="{{ url('admin/khohang') }}">🏬 Quản lý kho</a>
        <a href="{{ url('admin/chatadmin') }}" >💬 Chat Messger</a>
        <a href="{{ url('admin/saleadmin') }}" >🔥 Quản lý Sale</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <div class="content">
            <h2>📦 Danh sách đơn hàng chờ duyệt</h2>

            <div class="card">

                <table class="detail-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên khách hàng</th>
                            <th>Số điện thoại</th>
                            <th>Địa chỉ</th>
                            <th>Tổng tiền</th>
                            <th>Ngày đặt</th>
                            <th>Trạng thái</th>
                            <th>Duyệt</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->buyer }}</td>
                            <td>{{ $order->phone }}</td>
                            <td>{{ $order->address }}</td>
                            <td>{{ number_format($order->total) }} VNĐ</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>

                            <td>
                                <span style="color: orange; font-weight: bold;">
                                    Đang chờ xác nhận
                                </span>
                            </td>

                            <td>
                                <form action="{{ url('admin/duyet/'.$order->id) }}" method="POST">
                                    @csrf
                                    <button class="btn-blue">Xác nhận thành công</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</body>
</html>
