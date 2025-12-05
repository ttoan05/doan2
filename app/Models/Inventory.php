<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventories'; // tên bảng

    protected $fillable = [
        'product_id',
        'quantity',
    ];

    // Mỗi kho thuộc về 1 sản phẩm
    public function product()
    {
        return $this->belongsTo(sanpham::class, 'product_id');
    }

    // Một kho có nhiều lịch sử nhập / xuất
    public function histories()
    {
        return $this->hasMany(InventoryHistory::class, 'inventory_id');
    }
}