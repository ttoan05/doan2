<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GiohangController extends Controller
{
    public function thanhtoan(Request $request)
    {
        // Kiểm tra dữ liệu nhận được
        $data = $request->all();

        // Tạm thời chỉ phản hồi lại JSON để test
        return response()->json([
            'success' => true,
            'message' => 'Đơn hàng đã được ghi nhận',
            'data' => $data
        ]);
    }
    public function index()
    {
        // Ví dụ: Trả về view giỏ hàng
        return view('giohang');
    }
}
    