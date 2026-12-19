<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử mua hàng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('resources/css/damauhang.css') }}" />
</head>
<body>
    <!-- Header Bar Mới -->
    <div class="header-bar">
        <div class="left-space"></div>

        <h1>Lịch sử mua hàng</h1>

        <!-- Nút Menu 3 gạch -->
        <div class="menu-icon" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>

        <!-- Menu xổ xuống -->
        <div class="menu-dropdown" id="menuDropdown">
            <a href="{{ url('/') }}">Trang chủ</a>
            <a href="{{ url('/giohang') }}">Giỏ hàng</a>

            @if(session()->has('user'))
                <a href="{{ url('/dangxuat') }}">Đăng xuất</a>
            @else
                <a href="{{ url('/dangnhap') }}">Đăng nhập</a>
            @endif
        </div>
    </div>


    <div class="order-container">
        <div class="container my-4">
            
            @if($orders->count() > 0)
                @foreach($orders as $index => $order)
                    @php
                        $orderNum = $index + 1;
                        $orderId = 'order-' . $orderNum;
                        $infoId = 'info-' . $orderNum;
                        $productsId = 'products-' . $orderNum;
                        $totalId = 'total-' . $orderNum;
                        $toggleId = 'toggle-' . $orderNum;
                        
                        // Format ngày tháng tiếng Việt
                        $formattedDate = $order->created_at->format('d/m/Y H:i');
                        
                        // Map status (giả sử: 1 = Đã hoàn thành, 0 = Đang giao, 2 = Đã hủy; điều chỉnh theo DB)
                        $statusMap = [
                            0 => ['text' => 'Đang giao', 'color' => '#f39c12'],
                            1 => ['text' => 'Đã hoàn thành', 'color' => '#27ae60'],
                            2 => ['text' => 'Đã hủy', 'color' => '#e74c3c']
                        ];
                        $status = $statusMap[$order->status] ?? ['text' => 'Không xác định', 'color' => '#95a5a6'];
                        
                        // Format giá tiền
                        $formatPrice = function($price) {
                            return number_format($price, 0, ',', '.') . '₫';
                        };
                    @endphp
                    
                    <!-- Đơn hàng động -->
                    <div class="order-box" id="{{ $orderId }}">
                        <!-- Header đơn hàng: Click để toggle -->
                        <div class="order-header" onclick="toggleOrder('{{ $orderId }}')">
                            <div class="order-title">Đơn hàng #{{ $order->id }}</div>
                            <div class="order-meta">
                                <span><i class="fas fa-calendar"></i> Ngày đặt: {{ $formattedDate }}</span>
                                <span style="color: {{ $status['color'] }};"><i class="fas fa-tag"></i> Trạng thái: {{ $status['text'] }}</span>
                                <i class="fas fa-chevron-down toggle-icon" id="{{ $toggleId }}"></i>
                            </div>
                        </div>
                        
                        <!-- Thông tin đơn hàng -->
                        <div class="order-info" id="{{ $infoId }}">
                            <div><i class="fas fa-user"></i><b>Người nhận:</b> {{ $order->buyer }}</div>
                            <div><i class="fas fa-phone"></i><b>Điện thoại:</b> {{ $order->phone }}</div>
                            <div><i class="fas fa-map-marker-alt"></i><b>Địa chỉ đặt hàng:</b> {{ $order->address }}</div>
                            <div><i class="fas fa-credit-card"></i><b>Phương thức thanh toán:</b> <span class="payment-method">{{ $order->payment }}</span></div>
                            @if($order->note)
                                <div><i class="fas fa-sticky-note"></i><b>Ghi chú:</b> {{ $order->note }}</div>
                            @endif
                        </div>
                        
                        <!-- Danh sách sản phẩm -->
                        <div class="products-section" id="{{ $productsId }}">
                            @foreach($order->items as $item)
                                <div class="product-item">
                                   <img 
                                        src="{{ !empty($item->product->hinhanh) ? $item->product->hinhanh : asset('images/default.jpg') }}" 
                                        alt="{{ $item->product->tensanpham ?? $item->name }}"
                                    >

                                    <div class="product-detail">
                                        <div class="product-name">{{ $item->product->tensanpham ?? $item->name }}</div>
                                        <div class="product-meta">
                                            Số lượng: {{ $item->quantity }} | 
                                            @if($item->size) Size: {{ $item->size }} | @endif
                                            @if($item->color) Màu: {{ $item->color }} @endif
                                        </div>
                                    </div>
                                    <div class="product-price">
                                        <span class="unit-price">Giá: {{ $formatPrice($item->price) }} x {{ $item->quantity }}</span>
                                        {{ $formatPrice($item->subtotal) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Tổng tiền -->
                        <div class="order-total" id="{{ $totalId }}">
                            <i class="fas fa-coins"></i> Tổng số tiền: {{ $formatPrice($order->total) }}
                        </div>
                    </div>
                @endforeach
                
            @else
                <!-- Không có đơn hàng -->
                <div class="no-orders" id="no-orders">
                    <i class="fas fa-shopping-bag"></i>
                    <p>Bạn chưa có đơn hàng nào. Hãy mua sắm ngay!</p>
                    <a href="{{ url('/') }}" class="btn btn-primary">Về trang chủ</a>
                </div>
            @endif
        </div>
    </div>

    <script src="{{ asset('resources/js/damauhang.js') }}"></script>
</body>
</html>