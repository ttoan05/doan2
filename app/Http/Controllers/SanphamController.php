<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sanpham;

class SanPhamController extends Controller
{
    // --- Trang chủ: hiển thị tất cả sản phẩm ---
    public function showAll()
    {
        $sanpham = Sanpham::all();
        return view('welcome', compact('sanpham'));
    }

    // --- Trang admin: hiển thị danh sách và form thêm ---
    public function admin()
    {
        $sanpham = Sanpham::all();
        return view('admin.sanpham', compact('sanpham'));
    }

    // --- Thêm sản phẩm ---
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tensanpham' => 'required|string|max:255',
            'gia' => 'required|numeric',
            'hinhanh' => 'required|string',
            'danhmuc' => 'required|string',
            'phanloai' => 'required|string',
        ]);

        Sanpham::create($validated);

        return redirect()->back()->with('success', 'Thêm sản phẩm thành công!');
    }

    // --- Cập nhật sản phẩm ---
    public function update(Request $request, $id)
    {
        $sanpham = Sanpham::findOrFail($id);
        $sanpham->update($request->all());

        return redirect()->back()->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // --- Xóa sản phẩm ---
    public function destroy($id)
    {
        $sanpham = Sanpham::findOrFail($id);
        $sanpham->delete();

        return redirect()->back()->with('success', 'Xóa sản phẩm thành công!');
    }
    
    public function show($id)
    {
        $sanpham = Sanpham::findOrFail($id); // Lấy sản phẩm theo ID, lỗi 404 nếu không tồn tại
        return view('chitietsp', compact('sanpham'));
    }
}