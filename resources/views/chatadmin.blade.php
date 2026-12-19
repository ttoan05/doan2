<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('') }}">

    <title>Admin Support Chat</title>
    <link rel="stylesheet" href="{{ asset('resources/css/chatadmin.css') }}">
    <!-- các link css khác nếu có -->
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar main-sidebar">
        <h2>Shop Quần Áo</h2>
        <div class="menu-title">🏠 Trang chủ</div> <!-- Không nhấn được -->
        <a href="{{ url('/admin') }}" ><i>🧾</i> Quản lý sản phẩm</a>
        <a href="{{ url('admin/thanhvien') }}"><i>👥</i> Quản lý thành viên</a>
        <a href="{{ url('admin/doanhthu') }}">📊 Quản lý doanh thu</a>
        <a href="{{ url('admin/duyethang') }}" >📦 Duyệt đơn hàng</a>
        <a href="{{ url('admin/khohang') }}" >🏬 Quản lý kho</a>
        <a href="{{ url('admin/chatadmin') }}" class="active"><i>💬</i> Chat Messger</a>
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


    <div class="chat-app">

        <!-- SIDEBAR -->
        <div class="sidebar">

            <div class="sidebar-header">
                💬 Khách đang chat
            </div>

            <div class="user-list" id="userList"></div>

        </div>

        <!-- CHAT -->
        <div class="chat-area">

            <div class="chat-header">
                Đang chat với: <span id="currentUser">Chưa chọn</span>
            </div>

            <div class="chat-body" id="chatBody">
                <p style="color:#888">Chọn người dùng để bắt đầu chat</p>
            </div>

            <div class="chat-footer">
                <input id="adminInput" placeholder="Nhập tin nhắn..." />
                <button onclick="sendAdminMessage()">Gửi</button>
            </div>

        </div>

    </div>
</main>

<script src="{{ asset('resources/js/chatadmin.js') }}"></script>
{{-- <script src="{{asset('resources/js/chatuser.js')}}"></script> --}}

</body>
</html>
