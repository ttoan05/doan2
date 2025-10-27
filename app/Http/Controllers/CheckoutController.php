<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;

class CheckoutController extends Controller
{
   public function store(Request $request)
{
    try {
        $user = auth()->user(); // Lấy thông tin người dùng đang đăng nhập
        Order::create([
            'buyer' => $request->buyer ?? 'Khách vãng lai',
            'total' => collect($request->items)->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            }),
            'items' => json_encode($request->items),
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'note' => $request->note,
            'status' => 'pending',
        ]);

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        Log::error('Lỗi lưu đơn hàng: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Lỗi khi lưu đơn hàng.'
        ]);
    }
}

}