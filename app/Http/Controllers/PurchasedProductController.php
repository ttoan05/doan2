<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PurchasedProductController extends Controller
{
    // public function index()
    // {
    //     // Kiểm tra đăng nhập dựa trên session vì bạn không dùng Auth
    //     if (!session()->has('user_id')) {
    //         return redirect()->route('damuahang');
    //     }

    //     // Lấy user_id từ session
    //     $userId = session('user_id');

    //     // Lấy danh sách đơn hàng của user đó
    //     $orders = \App\Models\Order::where('user_id', $userId)
    //         ->with('items.product')
    //         ->latest()
    //         ->get();

    //     return view('purchased-products.index', compact('orders'));
    // }
}