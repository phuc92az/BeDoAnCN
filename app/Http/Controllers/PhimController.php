<?php

namespace App\Http\Controllers;

use App\Models\Phim;
use Illuminate\Http\Request;

class PhimController extends Controller
{
    public function getData()
    {
        $data = Phim::join('the_loai_phims', 'phims.id_the_loai',  'the_loai_phims.id')
            ->select('phims.*', 'the_loai_phims.ten_the_loai')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Lấy dữ liệu thành công',
            'data' => $data
        ]);
    }
}
