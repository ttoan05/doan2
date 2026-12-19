<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';  // Khớp schema DB

    protected $fillable=[
    'order_id',
    'product_id',
    'mausac_id',
    'price',
    'quantity',
    'subtotal',
    'name',
    'size',
    'color',
    'image'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
   
    public function product()  // ✅ Giữ tên 'product' để khớp code view ($item->product), nhưng dùng Sanpham model
    {
        return $this->belongsTo(Sanpham::class, 'product_id');  // ✅ Sửa: Sanpham::class thay vì Product::class
    }
    // ✅ THÊM: lấy màu (ảnh biến thể)
    public function mauSac()
    {
        return $this->belongsTo(sanphammausac::class, 'mausac_id');
    }

    // ✅ THÊM: helper lấy ảnh chuẩn (QUAN TRỌNG)
    public function getImageAttribute($value)
    {
        // ƯU TIÊN: ảnh màu
        if ($this->mauSac && $this->mauSac->hinhanh) {
            return $this->mauSac->hinhanh;
        }

        // fallback: ảnh sản phẩm
        if ($this->product && $this->product->hinhanh) {
            return $this->product->hinhanh;
        }

        // fallback cuối: ảnh trong order_items
        return $value;
    }
    
}