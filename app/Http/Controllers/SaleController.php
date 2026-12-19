<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SaleController extends Controller
{
    public function sale()
    {
        $now = Carbon::now();

        $sanphamSale = DB::table('sale_sanpham')
            ->join('sales', 'sale_sanpham.sale_id', '=', 'sales.id')
            ->join('sanpham', 'sale_sanpham.sanpham_id', '=', 'sanpham.id')
            ->where('sales.trang_thai', 1)
            ->where('sales.bat_dau', '<=', $now)
            ->where('sales.ket_thuc', '>=', $now)
            ->select(
                'sanpham.*',
                'sales.phantram_giam as phantram_giam',
                'sales.ket_thuc'
            )
            ->get();

        $saleEnd = $sanphamSale->min('ket_thuc');
        $saleEndTime = $saleEnd
            ? Carbon::parse($saleEnd)->timestamp * 1000
            : null;

        return view('sale', compact('sanphamSale', 'saleEndTime'));
    }
}