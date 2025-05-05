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

    public function addData(Request $request)
    {
        SuatChieu::create([
            'id_phim'           => $request->id_phim,
            'id_phong_chieu'    => $request->id_phong_chieu,
            'ngay_chieu'        => $request->ngay_chieu,
            'thoi_gian_bat_dau' => $request->thoi_gian_bat_dau,
            'thoi_gian_ket_thuc' => $request->thoi_gian_ket_thuc,
            'tinh_trang'        => $request->tinh_trang
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Thêm suất chiếu thành công',
        ]);
    }

    public function update(Request $request)
    {
        SuatChieu::where('id', $request->id)->update([
            'id_phim'           => $request->id_phim,
            'id_phong_chieu'    => $request->id_phong_chieu,
            'ngay_chieu'        => $request->ngay_chieu,
            'thoi_gian_bat_dau' => $request->thoi_gian_bat_dau,
            'thoi_gian_ket_thuc' => $request->thoi_gian_ket_thuc,
            'tinh_trang'        => $request->tinh_trang
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật suất chiếu thành công',
        ]);
    }

    public function destroy(Request $request)
    {
        SuatChieu::where('id', $request->id)->delete();
        return response()->json([
            'status' => true,
            'message' => 'Xóa suất chiếu thành công',
        ]);
    }

    public function changeStatus(Request $request)
    {
        $suat_chieu = SuatChieu::where('id', $request->id)->first();
        $suat_chieu->tinh_trang = !$suat_chieu->tinh_trang;
        $suat_chieu->save();

        return response()->json([
            'status' => true,
            'message' => 'Thay đổi trạng thái suất chiếu thành công',
        ]);
    }
}
