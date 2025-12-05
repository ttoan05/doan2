<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sanpham extends Model
{
    use HasFactory;

    // Tên bảng trong DB là 'sanpham' (singular, khớp với schema bạn chụp)
    protected $table = 'sanpham';

    // Các trường có thể fill (mass assignment) - khớp với cột DB: id, tensanpham, gia, hinhanh, danhmuc, phanloai, created_at, updated_at
    protected $fillable = [
        'tensanpham',
        'gia',
        'hinhanh',
        'danhmuc',
        'phanloai',
    ];

    // Nếu cần relation với OrderItem (product_id → sanpham.id)
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'id');
    }

    // Nếu cần relation với Order (qua items)
    public function orders()
    {
        return $this->hasManyThrough(Order::class, OrderItem::class, 'product_id', 'id', 'id', 'order_id');
    }
}