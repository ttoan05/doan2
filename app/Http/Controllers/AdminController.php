<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sanpham;  // ← Import đúng tên model

class AdminController extends Controller
{
    public function admin()
    {
        $sanphams = Sanpham::all();  // ← Sử dụng PascalCase
        return view('admin', compact('sanphams'));
    }

    public function store(Request $request)
    {
        // Validation để tránh lỗi input
        $request->validate([
            'tensanpham' => 'required|string|max:255',
            'gia' => 'required|numeric|min:0',
            'hinhanh' => 'required|string|max:500',
            'danhmuc' => 'required|string|max:100',
            'phanloai' => 'required|string|max:100',  // ← Validation cho phanloai
        ]);

        // Dòng của bạn – giờ sẽ OK vì $fillable đã có
        Sanpham::create($request->only(['tensanpham', 'gia', 'hinhanh', 'danhmuc', 'phanloai']));

        return redirect('admin')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function update(Request $request, $id)
    {
        // Tương tự, thêm validation
        $request->validate([
            'tensanpham' => 'required|string|max:255',
            'gia' => 'required|numeric|min:0',
            'hinhanh' => 'required|string|max:500',
            'danhmuc' => 'required|string|max:100',
            'phanloai' => 'required|string|max:100',
        ]);

        $sanpham = Sanpham::findOrFail($id);
        $sanpham->update($request->only(['tensanpham', 'gia', 'hinhanh', 'danhmuc', 'phanloai']));

        return redirect('admin')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy($id)
    {
        Sanpham::findOrFail($id)->delete();
        return redirect('admin')->with('success', 'Xóa sản phẩm thành công!');
    }
}