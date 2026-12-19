<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\taikhoan;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    // === HIỂN THỊ FORM ĐĂNG NHẬP ===
    public function showLogin()
    {
        return view('dangnhap');
    }

    // ----- XỬ LÝ ĐĂNG NHẬP ----
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        //--- Tìm người dùng theo email hoặc tên tài khoản---
        $user = taikhoan::where('email', $request->email)
            ->orWhere('taikhoan', $request->email)
            ->first();

        if ($user && Hash::check($request->password, $user->matkhau)) {// Nên dùng Hash::check sau này
            session(['user' => $user]);
            return redirect('/welcome')->with('success', 'Đăng nhập thành công!');
        }

        return back()->with('error', 'Sai tài khoản hoặc mật khẩu!');
    }

    // --- HIỂN THỊ FORM ĐĂNG KÝ ---
    public function showRegister()
    {
        return view('dangky');
    }

    // --- XỬ LÝ ĐĂNG KÝ ---
    public function register(Request $request)
    {
        $request->validate([
            'taikhoan' => 'required|unique:taikhoan,taikhoan',
            'email' => 'required|email|unique:taikhoan,email',
            'matkhau' => 'required|min:6|confirmed',
        ]);

        taikhoan::create([
            'taikhoan' => $request->taikhoan,
            'email' => $request->email,
            'matkhau' => Hash::make($request->matkhau), // sau này thay bằng Hash::make($request->matkhau)
        ]);

        return redirect('/dangnhap')->with('success', 'Đăng ký thành công! Mời bạn đăng nhập.');
    }

    // --- ĐĂNG XUẤT ----
    public function logout()
    {
        session()->forget('user');
        return redirect('/dangnhap')->with('success', 'Đăng xuất thành công!');
    }


    
}