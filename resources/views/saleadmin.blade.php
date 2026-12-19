<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sale</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('resources/css/saleadmin.css') }}">
</head>
<body>

<div class="sidebar">
    <h2>Shop Quần Áo</h2>
    <a href="{{ url('/admin') }}">🧾 Quản lý sản phẩm</a>
    <a href="{{ url('admin/thanhvien') }}">👥 Quản lý thành viên</a>
    <a href="{{ url('admin/doanhthu') }}">📊 Quản lý doanh thu</a>
    <a href="{{ url('admin/duyethang') }}">📦 Duyệt đơn hàng</a>
    <a href="{{ url('admin/khohang') }}">🏬 Quản lý kho</a>
    <a href="{{ url('admin/chatadmin') }}">💬 Chat Messenger</a>
    <a href="{{ url('/admin/saleadmin') }}" class="active">🔥 Quản lý Sale</a>
</div>

<main>

<header>
    <h1>🔥 Quản lý Sale</h1>
    <div>
        <a href="{{ url('/') }}">Trang sản phẩm</a>
        <a href="{{ url('dangxuat') }}">Đăng xuất</a>
    </div>
</header>

{{-- THÔNG BÁO --}}
@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

{{-- ================= FORM TẠO / SỬA SALE ================= --}}
<section class="sale-box">
    <h2>
        {{ isset($saleDangSua) && $saleDangSua ? '✏️ Cập nhật Sale' : '🚀 Tạo chương trình Sale' }}
    </h2>

    <form method="POST"
          action="{{ isset($saleDangSua) && $saleDangSua
              ? url('admin/saleadmin/update/'.$saleDangSua->id)
              : url('admin/saleadmin/store') }}">
        @csrf

        <input type="text"
               name="ten_sale"
               placeholder="Tên sale"
               value="{{ $saleDangSua->ten_sale ?? '' }}"
               required>

        <input type="number"
               name="phantram"
               min="1"
               max="90"
               placeholder="% giảm"
               value="{{ $saleDangSua->phantram_giam ?? '' }}"
               required>

        <input type="datetime-local"
               name="bat_dau"
               value="{{ isset($saleDangSua)
                   ? date('Y-m-d\TH:i', strtotime($saleDangSua->bat_dau))
                   : '' }}"
               required>

        <input type="datetime-local"
               name="ket_thuc"
               value="{{ isset($saleDangSua)
                   ? date('Y-m-d\TH:i', strtotime($saleDangSua->ket_thuc))
                   : '' }}"
               required>

        <h3>🛒 Chọn sản phẩm áp dụng</h3>

        <div class="product-list">
            @foreach($sanpham as $sp)
                <div class="product-item">
                    <label>
                        <input type="checkbox"
                            name="sanpham_ids[]"
                            value="{{ $sp->id }}"
                            {{ isset($sanphamDaChon) && in_array($sp->id, $sanphamDaChon) ? 'checked' : '' }}>
                        {{ $sp->tensanpham }}
                    </label>
                </div>
            @endforeach
        </div>

        <button type="submit">
            {{ isset($saleDangSua) && $saleDangSua ? '💾 Cập nhật Sale' : '🚀 Bật Sale' }}
        </button>

        @if(isset($saleDangSua) && $saleDangSua)
            <a href="{{ url('admin/saleadmin') }}" style="margin-left:10px">
                ❌ Hủy sửa
            </a>
        @endif
    </form>
</section>

{{-- ================= DANH SÁCH SALE ================= --}}
<section class="sale-box">
    <h2>📋 Danh sách Sale</h2>

    <table border="1" width="100%" cellpadding="10">
        <thead>
            <tr>
                <th>Tên Sale</th>
                <th>% Giảm</th>
                <th>Bắt đầu</th>
                <th>Kết thúc</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        @foreach($sales as $sale)
            <tr @if(isset($saleDangSua) && $saleDangSua && $saleDangSua->id == $sale->id)
                style="background:#fff3cd"
            @endif>
                <td>{{ $sale->ten_sale }}</td>
                <td>{{ $sale->phantram_giam }}%</td>
                <td>{{ $sale->bat_dau }}</td>
                <td>{{ $sale->ket_thuc }}</td>
                <td>
                    <a href="{{ url('admin/saleadmin?edit='.$sale->id) }}">✏️ Sửa</a>

                    <form action="{{ url('admin/saleadmin/delete/'.$sale->id) }}"
                          method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Xóa sale này?')">
                        @csrf
                        <button type="submit">🗑️ Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>

</main>
</body>
</html>