<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'buyer', 'phone', 'address', 'payment', 'note', 'total', 'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        // Bỏ cast status (varchar)
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

}