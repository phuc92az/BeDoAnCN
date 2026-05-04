<?php

namespace App\Http\Controllers;

use App\Models\PhongChieu;
use App\Models\SuatChieu;
use App\Models\Ve;
use Illuminate\Http\Request;

class VeController extends Controller
{
    public function getData()
    {
        $ve = Ve::join('suat_chieus', 'suat_chieus.id', 'ves.id_suat_chieu')
            ->join('phims', 'phims.id', 'suat_chieus.id_phim')
            ->join('phong_chieus', 'phong_chieus.id', 'suat_chieus.id_phong_chieu')
            ->select('ves.*', 'phims.ten_phim', 'phong_chieus.ten_phong', 'suat_chieus.thoi_gian_bat_dau', 'suat_chieus.ngay_chieu')
            ->get();
        return response()->json([
            'data' => $ve
        ]);
    }

    public function addData(Request $request)
    {
        Ve::create([
            'ma_ve'             => $request->ma_ve,
            'gia_ve'            => $request->gia_ve,
            'id_don_hang'     => $request->id_don_hang,
            'id_suat_chieu'     => $request->id_suat_chieu,
            'ten_ghe'           => $request->ten_ghe,
            'tinh_trang'        => $request->tinh_trang
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Thêm vé thành công',
        ]);
    }

    public function update(Request $request)
    {
        Ve::where('id', $request->id)->update([
            'ma_ve'             => $request->ma_ve,
            'gia_ve'            => $request->gia_ve,
            'id_don_hang'     => $request->id_don_hang,
            'id_suat_chieu'     => $request->id_suat_chieu,
            'ten_ghe'           => $request->ten_ghe,
            'tinh_trang'        => $request->tinh_trang
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật vé thành công',
        ]);
    }

    public function destroy(Request $request)
    {
        Ve::where('id', $request->id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Xóa vé thành công',
        ]);
    }


   // Trong app/Http/Controllers/VeController.php

public function getAllVe($id_suat_chieu)
{
    $suatChieu = SuatChieu::where('suat_chieus.id', $id_suat_chieu)
        ->leftJoin('phong_chieus', 'phong_chieus.id', 'suat_chieus.id_phong_chieu')
        ->leftJoin('phims', 'phims.id', 'suat_chieus.id_phim')
        ->select('suat_chieus.*', 'phims.ten_phim', 'phims.ngon_ngu', 'phims.hinh_anh', 'phong_chieus.hang_ngang')
        ->first(); // Lấy toàn bộ thông tin suất chiếu, phim, phòng chiếu

    if (!$suatChieu) {
        return response()->json([
            'status' => false,
            'message' => 'Không tìm thấy suất chiếu!!!'
        ], 404);
    }
    $data = Ve::where('id_suat_chieu', $id_suat_chieu)->get();
    // 4. Trả về dữ liệu
    return response()->json([
        'status' => true,
        'data'   => $data,
        // Trả về thông tin phim riêng
        'thong_tin_phim' => [
            'ten_phim' => $suatChieu->ten_phim,
            'ngon_ngu' => $suatChieu->ngon_ngu,
            'hinh_anh' => $suatChieu->hinh_anh,
        ],
        'thong_tin_suat_chieu' => $suatChieu,
        'hang_ngang' => $suatChieu->hang_ngang ?? null
    ]);
}


    public function soatVe(Request $request)
    {
        $ve = Ve::where('ma_ve', $request->noi_dung)
            ->join('don_hangs', 'don_hangs.id', 'ves.id_don_hang')
            ->join('suat_chieus', 'suat_chieus.id', 'ves.id_suat_chieu')
            ->join('phong_chieus', 'phong_chieus.id', 'suat_chieus.id_phong_chieu')
            ->join('phims', 'phims.id', 'suat_chieus.id_phim')
            ->where('don_hangs.is_thanh_toan', 1)
            ->select('*')
            ->first();
        if ($ve) {
            return response()->json([
                'status' =>  1,
                'data'   =>  $ve
            ]);
        } else {
            return response()->json([
                'status'    =>  0,
                'message'   =>  'Vé không tồn tại hoặc chưa thanh toán.'
            ]);
        }
    }
}
