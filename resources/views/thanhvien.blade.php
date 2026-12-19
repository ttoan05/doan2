<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý thành viên</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('resources/css/thanhvien.css') }}">
</head>
<body>
  <div class="sidebar">
      <h2>Shop Quần Áo</h2>
      <a href="{{ url('/admin') }}">🧾 Quản lý sản phẩm</a>
      <a href="{{ url('/thanhvien') }}" class="active">👥 Quản lý thành viên</a>
      <a href="{{ url('admin/doanhthu') }}">📊 Quản lý doanh thu</a>
      <a href="{{ url('admin/duyethang') }}">📦 Duyệt đơn hàng</a>
      <a href="{{ url('admin/khohang') }}" >🏬 Quản lý kho</a>
      <a href="{{ url('admin/chatadmin') }}" >💬 Chat Messger</a>
      <a href="{{ url('admin/saleadmin') }}" >🔥 Quản lý Sale</a>


  </div>

  <main>
      <header>
          <h1>Quản lý thành viên</h1>
          <div>
              <a href="{{ url('/') }}">Trang sản phẩm</a>
              <a href="{{ url('dangxuat') }}">Đăng xuất</a>
          </div>
      </header>
      

      {{-- Hiểm thị thông báo xóa thành viên thành công liên kết với bên MemberController --}}
      @if(session('success'))
          <p class="success">{{ session('success') }}</p>
      @endif
      {{-- Hiểm thị thông báo "Không tìm thấy tài khoản nào có quyền 'user' và chứa 'admin' liên kết với bên MemberController --}}
      @if(isset($message) && $message)
        <p class="error-message">{{ $message }}</p>
      @endif



      <!--  TÌM KIẾM THÀNH VIÊN -->
      <section>
          <h2>Tìm kiếm tài khoản</h2>
          <form action="{{ url('admin/thanhvien') }}" method="GET" class="search-form">
              <input type="text" name="keyword" placeholder="Nhập tên tài khoản hoặc Gmail..." value="{{ request('keyword') }}">
              <select name="role" class="form-select">
                    <option value="">-- Tất cả quyền --</option>
                    <option value="1" {{ request('role') === '1' ? 'selected' : '' }}>Admin</option>
                    <option value="0" {{ request('role') === '0' ? 'selected' : '' }}>User</option>
              </select>

              <button type="submit">Tìm kiếm</button>
              <a href="{{ url('admin/thanhvien') }}" class="reset-btn">Làm mới</a>
          </form>

          <p class="total-count">Tổng số tài khoản: <strong>{{ $thanhviens->count() }}</strong></p>
      </section>

      <!--  DANH SÁCH -->
      <section>
          <h2>Danh sách tài khoản</h2>
          <table>
                <tr>
                    <th>ID</th>
                    
                    <th>Gmail</th>
                    <th>Phân quyền</th>
                    <th>Hành động</th>
                </tr>

                @foreach($thanhviens as $tv)
                <tr>
                    <td>{{ $tv->id }}</td>
                    
                    <td>{{ $tv->email }}</td>
                    <td>{{ $tv->role == 1 ? 'Admin' : 'User' }}</td>
                    <td>
                        <form action="{{ url('admin/thanhvien/'.$tv->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" onclick="return confirm('Xóa tài khoản này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>

      </section>
  </main>
    <script src="{{ asset('resources/js/thanhvien.js') }}"></script>

</body>
</html>
