<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    // Chỉ định bảng nếu không theo quy ước Laravel (không bắt buộc nếu là 'doctors')
    protected $table = 'doctors';

    // Cho phép ghi dữ liệu vào các trường sau
    protected $fillable = [
        'name',
        'department',
    ];
}
