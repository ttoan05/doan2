<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Kiểm tra đã đăng nhập chưa
        if (!auth()->check()) {
            return redirect('/dangnhap')->with('error', 'Vui lòng đăng nhập');
        }

        // Kiểm tra role = 1 (admin)
        if (auth()->user()->role != 1) {
            return redirect('/')->with('error', 'Bạn không có quyền truy cập.');
        }

        return $next($request);
    }
} 