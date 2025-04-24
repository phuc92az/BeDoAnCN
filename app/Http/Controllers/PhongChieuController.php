<?php

namespace App\Http\Controllers;

use App\Models\PhongChieu;
use Illuminate\Http\Request;

class PhongChieuController extends Controller
{
    public function getData()
    {
        $data = PhongChieu::all();
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu thành công',
            'data' => $data
        ]);
    }

    public function addData(Request $request)
    {
        $data = PhongChieu::create([
            'ten_phong' => $request->ten_phong,
            'hang_ngang' => $request->hang_ngang,
            'hang_doc' => $request->hang_doc,
            'tinh_trang' => $request->tinh_trang
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Thêm phòng chiếu thành công',
            'data' => $data
        ]);
    }
}
