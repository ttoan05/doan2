<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SanphamController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\CheckoutController;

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
Route::view('/lichsu', 'lichsu')->name('lichsu');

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