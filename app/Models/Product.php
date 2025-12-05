<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // protected $fillable = [
    //     'name',        // Tên sản phẩm
    //     'image',       // Đường dẫn ảnh (ví dụ: 'uploads/sanpham1.jpg')
    //     'price',       // Giá sản phẩm
    //     'description', // Mô tả (tùy chọn)
    //     // Thêm nếu cần: 'category_id', 'stock', 'size_options', 'color_options', etc.
    // ];

    // // Optional: Relationship ngược (một Product có nhiều OrderItem)
    // public function orderItems()
    // {
    //     return $this->hasMany(OrderItem::class, 'product_id');
    // }

    // // Optional: Nếu có ảnh, thêm accessor để lấy full URL
    // public function getImageUrlAttribute()
    // {
    //     return $this->image ? asset('storage/' . $this->image) : asset('images/default.jpg');
    // }
}