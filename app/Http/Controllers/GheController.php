<?php

namespace App\Http\Controllers;

use App\Models\Ghe;
use Illuminate\Http\Request;

class GheController extends Controller
{
    public function getData()
    {
        $ghe = Ghe::join('phong_chieus', 'phong_chieus.id', 'ghes.id_phong_chieu')
        ->select('ghes.*', 'phong_chieus.ten_phong')
        ->get();
        return response()->json([
            'success' => true,
            'message' => 'Lấy dữ liệu thành công',
            'data' => $ghe
        ]);
    }
}
