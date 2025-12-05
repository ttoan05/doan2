<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryHistory extends Model
{
    protected $table = 'inventory_histories'; // tên bảng

    protected $fillable = [
        'inventory_id',
        'product_id',
        'type',
        'quantity',
        'note',
    ];

    // Thuộc về kho
    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }

    // Thuộc về sản phẩm
    public function product()
    {
        return $this->belongsTo(sanpham::class, 'product_id');
    }
}