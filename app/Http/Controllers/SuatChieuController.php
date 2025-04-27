<?php

namespace App\Http\Controllers;

use App\Models\SuatChieu;
use Illuminate\Http\Request;

class SuatChieuController extends Controller
{
    public function getData()
    {
        $suatChieu = SuatChieu::join('phims', 'phims.id', 'suat_chieus.id_phim')
        ->join('phong_chieus', 'phong_chieus.id', 'suat_chieus.id_phong_chieu')
        ->select('suat_chieus.*', 'phims.ten_phim', 'phong_chieus.ten_phong')
        ->get();
        return response()->json([
            'success' => true,
            'message' => 'Lấy dữ liệu thành công',
            'data' => $suatChieu
        ]);
    }


}
