<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SanphamController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KhoController;
use App\Http\Controllers\Admin\DoanhThuController;  // Import đúng

/*
|--------------------------------------------------------------------------
| TRANG NGƯỜI DÙNG
|--------------------------------------------------------------------------
*/

// Trang chủ
Route::get('/', [SanphamController::class, 'showAll'])->name('home');

// Trang tĩnh (view trực tiếp)
Route::view('/giohang', 'giohang')->name('giohang');
Route::view('/quangcao', 'quangcao')->name('quangcao');
Route::view('/thanhtoan', 'thanhtoan')->name('thanhtoan');
//Route::view('/lichsu', 'lichsu')->name('lichsu');

// Đăng nhập / đăng ký
Route::get('/dangnhap', [LoginController::class, 'showLogin'])->name('dangnhap');
Route::post('/dangnhap', [LoginController::class, 'login'])->name('dangnhap.post');
Route::get('/dangky', [LoginController::class, 'showRegister'])->name('dangky');
Route::post('/dangky', [LoginController::class, 'dangKy'])->name('dangky.post');
Route::get('/dangxuat', [AuthController::class, 'logout'])->name('dangxuat');
 
/*
|--------------------------------------------------------------------------
| KHU VỰC QUẢN TRỊ (CHỈ ADMIN MỚI ĐƯỢC TRUY CẬP)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['admin.auth'])->group(function () {
    Route::get('/', [AdminController::class, 'admin'])->name('admin');
    Route::post('/sanpham/store', [AdminController::class, 'store'])->name('admin.sanpham.store');
    Route::put('/sanpham/{id}', [AdminController::class, 'update'])->name('admin.sanpham.update');
    Route::delete('/sanpham/{id}', [AdminController::class, 'destroy'])->name('admin.sanpham.destroy');
});

/*
|--------------------------------------------------------------------------
| THANH TOÁN & LỊCH SỬ ĐƠN HÀNG
|--------------------------------------------------------------------------
*/
Route::post('/thanhtoan', [OrderController::class, 'store'])->name('thanhtoan.store');
Route::get('/lichsu', [OrderController::class, 'historyPage'])->name('lichsu');
Route::get('/api/lichsu', [OrderController::class, 'history'])->name('api.lichsu');

/*
|--------------------------------------------------------------------------
| API & ROUTE PHỤ TRỢ
|--------------------------------------------------------------------------
*/
Route::get('/giohang/count', function () {
    if (!session()->has('user')) {
        return response()->json(['count' => 0]);
    }
    return response()->json(['count' => 0]); // Placeholder
})->name('giohang.count');



Route::get('admin/thanhvien', [MemberController::class, 'index']);
Route::post('admin/thanhvien/store', [MemberController::class, 'store']);
Route::delete('admin/thanhvien/{id}', [MemberController::class, 'destroy']);


//Doanh thu sản phẩm trong admin
//Route::get('admin/doanhthu', [App\Http\Controllers\AdminController::class, 'doanhthu']);



//  Trang danh sách đơn hàng CHỜ DUYỆT (admin)
Route::get('admin/duyethang', [AdminController::class, 'listPending'])->name('admin.duyethang');

//  Xác nhận DUYỆT đơn hàng (admin)
Route::post('admin/duyet/{id}', [AdminController::class, 'approveOrder'])->name('admin.duyet');

// Trang chi tiết sản phẩm mới đc caap nhật
Route::get('/sanpham/{id}', [SanphamController::class, 'show'])->name('sanpham.chitietsp');


// Trang hàng đã mua
//Route::get('/damuahang', [OrderController::class, 'historyPage'])->name('orders.history');

Route::get('/damuahang', [OrderController::class, 'damuahang']);


//kho hàng bên admin
// Trang giao diện chính quản lý kho

Route::get('admin/khohang', [KhoController::class, 'index']);
Route::post('admin/khohang/nhaphang', [KhoController::class, 'nhapHang']);
Route::post('admin/khohang/xuathang', [KhoController::class, 'xuatHang']);



Route::get('/admin/doanhthu', [App\Http\Controllers\AdminController::class, 'doanhThu'])->name('admin.doanhthu');




Route::prefix('admin')->middleware('admin')->group(function () {  // Giả sử middleware admin
    
    Route::get('/doanhthu', [OrderController::class, 'doanhThu']);
});