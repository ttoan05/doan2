<?php

use Illuminate\Support\Facades\Route;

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





Route::get('/dangnhap', function () {
    return view('dangnhap');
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
// route đơn giản
Route::get('/thanhtoan', [PageController::class, 'thanhtoan'])->name('thanhtoan');

// route cho trang sản phẩm
Route::get('/sanpham', [PageController::class, 'sanpham'])->name('sanpham');