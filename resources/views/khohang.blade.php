<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Quản lý kho</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('resources/css/khohang.css') }}">
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
      <h2>Shop Quần Áo</h2>
      <a href="{{ url('/admin') }}">🧾 Quản lý sản phẩm</a>
      <a href="{{ url('admin/thanhvien') }}">👥 Quản lý thành viên</a>
      <a href="{{ url('admin/doanhthu') }}">📊 Quản lý doanh thu</a>
      <a href="{{ url('admin/duyethang') }}">📦 Duyệt đơn hàng</a>
      <a href="{{ url('admin/khohang') }}" class="active">🏬 Quản lý kho</a>
      <a href="{{ url('admin/chatadmin') }}" >💬 Chat Messger</a>
      <a href="{{ url('admin/saleadmin') }}" >🔥 Quản lý Sale</a>
  </div>

  <main>
      <header>
          <h1>Quản lý kho – Lịch sử nhập & xuất hàng</h1>
          <div>
              <a href="{{ url('/') }}">Trang sản phẩm</a>
              <a href="{{ url('dangxuat') }}">Đăng xuất</a>
          </div>
      </header>

      <!-- Thông báo -->
      <div id="notification"></div>
      
      @if(session('success'))
          <p class="success">{{ session('success') }}</p>
      @endif
      @if(session('error'))
          <p class="error">{{ session('error') }}</p>
      @endif

      <!-- Hiển thị lỗi validation -->
      @if($errors->any())
          <div class="error">
              <ul style="margin: 0; padding-left: 20px;">
                  @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif

      <!-- Form Nhập hàng -->
      <section class="box">
          <h2>+ Nhập hàng mới</h2>
          <form action="{{ url('admin/khohang/nhaphang') }}" method="POST" class="form-flex form-nhap" id="form-nhap">
              @csrf
              <input type="text" name="tensanpham" placeholder="Tên sản phẩm..." required value="{{ old('tensanpham') }}">
              <input type="number" name="soluong" placeholder="Số lượng nhập" required min="1" value="{{ old('soluong') }}">
              <input type="number" name="gia" placeholder="Giá nhập mỗi sản phẩm" required min="1" value="{{ old('gia') }}">
              <button type="submit">Nhập hàng</button>
          </form>
      </section>

      <!-- Form Xuất hàng -->
      <section class="box">
          <h2>- Xuất hàng</h2>
          <form action="{{ url('admin/khohang/xuathang') }}" method="POST" class="form-flex form-xuat" id="form-xuat">
              @csrf
              <input type="text" name="tensanpham" placeholder="Tên sản phẩm..." required value="{{ old('tensanpham') }}">
              <input type="number" name="soluong" placeholder="Số lượng xuất" required min="1" value="{{ old('soluong') }}">
              <button type="submit" class="btn-red">Xuất hàng</button>
          </form>
      </section>

      <!-- Phần Lịch sử -->
      <section id="lich-su-section" class="box">
          <h2>📜 Lịch sử nhập & xuất hàng</h2>
          <table class="table-history" id="table-history">
              <thead>
                  <tr>
                      <th>ID</th>
                      <th>Sản phẩm</th>
                      <th>Số lượng</th>
                      <th>Loại</th>
                      <th>Giá trị</th>
                      <th>Ngày thực hiện</th>
                  </tr>
              </thead>
              <tbody id="table-body">
                  @forelse($lichsu as $ls)
                  <tr>
                      <td>{{ $ls->id }}</td>
                      <td>{{ $ls->tensanpham }}</td>
                      <td>{{ $ls->soluong }}</td>
                      <td class="{{ $ls->loai == 'nhap' ? 'import' : 'export' }}">
                          {{ $ls->loai == 'nhap' ? 'Nhập hàng' : 'Xuất hàng' }}
                      </td>
                      <td>{{ number_format($ls->giatri ?? 0) }} đ</td>
                      <td>{{ \Carbon\Carbon::parse($ls->created_at)->format('d/m/Y H:i') }}</td>
                  </tr>
                  @empty
                  <tr><td colspan="6" style="text-align: center; padding: 20px;">Chưa có lịch sử nào. Nhập/Xuất hàng để thêm dữ liệu.</td></tr>
                  @endforelse
              </tbody>
          </table>

          <!-- Phân trang -->
          @if($lichsu->hasPages())
          <div class="pagination-container">
              <nav class="pagination-nav">
                  <ul class="pagination">
                      {{-- Nút Previous --}}
                      @if ($lichsu->onFirstPage())
                          <li class="page-item disabled">
                              <span class="page-link">‹</span>
                          </li>
                      @else
                          <li class="page-item">
                              <a class="page-link" href="{{ $lichsu->previousPageUrl() }}">‹</a>
                          </li>
                      @endif

                      {{-- Các số trang --}}
                      @php
                          $start = max($lichsu->currentPage() - 1, 1);
                          $end = min($start + 2, $lichsu->lastPage());
                          $start = max($end - 2, 1);
                      @endphp

                      @for ($i = $start; $i <= $end; $i++)
                          @if ($i == $lichsu->currentPage())
                              <li class="page-item active">
                                  <span class="page-link">{{ $i }}</span>
                              </li>
                          @else
                              <li class="page-item">
                                  <a class="page-link" href="{{ $lichsu->url($i) }}">{{ $i }}</a>
                              </li>
                          @endif
                      @endfor

                      {{-- Nút Next --}}
                      @if ($lichsu->hasMorePages())
                          <li class="page-item">
                              <a class="page-link" href="{{ $lichsu->nextPageUrl() }}">›</a>
                          </li>
                      @else
                          <li class="page-item disabled">
                              <span class="page-link">›</span>
                          </li>
                      @endif
                  </ul>
              </nav>
          </div>
          @endif
      </section>

  </main>
  <script src="{{ asset('resources/js/khohang.js') }}"></script>
</body>
</html>