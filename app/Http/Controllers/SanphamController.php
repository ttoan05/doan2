<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sanpham;
use App\Models\sanphammausac;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SanphamController extends Controller
{
    // ================== TRANG CHỦ ==================
    public function showAll()
    {
        $sanpham = Sanpham::all();

        foreach ($sanpham as $sp) {
            $sp->gia_mac_dinh = $sp->gia * 0.7;
        }

        return view('welcome', compact('sanpham'));
    }

    // ================== ADMIN ==================
    public function admin()
    {
        $sanpham = Sanpham::all();
        return view('admin.sanpham', compact('sanpham'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tensanpham' => 'required|string|max:255',
            'gia'        => 'required|numeric',
            'hinhanh'    => 'required|string',
            'danhmuc'    => 'required|string',
            'phanloai'   => 'required|string',
        ]);

        Sanpham::create($validated);
        return redirect()->back()->with('success', 'Thêm sản phẩm thành công!');
    }

    public function update(Request $request, $id)
    {
        $sanpham = Sanpham::findOrFail($id);
        $sanpham->update($request->all());
        return redirect()->back()->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy($id)
    {
        Sanpham::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Xóa sản phẩm thành công!');
    }

    // ================== CHI TIẾT SẢN PHẨM ==================
//       public function chitiet($id)
// {
//     $now = Carbon::now();
//     $fromSale = request()->get('from') === 'sale';

//     $sanpham = DB::table('sanpham')->where('id', $id)->first();
//     if (!$sanpham) {
//         abort(404);
//     }

//     $mausac = DB::table('sanpham_mausac')
//     ->where('sanpham_id', $id)
//     ->select(
//         'id',
//         'sanpham_id',
//         'ten_mau',
//         'ma_mau',
//         'mau_chu',
//         'hinhanh',
//         'so_luong' // 🔥 THÊM DÒNG NÀY
//     )
//     ->orderBy('id', 'asc')
//     ->get();
//     if ($mausac->isEmpty()) {
//         $mausac = collect([
//             (object) [
//                 'id' => 0,
//                 'sanpham_id' => $id,
//                 'ten_mau' => 'Mặc định',
//                 'ma_mau' => '#cccccc',
//                 'mau_chu' => '#000000',
//                 'hinhanh' => $sanpham->hinhanh,
//                 'so_luong' => 999 // ✅ thêm dòng này
//             ]
//         ]);
//     }

//     $giaGoc = $sanpham->gia;
//     $giaMacDinh = $giaGoc * 0.7;

//     $gioiTinh = null;
//     if (stripos($sanpham->tensanpham, 'nam') !== false) {
//         $gioiTinh = 'nam';
//     } elseif (stripos($sanpham->tensanpham, 'nu') !== false) {
//         $gioiTinh = 'nu';
//     }

//     $dangFlashSale = false;
//     $phantramGiam = 0;


//     // ================== sale SẢN PHẨM ==================
//     if ($fromSale) {
//         $sale = DB::table('sale_sanpham')
//             ->join('sales', 'sale_sanpham.sale_id', '=', 'sales.id')
//             ->where('sale_sanpham.sanpham_id', $id)
//             ->where('sales.trang_thai', 1)
//             ->where('sales.bat_dau', '<=', $now)
//             ->where('sales.ket_thuc', '>=', $now)
//             ->select('sales.phantram_giam')
//             ->first();

//         if ($sale) {
//             $dangFlashSale = true;
//             $phantramGiam = $sale->phantram_giam;
//         }
//     }

//     $giaHienThi = $dangFlashSale
//         ? $giaGoc - ($giaGoc * $phantramGiam / 100)
//         : $giaMacDinh;

//     $query = DB::table('sanpham')
//         ->where('id', '!=', $id)
//         ->where('danhmuc', $sanpham->danhmuc)
//         ->where('phanloai', $sanpham->phanloai);





//     if ($gioiTinh === 'nam') {
//         $query->where('tensanpham', 'like', '%nam%');
//     } elseif ($gioiTinh === 'nu') {
//         $query->where('tensanpham', 'like', '%nu%');
//     }

//     $sanPhamLienQuan = $query->limit(6)->get();

//     foreach ($sanPhamLienQuan as $item) {
//         $item->gia_mac_dinh = $item->gia * 0.7;
//     }

//     return view('chitietsp', compact(
//         'sanpham',
//         'mausac',
//         'giaGoc',
//         'giaHienThi',
//         'giaMacDinh',
//         'dangFlashSale',
//         'phantramGiam',
//         'sanPhamLienQuan'
//     ));
// }

    // ================== HÀM DÙNG CHUNG GỢI Ý ==================
    private function layGoiY($id, $sanpham)
    {
        $query = DB::table('sanpham')
            ->where('id', '!=', $id)
            ->where('danhmuc', $sanpham->danhmuc)
            ->where('phanloai', $sanpham->phanloai);

        if (stripos($sanpham->tensanpham, 'nam') !== false) {
            $query->where('tensanpham', 'like', '%nam%');
        } elseif (stripos($sanpham->tensanpham, 'nu') !== false) {
            $query->where('tensanpham', 'like', '%nu%');
        }

        $sanPhamLienQuan = $query->limit(6)->get();

        foreach ($sanPhamLienQuan as $item) {
            $item->gia_mac_dinh = $item->gia * 0.7;
        }

        return $sanPhamLienQuan;
    }


    // ================== CHI TIẾT SẢN PHẨM ==================
    public function chitiet($id)
    {
        $now = Carbon::now();
        $fromSale = request()->get('from') === 'sale';

        $sanpham = DB::table('sanpham')->where('id', $id)->first();
        if (!$sanpham) {
            abort(404);
        }

        $mausac = DB::table('sanpham_mausac')
            ->where('sanpham_id', $id)
            ->select(
                'id',
                'sanpham_id',
                'ten_mau',
                'ma_mau',
                'mau_chu',
                'hinhanh',
                'so_luong'
            )
            ->orderBy('id', 'asc')
            ->get();

        if ($mausac->isEmpty()) {
            $mausac = collect([
                (object)[
                    'id' => 0,
                    'sanpham_id' => $id,
                    'ten_mau' => 'Mặc định',
                    'ma_mau' => '#cccccc',
                    'mau_chu' => '#000000',
                    'hinhanh' => $sanpham->hinhanh,
                    'so_luong' => 999
                ]
            ]);
        }

        $giaGoc = $sanpham->gia;
        $giaMacDinh = $giaGoc * 0.7;

        $gioiTinh = null;
        if (stripos($sanpham->tensanpham, 'nam') !== false) {
            $gioiTinh = 'nam';
        } elseif (stripos($sanpham->tensanpham, 'nu') !== false) {
            $gioiTinh = 'nu';
        }

        $dangFlashSale = false;
        $phantramGiam = 0;

        if ($fromSale) {
            $sale = DB::table('sale_sanpham')
                ->join('sales', 'sale_sanpham.sale_id', '=', 'sales.id')
                ->where('sale_sanpham.sanpham_id', $id)
                ->where('sales.trang_thai', 1)
                ->where('sales.bat_dau', '<=', $now)
                ->where('sales.ket_thuc', '>=', $now)
                ->select('sales.phantram_giam')
                ->first();

            if ($sale) {
                $dangFlashSale = true;
                $phantramGiam = $sale->phantram_giam;
            }
        }

        $giaHienThi = $dangFlashSale
            ? $giaGoc - ($giaGoc * $phantramGiam / 100)
            : $giaMacDinh;

        // 🔥 DÙNG CHUNG LOGIC GỢI Ý
        $sanPhamLienQuan = $this->layGoiY($id, $sanpham);

        return view('chitietsp', compact(
            'sanpham',
            'mausac',
            'giaGoc',
            'giaHienThi',
            'giaMacDinh',
            'dangFlashSale',
            'phantramGiam',
            'sanPhamLienQuan'
        ));
    }


    // ================== API GỢI Ý ==================
        public function goiY($id)
    {
        $sanpham = DB::table('sanpham')->where('id', $id)->first();

        if (!$sanpham) {
            return response()->json(['message' => 'Không tìm thấy'], 404);
        }

        $sanPhamLienQuan = $this->layGoiY($id, $sanpham);

        $result = $sanPhamLienQuan->map(function ($item) {
            return [
                'id' => $item->id,
                'ten' => $item->tensanpham,
                'gia' => $item->gia_mac_dinh,
                'hinhanh' => $item->hinhanh,
            ];
        });

        return response()->json($result);
    }

     // ================= DANH SÁCH MÀU =================
    public function mausac($id)
    {
        $sanpham = Sanpham::findOrFail($id);

        $mausac = sanphammausac::where('sanpham_id', $id)->get();

        return view('mausac', compact('sanpham', 'mausac'));
    }

    // ================= THÊM MÀU =================
            public function storeMau(Request $request, $id)
        {
            $request->validate([
                'ten_mau' => 'required',
                'ma_mau' => 'required',
                'hinhanh' => 'required',
                'so_luong' => 'required|integer|min:0'
            ]);

            sanphammausac::create([
                'sanpham_id' => $id, // 🔥 giữ nguyên logic
                'ten_mau' => $request->ten_mau,
                'ma_mau' => $request->ma_mau,
                'hinhanh' => $request->hinhanh,
                'so_luong' => $request->so_luong,
            ]);

            return back()->with('success', 'Thêm màu thành công');
        }


    // ================= Sửa MÀU =================
     public function updateMau(Request $request, $id)
    {
        $mau = sanphammausac::findOrFail($id);

        $mau->update([
            'ten_mau' => $request->ten_mau,
            'ma_mau' => $request->ma_mau,
            'mau_chu' => $request->mau_chu,
            'hinhanh' => $request->hinhanh,
            'so_luong' => $request->so_luong,
        ]);

        return back()->with('success', 'Cập nhật màu thành công');
    }   

    // ================= XÓA MÀU =================
    public function deleteMau($id)
    {
        sanphammausac::findOrFail($id)->delete();

        return back()->with('success', 'Xóa màu thành công');
    }
}