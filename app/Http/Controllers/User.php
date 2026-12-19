<?php

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'taikhoan';

    protected $fillable = [
        'taikhoan',
        'email',
        'matkhau',
        'role'
    ];

    protected $hidden = [
        'matkhau'
    ];

    public function getAuthPassword()
    {
        return $this->matkhau;
    }
}