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

    // 🔍 Lọc theo keyword (gộp where + orWhere trong nhóm)
    if ($keyword !== '') {
        $query->where(function ($q) use ($keyword) {
            $q->where('taikhoan', 'like', '%' . $keyword . '%')
              ->orWhere('email', 'like', '%' . $keyword . '%');
        });
    }

    // 🧩 Lọc theo quyền (nếu có)
    if (!is_null($role) && $role !== '' && $role !== 'all') {
    $query->where('role', (int)$role);
}


    $thanhviens = $query->get();

    // Nếu không có kết quả
    if ($thanhviens->isEmpty()) {
        if ($role !== '') {
            $roleText = ((int)$role === 1) ? 'admin' : 'user';
            $message = "Không tìm thấy tài khoản nào có quyền {$roleText}" . ($keyword ? " và chứa '{$keyword}'" : "") . ".";
        } else {
            $message = "Không tìm thấy tài khoản nào phù hợp.";
        }

        return view('thanhvien', compact('thanhviens', 'message'));
    }

    return view('thanhvien', compact('thanhviens'))->with('message', null);
}


public function destroy($id) { 
    $member = taikhoan::findOrFail($id); 
    $member->delete(); 
    return redirect()->back()->with('success', 'Xóa thành viên thành công!');
 } }