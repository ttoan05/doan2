<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Sanpham;  // ← Import đúng tên model

class AdminController extends Controller
{
    public function admin()
    {
      //  $sanphams = Sanpham::all();  // ← Sử dụng PascalCase
      $sanphams = Sanpham::with('mausac')->get();
        return view('admin', compact('sanphams'));
    }

    public function store(Request $request)
    {
        // Validation để tránh lỗi input
        $request->validate([
            'tensanpham' => 'required|string|max:255',
            'gia' => 'required|numeric|min:0',
            'hinhanh' => 'required|string|max:500',
            'danhmuc' => 'required|string|max:100',
            'phanloai' => 'required|string|max:100',  // ← Validation cho phanloai
        ]);

        // Dòng $fillable đã có
        Sanpham::create($request->only(['tensanpham', 'gia', 'hinhanh', 'danhmuc', 'phanloai']));

        return redirect('admin')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function update(Request $request, $id)
    {
        // Tương tự, thêm validation
        $request->validate([
            'tensanpham' => 'required|string|max:255',
            'gia' => 'required|numeric|min:0',
            'hinhanh' => 'required|string|max:500',
            'danhmuc' => 'required|string|max:100',
            'phanloai' => 'required|string|max:100',
        ]);

        $sanpham = Sanpham::findOrFail($id);
        $sanpham->update($request->only(['tensanpham', 'gia', 'hinhanh', 'danhmuc', 'phanloai']));

        return redirect('admin')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy($id)
    {
        Sanpham::findOrFail($id)->delete();
        return redirect('admin')->with('success', 'Xóa sản phẩm thành công!');
    }

     //Doanh thu sản phẩm trong admin
       
   

public function doanhthu()
{
    // Tổng doanh thu
    $tongdoanhthu = DB::table('order_items')->sum('subtotal');

    // Tổng sản phẩm đã bán
    $tong_san_pham_da_ban = DB::table('order_items')->sum('quantity');

    // Tổng đơn hàng
    $tong_don_hang = DB::table('orders')->count();

    // Doanh thu trung bình
    $doanhthu_trungbinh = $tong_don_hang > 0 ? $tongdoanhthu / $tong_don_hang : 0;


    // ✅ LẤY CHI TIẾT SẢN PHẨM (đã sửa lỗi)
    $chitiet_sanpham = DB::table('order_items')
        ->join('sanpham', 'order_items.product_id', '=', 'sanpham.id')
        ->select(
            'sanpham.tensanpham as tensanpham',
            'order_items.quantity',
            'order_items.price',
            'order_items.subtotal'
        )
        ->orderBy('order_items.id', 'desc')
          ->paginate(10); 
        
 
    return view('doanhthu', [
        'tongdoanhthu' => $tongdoanhthu,
        'tong_san_pham_da_ban' => $tong_san_pham_da_ban,
        'tong_don_hang' => $tong_don_hang,
        'doanhthu_trungbinh' => $doanhthu_trungbinh,
        'chitiet_sanpham' => $chitiet_sanpham
    ]);
}


// duyệt sản phẩm trong admin nữa có gì vô đây sửa
public function pendingOrders()
{
    $orders = \App\Models\Order::where('status', 0)->get();
    return view('admin.orders.pending', compact('orders'));
}


public function approvedOrders()
{
    $orders = \App\Models\Order::where('status', 1)->get();
    return view('duyethang', compact('orders'));
}





 // ✅ Đơn hàng chờ duyệt
    public function listPending()
{
    $orders = Order::where('status', 0)->get();

    foreach ($orders as $order) {
        // Tính tổng giá từng đơn hàng từ order_items
        $order->total_price = DB::table('order_items')
            ->where('order_id', $order->id)
            ->sum('subtotal');
    }

    return view('/duyethang', compact('orders'));
}


    // ✅ Duyệt đơn hàng
    public function approveOrder($id)
    {
        $order = Order::find($id);

        if ($order) {
            $order->status = 1;
            $order->save();
        }

        return redirect()->back()->with('success', 'Đơn hàng đã được duyệt thành công!');
    }

    // ✅ Lịch sử đơn hàng đã duyệt
    public function approvedList()
    {
        $orders = Order::where('status', 1)->orderBy('updated_at','desc')->get();
        return view('admin.lichsu', compact('orders'));
    }



    //----------------------
      // Lấy danh sách đơn hàng chờ duyệt
    public function index()
    {
        $orders = Order::where('status', 'pending')->orderBy('created_at', 'desc')->get();

        return view('admin.duyethang', compact('orders'));
    }

    // Duyệt đơn hàng
    public function approve($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return back()->with('error', 'Không tìm thấy đơn hàng!');
        }

        $order->status = 'approved';  // → Đã duyệt
        $order->save();

        return back()->with('success', 'Đơn hàng đã được duyệt!');
    }
}






  


     
    