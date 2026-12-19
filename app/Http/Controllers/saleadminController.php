<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleAdminController extends Controller
{
    /**
     * ===============================
     * DANH SÁCH SALE + FORM TẠO / SỬA
     * ===============================
     */
    public function index(Request $request)
    {
        // Danh sách sản phẩm
        $sanpham = DB::table('sanpham')->get();

        // Danh sách sale
        $sales = DB::table('sales')
            ->orderBy('id', 'desc')
            ->get();

        // Mặc định: không sửa
        $saleDangSua = null;
        $sanphamDaChon = [];

        // Nếu có ?edit=id -> chuyển sang chế độ sửa
        if ($request->has('edit')) {
            $saleDangSua = DB::table('sales')
                ->where('id', $request->edit)
                ->first();

            if ($saleDangSua) {
                $sanphamDaChon = DB::table('sale_sanpham')
                    ->where('sale_id', $request->edit)
                    ->pluck('sanpham_id')
                    ->toArray();
            }
        }

        return view('saleadmin', compact(
            'sanpham',
            'sales',
            'saleDangSua',
            'sanphamDaChon'
        ));
    }

    /**
     * ===============================
     * TẠO SALE
     * ===============================
     */
    public function store(Request $request)
    {
        // Validate cơ bản
        $request->validate([
            'ten_sale' => 'required|string|max:255',
            'phantram' => 'required|integer|min:1|max:90',
            'bat_dau'  => 'required|date',
            'ket_thuc' => 'required|date|after:bat_dau',
        ]);

        // Insert sale
        $saleId = DB::table('sales')->insertGetId([
            'ten_sale'        => $request->ten_sale,
            'phantram_giam'   => $request->phantram,
            'bat_dau'         => $request->bat_dau,
            'ket_thuc'        => $request->ket_thuc,
            'trang_thai'      => 1,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        // Gắn sản phẩm
        if ($request->has('sanpham_ids')) {
            foreach ($request->sanpham_ids as $spId) {
                DB::table('sale_sanpham')->insert([
                    'sale_id'     => $saleId,
                    'sanpham_id'  => $spId,
                ]);
            }
        }

        return redirect()->back()->with('success', '✅ Tạo sale thành công');
    }

    /**
     * ===============================
     * CẬP NHẬT SALE
     * ===============================
     */
    public function update(Request $request, $id)
    {
        // Validate
        $request->validate([
            'ten_sale' => 'required|string|max:255',
            'phantram' => 'required|integer|min:1|max:90',
            'bat_dau'  => 'required|date',
            'ket_thuc' => 'required|date|after:bat_dau',
        ]);

        // Update sale
        DB::table('sales')
            ->where('id', $id)
            ->update([
                'ten_sale'        => $request->ten_sale,
                'phantram_giam'   => $request->phantram,
                'bat_dau'         => $request->bat_dau,
                'ket_thuc'        => $request->ket_thuc,
                'updated_at'      => now(),
            ]);

        // Reset sản phẩm
        DB::table('sale_sanpham')->where('sale_id', $id)->delete();

        if ($request->has('sanpham_ids')) {
            foreach ($request->sanpham_ids as $spId) {
                DB::table('sale_sanpham')->insert([
                    'sale_id'     => $id,
                    'sanpham_id'  => $spId,
                ]);
            }
        }

        return redirect('admin/saleadmin')
            ->with('success', '✏️ Cập nhật sale thành công');
    }

    /**
     * ===============================
     * XÓA SALE
     * ===============================
     */
    public function delete($id)
    {
        DB::table('sale_sanpham')->where('sale_id', $id)->delete();
        DB::table('sales')->where('id', $id)->delete();

        return redirect()->back()->with('success', '🗑️ Xóa sale thành công');
    }
}