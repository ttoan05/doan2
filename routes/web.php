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
use App\Http\Controllers\ChatController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\saleadminController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ThanhToanController;
use App\Http\Controllers\VnpayController;
use App\Models\Sanpham;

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
Route::post('/thanhtoan', [OrderController::class, 'store']);
Route::post('/thanhtoan', [OrderController::class, 'store'])->name('thanhtoan.store');


//Route::get('/lichsu', [OrderController::class, 'historyPage'])->name('lichsu');
//Route::get('/api/lichsu', [OrderController::class, 'history'])->name('api.lichsu');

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

Route::post('admin/duyet/{id}', [OrderController::class, 'approveOrder']);

// Trang chi tiết sản phẩm mới đc caap nhật
Route::get('/sanpham/{id}', [SanphamController::class, 'show'])->name('sanpham.chitietsp');


// Trang hàng đã mua
//Route::get('/damuahang', [OrderController::class, 'historyPage'])->name('orders.history');

Route::get('/damuahang', [OrderController::class, 'damuahang']);

Route::get('/admin/order-detail/{id}', [OrderController::class, 'getOrderDetail']);



//kho hàng bên admin
// Trang giao diện chính quản lý kho

Route::get('admin/khohang', [KhoController::class, 'index']);
Route::post('admin/khohang/nhaphang', [KhoController::class, 'nhapHang']);
Route::post('admin/khohang/xuathang', [KhoController::class, 'xuatHang']);



Route::get('/admin/doanhthu', [App\Http\Controllers\AdminController::class, 'doanhThu'])->name('admin.doanhthu');




Route::prefix('admin')->middleware('admin')->group(function () {  // Giả sử middleware admin
    
    Route::get('/doanhthu', [OrderController::class, 'doanhThu']);
});




// ---------------------------chat box----------------------------


Route::get('/admin/chatadmin', function () {
    return view('chatadmin');
});

// USER
Route::post('/chat/send',[ChatController::class,'send']);
Route::get('/chat/messages',[ChatController::class,'getUserMessages']);

// ADMIN
Route::get('/admin/chatadmin', fn()=> view('chatadmin'));
Route::get('/admin/chatadmin/sessions',[ChatController::class,'getChatSessions']);
Route::get('/admin/chatadmin/messages/{id}',[ChatController::class,'getAdminMessages']);
Route::post('/admin/chatadmin/reply',[ChatController::class,'adminReply']);


//---------------------------Gợi ý sản phẩm---------------------------
Route::get('/sanpham/{id}', [SanPhamController::class, 'chitiet']);
Route::get('/goi-y/{id}', [SanphamController::class, 'goiY']);


// USER
Route::get('/sale', [SaleController::class, 'sale']);

// ADMIN SALE
Route::get('admin/saleadmin', [SaleAdminController::class, 'index']);
Route::post('admin/saleadmin/store', [SaleAdminController::class, 'store']);

Route::get('admin/saleadmin/edit/{id}', [SaleAdminController::class, 'edit']);
Route::post('admin/saleadmin/update/{id}', [SaleAdminController::class, 'update']);
Route::post('admin/saleadmin/delete/{id}', [SaleAdminController::class, 'delete']);



//========================= mai làm lại   ========================


Route::post('/checkout', [CheckoutController::class, 'checkout']);

Route::get('/momo_payment', [Controller::class, 'momo_payment']);


//admin màu

Route::post('/admin/mausac/store/{id}', [SanphamController::class, 'storeMau']);
Route::get('/admin/mausac/delete/{id}', [SanphamController::class, 'deleteMau']);
Route::put('/admin/mausac/update/{id}', [SanphamController::class, 'updateMau']);