<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\sanphammausac;
// use App\Models\SanPham;  // Không cần import nếu dùng qua relation OrderItem::product()

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    // API trả JSON lịch sử (dùng cho lichsu.js) - Hỗ trợ filter user nếu login
    public function history(Request $request)
    {
        $userId = session()->has('user') ? session('user')->id : (Auth::check() ? Auth::id() : null);

        $query = Order::with(['items' => function ($query) {
            $query->select('id', 'order_id', 'product_id', 'name', 'price', 'quantity', 'subtotal', 'size', 'color');
        }])->orderBy('created_at', 'desc');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $orders = $query->get();

        return response()->json(['success' => true, 'orders' => $orders]);
    }

    // Trang blade hiển thị lịch sử (nếu bạn muốn load blade) - Sử dụng auth hoặc session
    public function historyPage()
    {
        $userId = session()->has('user') ? session('user')->id : (Auth::check() ? Auth::id() : null);
        
        if (!$userId) {
            return redirect('/dangnhap')->with('error', 'Vui lòng đăng nhập để xem lịch sử.');
        }

        $orders = Order::where('user_id', $userId)
                       ->with(['items.product'])  // ✅ THÊM: Load product (sanpham) cho image/tên
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);

        return view('lichsu', compact('orders'));
    }

    // Lưu đơn hàng từ JS - Sửa: status = '0' string cho varchar DB
  

