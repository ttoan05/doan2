<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sanpham extends Model  // ← Đổi thành PascalCase nếu chưa
{
    use HasFactory;

    protected $table = 'sanpham';  // ← Xác nhận tên table đúng (nếu table là 'sanphams')

    protected $fillable = [
        'tensanpham',
        'gia',
        'hinhanh',
        'danhmuc',
        'phanloai',  // ← Đảm bảo có dòng này và các trường khác
    ];

    // Nếu bạn dùng $guarded thay vì $fillable, thì set $guarded = [] để cho phép tất cả (nhưng kém an toàn hơn)
}