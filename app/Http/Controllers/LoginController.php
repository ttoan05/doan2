<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // Giả sử bạn đã kiểm tra tài khoản đúng
        $user = [
            'name' => 'Toan',
            'email' => 'toan@example.com'
        ];

        // Lưu vào session
        session(['user' => $user]);

        // Chuyển hướng về trang chủ
        return redirect('/webbanquanao');
    }
}