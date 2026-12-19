<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class taikhoan extends Model
{
    protected $table = 'taikhoan'; // tên bảng
    protected $primaryKey = 'id';
    public $timestamps = false; // vì bảng của bạn không có cột created_at, updated_at

    protected $fillable = [
        'taikhoan',
        'matkhau',
        'email',
        'role'
    ];
    
}