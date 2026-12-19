<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class sanphammausac extends Model
{
    protected $table = 'sanpham_mausac';

    protected $fillable = [
        'sanpham_id',
        'ten_mau',
        'ma_mau',
        'hinhanh',
        'mau_chu',
        'so_luong'
    ];

     // ✅ THÊM: liên kết về sản phẩm
    public function sanpham()
    {
        return $this->belongsTo(Sanpham::class, 'sanpham_id');
    }

    
}