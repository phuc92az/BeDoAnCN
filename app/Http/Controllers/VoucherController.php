<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function getData()
    {
        $data = Voucher::all();
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu thành công',
            'data' => $data
        ]);
    }

    public function addData(Request $request)
    {
        $data = Voucher::create([
            'ten_voucher' => $request->ten_voucher,
            'gia' => $request->gia,
            'tinh_trang' => $request->tinh_trang
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Thêm voucher thành công',
            'data' => $data
        ]);
    }
}
