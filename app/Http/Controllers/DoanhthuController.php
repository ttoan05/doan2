<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KhoHang;
use App\Models\LichSuKhoHang;
use Illuminate\Support\Facades\DB;

class KhoController extends Controller
{
    public function index()
    {
        // Phân trang 10 bản ghi mỗi trang
        $lichsu = LichSuKhoHang::orderBy('id', 'DESC')->paginate(10);
        $danhsach = KhoHang::all();
        return view('khohang', compact('lichsu', 'danhsach'));
    }

    public function nhapHang(Request $request)
    {
        $request->validate([
            'tensanpham' => 'required|string|max:255',
            'soluong' => 'required|integer|min:1',
            'gia' => 'required|numeric|min:0',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                // Tìm hoặc tạo sản phẩm mới
                $sanpham = KhoHang::firstOrCreate(
                    ['tensanpham' => $request->tensanpham],
                    ['soluong' => 0]
                );

                // Cộng thêm số lượng
                $sanpham->soluong += $request->soluong;
                $sanpham->save();

                // Lưu lịch sử
                $lichsu = LichSuKhoHang::create([
                    'tensanpham' => $request->tensanpham,
                    'soluong' => $request->soluong,
                    'loai' => 'nhap',
                    'giatri' => $request->gia * $request->soluong,
                ]);

                $message = 'Nhập hàng thành công!';
                
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => $message,
                        'lichsu' => $lichsu->fresh()->toArray()
                    ]);
                }

                return redirect()->back()->with('success', $message);
            });
        } catch (\Exception $e) {
            $message = 'Lỗi khi nhập hàng: ' . $e->getMessage();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 500);
            }
            
            return back()->with('error', $message);
        }
    }

    public function xuatHang(Request $request)
    {
        $request->validate([
            'tensanpham' => 'required|string|max:255',
            'soluong' => 'required|integer|min:1',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $sanpham = KhoHang::where('tensanpham', $request->tensanpham)->first();
                
                if (!$sanpham) {
                    $message = 'Sản phẩm không tồn tại trong kho!';
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json(['success' => false, 'message' => $message], 404);
                    }
                    return back()->with('error', $message);
                }

                if ($sanpham->soluong < $request->soluong) {
                    $message = 'Số lượng trong kho không đủ! Hiện có: ' . $sanpham->soluong;
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json(['success' => false, 'message' => $message], 400);
                    }
                    return back()->with('error', $message);
                }

                // Trừ số lượng
                $sanpham->soluong -= $request->soluong;
                $sanpham->save();

                // Lưu lịch sử
                $lichsu = LichSuKhoHang::create([
                    'tensanpham' => $request->tensanpham,
                    'soluong' => $request->soluong,
                    'loai' => 'xuat',
                    'giatri' => 0,
                ]);

                $message = 'Xuất hàng thành công!';
                
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => $message,
                        'lichsu' => $lichsu->fresh()->toArray()
                    ]);
                }

                return redirect()->back()->with('success', $message);
            });
        } catch (\Exception $e) {
            $message = 'Lỗi khi xuất hàng: ' . $e->getMessage();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 500);
            }
            
            return back()->with('error', $message);
        }
    }

    
}