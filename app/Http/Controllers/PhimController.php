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

    public function addData(Request $request)
    {
        Phim::create([
            'ten_phim'          => $request->ten_phim,
            'dao_dien'          => $request->dao_dien,
            'dien_vien'         => $request->dien_vien,
            'ngay_phat_hanh'    => $request->ngay_phat_hanh,
            'thoi_luong'        => $request->thoi_luong,
            'mo_ta'             => $request->mo_ta,
            'tinh_trang'        => $request->tinh_trang,
            'id_the_loai'       => $request->id_the_loai,
        ]);

        return response()->json([
            'status'    => true,
            'message'   => 'Thêm phim ' . $request->ten_phim . ' thành công',
        ]);
    }

    public function update(Request $request)
    {
        Phim::where('id', $request->id)->update([
            'ten_phim'          => $request->ten_phim,
            'dao_dien'          => $request->dao_dien,
            'dien_vien'         => $request->dien_vien,
            'ngay_phat_hanh'    => $request->ngay_phat_hanh,
            'thoi_luong'        => $request->thoi_luong,
            'mo_ta'             => $request->mo_ta,
            'tinh_trang'        => $request->tinh_trang,
            'id_the_loai'       => $request->id_the_loai,
        ]);

        return response()->json([
            'status'    => true,
            'message'   => 'Cập nhật phim ' . $request->ten_phim . ' thành công',
        ]);
    }

    public function destroy(Request $request)
    {
        Phim::where('id', $request->id)->delete();

        return response()->json([
            'status'    => true,
            'message'   => 'Xóa phim thành công',
        ]);
    }

    public function changeStatus(Request $request)
    {
        $phim = Phim::where('id', $request->id)->first();
        $phim->tinh_trang = !$phim->tinh_trang;
        $phim->save();

        return response()->json([
            'status'    => true,
            'message'   => 'Thay đổi trạng thái phim thành công',
        ]);
    }
}
