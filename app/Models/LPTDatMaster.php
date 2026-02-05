<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LPTDatMaster extends Model
{
    use HasFactory;

    protected $table = 'LPT_DAT_master';

    protected $fillable = [
        'stt',
        'ma_phien_hoc',
        'ti_le_nhan_dien',
        'timeFrom',
        'timeTo',
        'thoi_gian_thuc_hanh',
        'quang_duong',
        'date_to_server',
        'ma_hoc_vien',
        'ten_hoc_vien',
        'ma_khoa_hoc',
        'ten_khoa_hoc',
        'loai_khoa_hoc',
        'ten_giao_vien',
        'ma_giao_vien',
        'bien_so_xe',
        'so_GTVT',
        'co_so_dao_tao',
    ];

    protected $casts = [
        'timeFrom' => 'datetime',
        'timeTo' => 'datetime',
        'date_to_server' => 'datetime',
        'thoi_gian_thuc_hanh' => 'float',
        'quang_duong' => 'float',
    ];
}