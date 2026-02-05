<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThiSinh extends Model
{
    use HasFactory;

    protected $table = 'thi_sinhs';

    protected $fillable = [
        'stt',
        'sbd',
        'ho_ten',
        'so_cmt',
        'ngay_sinh',
        'noi_cu_tru',
        'ket_qua',
        'ghi_chu'
    ];

    protected $casts = [
        'ngay_sinh' => 'date',
    ];
}