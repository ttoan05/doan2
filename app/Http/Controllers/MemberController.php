<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\taikhoan;

class MemberController extends Controller
{
    //  Danh sách + Tìm kiếm thành viên
public function index(Request $request)
{
    $keyword = trim($request->input('keyword', ''));
    $role = $request->input('role', '');

    $query = taikhoan::query();

    // ẨN ADMIN KHÔNG CHO HIỂN THỊ
    $query->where('role', '!=', 1);

    // 🔍 Lọc theo keyword
    if ($keyword !== '') {
        $query->where(function ($q) use ($keyword) {
            $q->where('taikhoan', 'like', '%' . $keyword . '%')
              ->orWhere('email', 'like', '%' . $keyword . '%');
        });
    }

    // Lọc theo quyền User
    if (!is_null($role) && $role !== '' && $role !== 'all') {
        $query->where('role', (int)$role);
    }

    $thanhviens = $query->get();

    if ($thanhviens->isEmpty()) {
        $message = "Không tìm thấy tài khoản phù hợp.";
        return view('thanhvien', compact('thanhviens', 'message'));
    }

    return view('thanhvien', compact('thanhviens'))->with('message', null);
}



public function destroy($id)
{
    $user = taikhoan::find($id);

    if (!$user) {
        return back()->with('error', 'Tài khoản không tồn tại');
    }

    // CHẶN XÓA ADMIN
    if ($user->role == 1) {
        return back()->with('error', 'Không thể xóa tài khoản Admin!');
    }

    $user->delete();

    return back()->with('success', 'Xóa tài khoản thành công!');
}
}

    