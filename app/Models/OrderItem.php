<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';  // Khớp schema DB

    protected $fillable = [
        'order_id', 
        'product_id', 
        'name', 
        'price', 
        'quantity', 
        'subtotal', 
        'size', 
        'color',
        'image'  // ✅ Thêm nếu schema có cột 'image' varchar(255)
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
   
    public function product()  // ✅ Giữ tên 'product' để khớp code view ($item->product), nhưng dùng Sanpham model
    {
        return $this->belongsTo(Sanpham::class, 'product_id');  // ✅ Sửa: Sanpham::class thay vì Product::class
    }
    
}