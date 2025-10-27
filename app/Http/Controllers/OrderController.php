<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // API trả JSON lịch sử (dùng cho lichsu.js)
    public function history(Request $request)
    {
        // Nếu cần chỉ trả orders của user login:
        $userId = session()->has('user') ? session('user')->id : null;

        $query = Order::with('items')->orderBy('created_at', 'desc');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $orders = $query->get();

        return response()->json(['success' => true, 'orders' => $orders]);
    }

    // Trang blade hiển thị lịch sử (nếu bạn muốn load blade)
    public function historyPage()
    {
        return view('lichsu'); // file resources/views/lichsu.blade.php
    }

    // Lưu đơn hàng từ JS
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $payload = $request->all();

            // Basic validation (bạn có thể mở rộng)
            $request->validate([
                'buyer' => 'required|string|max:255',
                'phone' => 'required|string|max:50',
                'address' => 'required|string|max:500',
                'payment_method' => 'nullable|string|max:100',
                'items' => 'required|array|min:1',
            ]);

            // Tính tổng từ items (an toàn)
            $items = $payload['items'];
            $total = 0;
            foreach ($items as $it) {
                $price = isset($it['price']) ? floatval($it['price']) : 0;
                $qty = isset($it['quantity']) ? intval($it['quantity']) : 1;
                $total += $price * $qty;
            }

            // Lưu order
            $order = Order::create([
                'user_id' => session()->has('user') ? session('user')->id : null,
                'buyer' => $payload['buyer'],
                'phone' => $payload['phone'], // dòng này phải có
                'address' => $payload['address'],
                'payment' => $payload['payment_method'] ?? 'cod',
                'note' => $payload['note'] ?? '',
                'total' => $total,
                'status' => 'pending',
            ]);


            // Lưu order items
            foreach ($items as $it) {
                // lấy product_id từ nhiều key có thể (id, product_id, productId)
                $productId = isset($it['id']) ? intval($it['id']) :
                              (isset($it['product_id']) ? intval($it['product_id']) :
                              (isset($it['productId']) ? intval($it['productId']) : null));

                // Nếu productId null -> đặt 0 hoặc null (tùy DB). Nhưng tốt nhất là kiểm tra
                if (!$productId) {
                    // nếu muốn từ chối giao dịch khi thiếu product_id:
                    // throw new \Exception("Thiếu product_id cho item: " . json_encode($it));
                    $productId = null;
                }

                $price = isset($it['price']) ? floatval($it['price']) : 0;
                $qty = isset($it['quantity']) ? intval($it['quantity']) : 1;
                $subtotal = $price * $qty;

                $order->items()->create([
                    'product_id' => $productId,
                    'price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);


            }

            DB::commit();
            return response()->json(['success' => true, 'order_id' => $order->id]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Order save error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Lỗi khi lưu đơn hàng', 'error' => $e->getMessage()], 500);
        }
    }
}