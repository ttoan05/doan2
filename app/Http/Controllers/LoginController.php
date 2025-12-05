<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\taikhoan;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;


class LoginController extends Controller
{
    // === HIỂN THỊ FORM ĐĂNG NHẬP NGƯỜI DÙNG ===
    public function showLogin(Request $request)
    {
        $redirect = $request->get('redirect', '/'); // Lấy URL redirect nếu có
        return view('dangnhap', compact('redirect')); // Truyền redirect vào view
    }

    // === HIỂN THỊ FORM ĐĂNG KÝ ===
    public function showRegister()
    {
        return view('dangky'); // resources/views/dangky.blade.php
    }

    // === XỬ LÝ ĐĂNG KÝ ===
    public function dangKy(Request $request)
    {
        $request->validate([
            'taikhoan' => 'required|min:3|unique:taikhoan,taikhoan',
            'email'    => 'required|email|unique:taikhoan,email',
            'matkhau'  => 'required|min:6',
        ]);

        // Lưu vào database (chưa mã hóa mật khẩu)
        taikhoan::create([
            'taikhoan' => $request->taikhoan,
            'email'    => $request->email,
            'matkhau'  => Hash::make($request->matkhau),
            'role'     => 0, // Mặc định là user thường
        ]);

        return redirect('/dangnhap')->with('success', 'Đăng ký thành công! Hãy đăng nhập.');
    }

    // === XỬ LÝ ĐĂNG NHẬP NGƯỜI DÙNG (và admin) ===
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required',
            'password' => 'required'
        ]);

        // Tìm người dùng theo email hoặc tên tài khoản
        $user = taikhoan::where('email', $request->email)
                        ->orWhere('taikhoan', $request->email)
                        ->first();

        // Kiểm tra mật khẩu (vì bạn không mã hóa)
        if ($user && Hash::check($request->password, $user->matkhau)) {

            Session::put('user', $user);

            // Lấy URL redirect (nếu có, ví dụ từ query param)
            $redirect = $request->get('redirect', '/');  //truy cập vô vỏ hàng nếu mà chưa đăng nhập thì trả về đăng nhập

            // ✅ Nếu là admin thì chuyển đến trang admin
            if ($user->role == 1) {
                return redirect('/admin')->with('success', 'Chào mừng Admin!');
            }

            // ✅ Nếu là user bình thường, redirect về URL yêu cầu hoặc trang chủ
            return redirect($redirect)->with('success', 'Đăng nhập thành công!');
        }

        return back()->with('error', 'Sai tài khoản hoặc mật khẩu!');
    }

    // === ĐĂNG XUẤT NGƯỜI DÙNG ===
    public function dangXuat()
    {
        Session::forget('user');
        return redirect('/dangnhap')->with('success', 'Bạn đã đăng xuất.');
    }

    // === ĐĂNG NHẬP ADMIN RIÊNG (nếu cần form riêng biệt) ===
    public function showAdminLogin()
    {
        return view('admin'); // resources/views/admin/login.blade.php
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required',
            'password' => 'required',
        ]);

       $admin = taikhoan::where('email', $request->email)
                 ->where('role', 1)
                 ->first();

        if ($admin && Hash::check($request->password, $admin->matkhau)) {
            Session::put('admin', $admin);
            return redirect('/admin')->with('success', 'Đăng nhập admin thành công!');
}

    }

    public function adminLogout()
    {
        Session::forget('admin');
        return redirect('/dangnhap')->with('success', 'Đăng xuất admin thành công!');
    }
}