public function store(Request $request)
{
    DB::beginTransaction();

    try {
        $payload = $request->all();

        $request->validate([
            'buyer' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'payment_method' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|integer',
            'items.*.name' => 'required|string|max:255',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $items = $payload['items'];
        $total = 0;

        // ✅ TRỪ SỐ LƯỢNG
        foreach ($items as $it) {

            $mausacId = $it['mausac_id'] ?? null;

            if ($mausacId) {
                $mau = sanphammausac::find($mausacId);

                if (!$mau) {
                    throw new \Exception('Màu không tồn tại');
                }

                $qty = intval($it['quantity']);

                if ($mau->so_luong <= 0) {
                    throw new \Exception('Màu "' . $mau->ten_mau . '" đã hết hàng');
                }

                if ($qty > $mau->so_luong) {
                    throw new \Exception('Chỉ còn ' . $mau->so_luong . ' sản phẩm');
                }

                $mau->so_luong -= $qty;
                $mau->save();
            }

            $price = floatval($it['price']);
            $total += $price * intval($it['quantity']);
        }

        // ✅ TẠO ORDER
        $order = Order::create([
            'user_id' => session()->has('user') ? session('user')->id : (Auth::check() ? Auth::id() : null),
            'buyer' => $payload['buyer'],
            'phone' => $payload['phone'],
            'address' => $payload['address'],
            'payment' => $payload['payment_method'] ?? 'cod',
            'note' => $payload['note'] ?? '',
            'total' => $total,
            'status' => '0',
        ]);

        // ✅ LƯU ITEMS
        foreach ($items as $it) {

            $price = floatval($it['price']);
            $qty = intval($it['quantity']);

            $order->items()->create([
                'product_id' => $it['id'] ?? null,
                'name' => $it['name'],
                'price' => $price,
                'quantity' => $qty,
                'subtotal' => $price * $qty,
                'size' => $it['size'] ?? null,
                'color' => $it['color'] ?? null,
                'image' => $it['image'] ?? null
            ]);
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'order_id' => $order->id
        ]);

    } catch (\Throwable $e) {

        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
    // Hiển thị lịch sử user (blade) - Sửa: status='1' string, with items.product
    public function userHistory(Request $request)
    {
        $userId = session()->has('user') ? session('user')->id : (Auth::check() ? Auth::id() : null);
        
        if (!$userId) {
            return redirect('/dangnhap')->with('error', 'Vui lòng đăng nhập.');
        }

        $orders = Order::where('user_id', $userId)
                       ->where('status', '1')  // ✅ SỬA: String '1' cho completed
                       ->with(['items.product'])  // ✅ THÊM: Load sanpham qua relation
                       ->orderBy('updated_at', 'desc')
                       ->paginate(10);

        return view('lichsu', compact('orders'));
    }

    // ✅ ĐƠN CHỜ DUYỆT (Admin) - Sửa: status='0' string, with items.product
    public function listPending()
    {
        $orders = Order::where('status', '0')  // ✅ SỬA: String '0' cho pending
                       ->with(['items.product'])  // ✅ THÊM: Load cho chi tiết
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('admin.duyethang', compact('orders'));
    }

    // ✅ DUYỆT ĐƠN (Admin) - Sửa: status='1' string
    public function approveOrder($id)
    {
        DB::beginTransaction();
        try {
            $order = Order::findOrFail($id);

            $totalPrice = DB::table('order_items')
                ->where('order_id', $order->id)
                ->sum('subtotal');

            $order->total = $totalPrice;
            $order->status = '1';  // ✅ SỬA: String '1' cho completed
            $order->save();

            DB::commit();
            return redirect()->back()->with('success', 'Đơn hàng #' . $id . ' đã được duyệt thành công! Tổng tiền: ' . number_format($totalPrice, 0, ',', '.') . ' VNĐ. Doanh thu đã cập nhật.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Approve order error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Lỗi khi duyệt đơn hàng: ' . $e->getMessage());
        }
    }

    // ✅ LỊCH SỬ ĐÃ DUYỆT (Admin) - THÊM: Nếu chưa có (status='1')
    public function approvedList()
    {
        $orders = Order::where('status', '1')  // ✅ String '1'
                       ->with(['items.product'])
                       ->orderBy('updated_at', 'desc')
                       ->paginate(20);

        return view('admin.lichsu', compact('orders'));
    }

    // ✅ HỦY ĐƠN HÀNG (Admin hoặc User) - Sửa: status='2' string
    public function cancelOrder($id)
    {
        DB::beginTransaction();
        try {
            $order = Order::findOrFail($id);
            
            $userId = session()->has('user') ? session('user')->id : (Auth::check() ? Auth::id() : null);
            if ($userId !== $order->user_id && !request()->user()?->isAdmin()) {
                return redirect()->back()->with('error', 'Bạn không có quyền hủy đơn này.');
            }

            if ($order->status == '1') {  // ✅ SỬA: String '1'
                return redirect()->back()->with('error', 'Đơn hàng đã được duyệt, không thể hủy.');
            }

            $order->status = '2';  // ✅ SỬA: String '2' cho cancelled
            $order->save();

            DB::commit();
            return redirect()->back()->with('success', 'Đơn hàng #' . $id . ' đã được hủy thành công!');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Cancel order error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Lỗi khi hủy đơn hàng: ' . $e->getMessage());
        }
    }

    // ✅ THỐNG KÊ DOANH THU (Admin) - Sửa: status='1' string, thêm log debug (ngày 27/11/2025)
    public function doanhThu(Request $request)
    {
        // ✅ THÊM: Log timezone để debug (phải set 'Asia/Ho_Chi_Minh' trong config/app.php)
        Log::info('App timezone: ' . config('app.timezone') . ' | Now (27/11/2025): ' . now()->toDateTimeString());

        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $tong_don_hang = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                            ->where('status', '1')  // ✅ SỬA: String '1'
                            ->count();

        $tongdoanhthu = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                            ->where('status', '1')
                            ->sum('total');

        $tong_san_pham_da_ban = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
                                        ->whereBetween('orders.created_at', [$startDate, $endDate . ' 23:59:59'])
                                        ->where('orders.status', '1')
                                        ->sum('order_items.quantity');

        $doanhthu_trungbinh = $tong_don_hang > 0 ? $tongdoanhthu / $tong_don_hang : 0;

        $chitiet_sanpham = OrderItem::join('sanpham', 'sanpham.id', '=', 'order_items.product_id')
                                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                                    ->whereBetween('orders.created_at', [$startDate, $endDate . ' 23:59:59'])
                                    ->where('orders.status', '1')
                                    ->select(
                                        'order_items.order_id', // ⭐ THÊM DÒNG NÀY
                                        'sanpham.tensanpham',
                                        'order_items.quantity',
                                        'order_items.price',
                                        DB::raw('order_items.quantity * order_items.price AS subtotal')
                                    )
                                    ->paginate(10);

        $doanhthu_homnay = Order::whereDate('created_at', now())
            ->where('status', '1')  // ✅ SỬA: String '1'
            ->sum('total');
        Log::info('Debug hôm nay (27/11/2025): Sum=' . $doanhthu_homnay . ' VNĐ | Count=' . 
            Order::whereDate('created_at', now())->where('status', '1')->count());

        $doanhthu_thangnay = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', '1')
            ->sum('total');
        Log::info('Debug tháng nay (11/2025): Sum=' . $doanhthu_thangnay . ' VNĐ | Count=' . 
            Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->where('status', '1')->count());
        
        $doanhthu_theo_ngay = Order::select(
            DB::raw('DATE(created_at) as ngay'),
            DB::raw('SUM(total) as doanhthu')
        )
        ->whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->where('status', '1')
        ->groupBy('ngay')
        ->orderBy('ngay')
        ->get();

         $doanhthu_theo_thang = Order::select(
            DB::raw('MONTH(created_at) as thang'),
            DB::raw('SUM(total) as doanhthu')
        )
        ->whereYear('created_at', now()->year)
        ->where('status', '1')
        ->groupBy('thang')
        ->orderBy('thang')
        ->get();

        return view('doanhthu', [
            'tongdoanhthu' => $tongdoanhthu,
            'tong_san_pham_da_ban' => $tong_san_pham_da_ban,
            'tong_don_hang' => $tong_don_hang,
            'doanhthu_trungbinh' => $doanhthu_trungbinh,
            'chitiet_sanpham' => $chitiet_sanpham,
            'doanhthu_homnay' => $doanhthu_homnay,
            'doanhthu_thangnay' => $doanhthu_thangnay,
            'doanhthu_theo_ngay' => $doanhthu_theo_ngay,
            'doanhthu_theo_thang' => $doanhthu_theo_thang,
        ]);

        
    }


  // Hiện danh sách các sản phẩm đã mua bên admin doanh thu
    // public function getOrderDetail($id)
    // {
    //     $order = Order::with(['items.product'])->find($id);

    //     if (!$order) {
    //         return response()->json(['error' => 'Không tìm thấy đơn'], 404);
    //     }

    //     return response()->json([
    //         'buyer' => $order->buyer,
    //         'phone' => $order->phone,
    //         'address' => $order->address,
    //         'payment' => $order->payment,
    //         'total' => $order->total,

    //         'items' => $order->items()->get()->map(function($item){
    //             return [
    //                 'name' => $item->product->tensanpham ?? $item->name ?? 'Không có tên',
    //                 'quantity' => $item->quantity,
    //                 'price' => $item->price,
    //                 'image' => $item->image
                    
    //             ];
    //         })
    //     ]);
    // }
    public function getOrderDetail($id)
{
    $order = Order::with(['items.product', 'items.mauSac'])->find($id);

    if (!$order) {
        return response()->json(['error' => 'Không tìm thấy đơn'], 404);
    }

    return response()->json([
        'buyer' => $order->buyer,
        'phone' => $order->phone,
        'address' => $order->address,
        'payment' => $order->payment,
        'items' => $order->items()->get()->map(function($item){
            return [
                'name' => $item->product->tensanpham ?? $item->name ?? 'Không có tên',
                'image' =>
                    $item->mauSac->hinhanh
                    ?? $item->product->hinhanh
                    ?? $item->image
                    ?? null,
            ];
        })->values(),
    ]);
}

    
    






// Trang hàng đã mua của người dùng
public function daMuaHang()
    {
        // Kiểm tra user_id từ session hoặc Auth (ưu tiên Auth nếu đã setup)
        $userId = null;
        if (Auth::check()) {
            $userId = Auth::id();
        } elseif (session()->has('user')) {
            $userId = session('user')->id;
        }

        if (!$userId) {
            return redirect('/dangnhap')->with('error', 'Vui lòng đăng nhập để xem lịch sử mua hàng');
        }

        // Load orders với relationship để tránh N+1 query và null product
        $orders = Order::where('user_id', $userId)
            ->with(['items.product']) // Load items và product của từng item
            ->orderBy('created_at', 'desc')
            ->get();

        return view('damuahang', compact('orders')); // Giả sử view là damuahang.blade.php
    }

    
}