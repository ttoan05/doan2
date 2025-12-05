<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LichSuKhoHang extends Model
{
    use HasFactory;

    protected $table = 'lichsu_khohang';

    protected $fillable = [
        'tensanpham',
        'soluong',
        'loai',
        'giatri',
    ];

    protected $casts = [
        'soluong' => 'integer',
        'giatri' => 'decimal:2',
    ];
}