<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    // public function store(Request $request)
    // {
    //     try {
    //         $user = auth()->user(); // Lấy thông tin người dùng đang đăng nhập
    //         Order::create([
    //             'buyer' => $request->buyer ?? 'Khách vãng lai',
    //             'total' => collect($request->items)->sum(function ($item) {
    //                 return $item['price'] * $item['quantity'];
    //             }),
    //             'items' => json_encode($request->items),
    //             'phone' => $request->phone,
    //             'address' => $request->address,
    //             'payment_method' => $request->payment_method,
    //             'note' => $request->note,
    //             'status' => 'pending',
    //         ]);

    //         return response()->json(['success' => true]);
    //     } catch (\Exception $e) {
    //         Log::error('Lỗi lưu đơn hàng: ' . $e->getMessage());
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Lỗi khi lưu đơn hàng.'
    //         ]);
    //     }
    // }

     public function checkout(Request $request)
    {

        $paymentMethod = $request->payment_method;
        $amount = $request->amount;

        // COD
        if ($paymentMethod == 'cod') {

            Order::create([
                'buyer' => $request->buyer,
                'total' => $amount,
                'phone' => $request->phone,
                'address' => $request->address,
                'payment_method' => 'cod',
                'status' => 'pending'
            ]);

            return redirect('/')->with('success','Đặt hàng thành công');
        }

        // VNPAY
        if ($paymentMethod == 'vnpay') {

            $vnp_TmnCode = config('vnpay.tmn_code');
            $vnp_HashSecret = config('vnpay.hash_secret');
            $vnp_Url = config('vnpay.url');
            $vnp_Returnurl = config('vnpay.return_url');

            $vnp_TxnRef = time();
            $vnp_OrderInfo = "Thanh toan don hang";
            $vnp_OrderType = "billpayment";
            $vnp_Amount = $amount * 100;
            $vnp_Locale = "vn";
            $vnp_IpAddr = $request->ip();

            $inputData = array(
                "vnp_Version" => "2.1.0",
                "vnp_TmnCode" => $vnp_TmnCode,
                "vnp_Amount" => $vnp_Amount,
                "vnp_Command" => "pay",
                "vnp_CreateDate" => date('YmdHis'),
                "vnp_CurrCode" => "VND",
                "vnp_IpAddr" => $vnp_IpAddr,
                "vnp_Locale" => $vnp_Locale,
                "vnp_OrderInfo" => $vnp_OrderInfo,
                "vnp_OrderType" => $vnp_OrderType,
                "vnp_ReturnUrl" => $vnp_Returnurl,
                "vnp_TxnRef" => $vnp_TxnRef,
            );

            ksort($inputData);

            $query = "";
            $hashdata = "";

            foreach ($inputData as $key => $value) {
                $hashdata .= urlencode($key) . "=" . urlencode($value) . '&';
                $query .= urlencode($key) . "=" . urlencode($value) . '&';
            }

            $hashdata = rtrim($hashdata, '&');

            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);

            $paymentUrl = $vnp_Url . "?" . $query . 'vnp_SecureHash=' . $vnpSecureHash;

            return redirect($paymentUrl);
        }
    }

}


 //  ================vnpayReturn==================== 
 