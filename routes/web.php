<?php

use Illuminate\Support\Facades\Route;
//Admin và user và login
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


//Phần này bên trang chủ dùng để lien kết đến các trang khác

Route::get('/dangnhap', function () {
    return view('dangnhap');
});
Route::get('/dangky', function () {
    return view('dangky');
});
Route::get('/giohang', function () {
    return view('giohang');
});

Route::get('/lichsu', function () {
    return view('lichsu');
});

Route::get('/quangcao', function () {
    return view('quangcao');
});

//Gọi admin
Route::get('/admin', function () {
    return view('admin'); // gọi tới resources/views/admin.blade.php
});




//backend
// Route::get('/', function () {
//     return view('welcome');
// });


//phần này bên trang thanh toán
Route::get('/thanhtoan', function () {
    return view('thanhtoan'); // resources/views/thanhtoan.blade.php
});

// Route::get('/', function () {
//     return view('welcome'); // trang chủ
// })->name('home');



// Phần này bên thanh toán trả về đăng nhập
Route::get('/', function () {
    return view('welcome');
});



//Phần đăng nhập đăng xuất

// Trang chủ
Route::get('/webbanquanao', function () {
    return view('welcome'); // file trangchu.blade.php
});

// Xử lý đăng nhập
Route::post('/dangnhap', [LoginController::class, 'login']);

// Xử lý đăng xuất
Route::get('/dangxuat', function () {
    session()->forget('user'); // Xóa session đăng nhập
    return redirect('/dangnhap'); // Quay lại trang đăng nhập
});