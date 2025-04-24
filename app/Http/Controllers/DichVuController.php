<?php

namespace App\Http\Controllers;

use App\Models\DichVu;
use Illuminate\Http\Request;

class DichVuController extends Controller
{
    public function getData()
    {
        $data = DichVu::all();
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu thành công',
            'data' => $data
        ]);
    }

    public function addData(Request $request)
    {
        $data = DichVu::create([
            'ten_dich_vu' => $request->ten_dich_vu,
            'gia' => $request->gia,
            'mo_ta' => $request->mo_ta,
            'tinh_trang' => $request->tinh_trang
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Thêm dịch vụ thành công',
            'data' => $data
        ]);
    }
}
