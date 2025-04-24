<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phim extends Model
{
    protected $table = 'phims';
    protected $fillable = ['ten_phim', 'dao_dien', 'dien_vien', 'ngay_phat_hanh', 'thoi_luong', 'mo_ta', 'tinh_trang', 'id_the_loai'];
}
