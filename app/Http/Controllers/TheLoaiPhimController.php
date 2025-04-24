<?php

namespace App\Http\Controllers;

use App\Models\TheLoaiPhim;
use Illuminate\Http\Request;

class TheLoaiPhimController extends Controller
{
    public function getData()
    {
        $data = TheLoaiPhim::all();

        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu thành công',
            'data' => $data
        ]);
    }

    public function addData(Request $request)
    {
        $data = TheLoaiPhim::create([
            'ten_the_loai' => $request->ten_the_loai,
            'slug_the_loai' => $request->slug_the_loai,
            'tinh_trang' => $request->tinh_trang
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Thêm Thể Loại Phim thành công',
        ]);
    }
}
