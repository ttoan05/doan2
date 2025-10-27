<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        // ✅ Kiểm tra trong Session có user và có role = 1 không
        $user = Session::get('user');

        if ($user && $user->role == 1) {
            return $next($request);
        }

        return redirect('/dangnhap')->with('error', 'Bạn không có quyền truy cập trang này!');
    }
}