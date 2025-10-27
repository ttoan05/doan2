<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\taikhoan;

class MemberController extends Controller
{




    // Danh sách + tìm kiếm
    public function index(Request $request)
    {
        $query = taikhoan::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where('taikhoan', 'like', "%$keyword%")
                  ->orWhere('email', 'like', "%$keyword%");
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $thanhviens = $query->get();

        return view('thanhvien', compact('thanhviens'));
    }

    // Xóa thành viên
    public function destroy($id)
    {
        $member = taikhoan::findOrFail($id);
        $member->delete();
        return redirect()->back()->with('success', 'Xóa thành viên thành công!');
    }
}