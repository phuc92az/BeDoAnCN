<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Phim;

class SuatChieu extends Model
{
    protected $table = 'suat_chieus';

    protected $fillable = [
        'id_phim',
        'id_phong_chieu',
        'ngay_chieu',
        'thoi_gian_bat_dau',
        'thoi_gian_ket_thuc',
        'tinh_trang'
    ];

    // RELATIONSHIP PHIM
    public function phim()
    {
        return $this->belongsTo(Phim::class, 'id_phim');
    }
}
