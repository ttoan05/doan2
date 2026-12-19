<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý doanh thu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('resources/css/doanhthu.css') }}">
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2>Shop Quần Áo</h2>

        <a href="{{ url('/admin') }}">📦 Quản lý sản phẩm</a>
        <a href="{{ url('admin/thanhvien') }}">👥 Quản lý thành viên</a>
        <a href="{{ url('admin/doanhthu') }}" class="active">📊 Quản lý doanh thu</a>
        <a href="{{ url('admin/duyethang') }}">📦 Duyệt đơn hàng</a>
        <a href="{{ url('admin/khohang') }}" >🏬 Quản lý kho</a>
        <a href="{{ url('admin/chatadmin') }}" ><i>💬</i> Chat Messger</a>
        <a href="{{ url('admin/saleadmin') }}" >🔥 Quản lý Sale</a>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="page-header">
            <h1>Quản lý doanh thu</h1>

            <div class="header-buttons">
                <a href="{{ url('/') }}" class="btn">Trang sản phẩm</a>
                <a href="{{ url('dangxuat') }}" class="btn logout">Đăng xuất</a>
            </div>
        </header>

        <!-- PHẦN TỔNG DOANH THU -->
        <section class="card">
            <h2 class="section-title">📊 Thống kê doanh thu</h2>

            <div class="revenue-grid">

                <div class="item">
                    <p>💰 Tổng doanh thu</p>
                    <h3>{{ number_format($tongdoanhthu, 0, ',', '.') }} VNĐ</h3>
                </div>

                <div class="item">
                    <p>📦 Tổng sản phẩm đã bán</p>
                    <h3>{{ $tong_san_pham_da_ban }}</h3>
                </div>

                <div class="item">
                    <p>🛒 Tổng đơn hàng</p>
                    <h3>{{ $tong_don_hang }}</h3>
                </div>

                <div class="item">
                    <p>📈 Doanh thu trung bình / đơn</p>
                    <h3>{{ number_format($doanhthu_trungbinh, 0, ',', '.') }} VNĐ</h3>
                </div>

                <!-- 🆕 DOANH THU TRONG NGÀY -->
                <div class="item">
                    <p>📆 Doanh thu hôm nay</p>
                    <h3>{{ number_format($doanhthu_homnay ?? 0, 0, ',', '.') }} VNĐ</h3>
                    @if(($doanhthu_homnay ?? 0) == 0) <small style="color: #999;">Chưa có đơn duyệt hôm nay</small> @endif
                </div>

                <div class="item">
                    <p>🗓️ Doanh thu tháng này</p>
                    <h3>{{ number_format($doanhthu_thangnay ?? 0, 0, ',', '.') }} VNĐ</h3>
                    @if(($doanhthu_thangnay ?? 0) == 0) <small style="color: #999;">Chưa có đơn duyệt tháng này</small> @endif  <!-- ✅ Thêm -->
                </div>

            </div>
        </section>

        <!-- BIỂU ĐỒ -->
        <section class="card" style="margin-top: 30px;">
           <!-- <h2 class="section-title">📊 Biểu đồ doanh thu</h2> --> 

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                
                <!-- BIỂU ĐỒ ĐƯỜNG -->
                <div>
                    <h3 style="margin-bottom:10px;">Doanh thu trong tháng</h3>
                    <canvas id="lineChart"></canvas>
                </div>

                <!-- BIỂU ĐỒ CỘT -->
                <div>
                    <h3 style="margin-bottom:10px;">Doanh thu theo tháng</h3>
                    <canvas id="barChart"></canvas>
                </div>

            </div>
        </section>
        <script>
            window.chartData = {
                ngayLabels: {!! json_encode($doanhthu_theo_ngay->pluck('ngay')) !!},
                ngayData: {!! json_encode($doanhthu_theo_ngay->pluck('doanhthu')) !!},

                thangLabels: {!! json_encode($doanhthu_theo_thang->pluck('thang')->map(fn($t) => 'Tháng ' . $t)) !!},
                thangData: {!! json_encode($doanhthu_theo_thang->pluck('doanhthu')) !!}
            };
        </script>

        <!-- PHẦN CHI TIẾT SẢN PHẨM ĐÃ BÁN -->
        {{-- <section class="card" style="margin-top: 30px;">
            <h2 class="section-title">📦 Chi tiết sản phẩm đã bán</h2>

            <table class="detail-table">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Giá (VNĐ)</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($chitiet_sanpham as $sp)
                        <tr class="product-row" data-id="{{ $sp->order_id }}">
                            <td>{{ $sp->tensanpham }}</td>
                            <td>{{ $sp->quantity }}</td>
                            <td>{{ number_format($sp->price, 0, ',', '.') }}</td>
                            <td>{{ number_format($sp->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding: 10px;">
                                Không có sản phẩm nào được bán.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination-container">
                {{ $chitiet_sanpham->links('pagination::bootstrap-4') }}
            </div>
        </section> --}}

        <!-- PHẦN CHI TIẾT SẢN PHẨM ĐÃ BÁN -->
        <section class="card" style="margin-top: 30px;">
            <h2 class="section-title">📦 Chi tiết sản phẩm đã bán</h2>

            <table class="detail-table">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Giá (VNĐ)</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($chitiet_sanpham as $sp)
                        <tr class="product-row" data-id="{{ $sp->order_id }}">
                            <td>{{ $sp->tensanpham }}</td>
                            <td>{{ $sp->quantity }}</td>
                            <td>{{ number_format($sp->price, 0, ',', '.') }}</td>
                            <td>{{ number_format($sp->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding: 10px;">
                                Không có sản phẩm nào được bán.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination-container">
                {{ $chitiet_sanpham->links('pagination::bootstrap-4') }}
            </div>
        </section>

        <!-- Template chi tiết đơn hàng -->
        <template id="order-detail-template">
            <tr class="detail-row">
                <td colspan="4">
                    <div class="order-box">
                        <div class="order-info">
                            <p><b>👤 Người nhận:</b> <span class="js-buyer"></span></p>
                            <p><b>📞 Điện thoại:</b> <span class="js-phone"></span></p>
                            <p><b>📍 Địa chỉ:</b> <span class="js-address"></span></p>
                            <p><b>💳 Thanh toán:</b> <span class="js-payment"></span></p>
                        </div>

                        <div class="order-items js-items"></div>
                    </div>
                </td>
            </tr>
        </template>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{asset('resources/js/doanhthu.js')}}"></script>
</body>

</html>