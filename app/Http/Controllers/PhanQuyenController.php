<?php

namespace App\Http\Controllers;

use App\Models\PhanQuyen;
use App\Models\ChucVu; // Import Model cần thiết
use App\Models\ChucNang; // Import Model cần thiết
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class PhanQuyenController extends Controller
{
    /**
     * Thêm mới một phân quyền (gán Chức năng cho Chức vụ).
     */
    public function taoChucVu(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ten_chuc_vu' => 'required|string|unique:chuc_vus,ten_chuc_vu',
        ], [
            'ten_chuc_vu.unique' => 'Chức vụ đã tồn tại.',
        ]);

        $chucVu = ChucVu::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tạo chức vụ thành công',
            'data' => $chucVu
        ], 201);
    }
    public function taoPhanQuyen(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_chuc_vu' => ['required', 'integer', 'exists:chuc_vus,id'],
            'id_chuc_nang' => [
                'required',
                'integer',
                'exists:chuc_nangs,id',
                // Đảm bảo cặp (id_chuc_vu, id_chuc_nang) là duy nhất
                Rule::unique('phan_quyens')->where(function ($query) use ($request) {
                    return $query->where('id_chuc_vu', $request->id_chuc_vu);
                }),
            ],
        ], [
            'id_chuc_nang.unique' => 'Chức năng này đã được phân quyền cho chức vụ này.',
            'id_chuc_vu.exists' => 'Chức vụ không tồn tại.',
            'id_chuc_nang.exists' => 'Chức năng không tồn tại.',
        ]);

        $phanQuyen = PhanQuyen::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Phân quyền thành công',
            'data' => $phanQuyen
        ], 201);
    }

    /**
     * Xóa một phân quyền (bỏ gán Chức năng khỏi Chức vụ).
     */
    public function xoaPhanQuyen(Request $request): JsonResponse
    {
        $request->validate([
            'id_chuc_vu' => 'required|integer|exists:chuc_vus,id',
            'id_chuc_nang' => 'required|integer|exists:chuc_nangs,id',
        ]);

        $deleted = PhanQuyen::where('id_chuc_vu', $request->id_chuc_vu)
            ->where('id_chuc_nang', $request->id_chuc_nang)
            ->delete();

        return response()->json([
            'success' => $deleted ? true : false,
            'message' => $deleted ? 'Xóa phân quyền thành công' : 'Không tìm thấy phân quyền'
        ]);
    }

    /**
     * Lấy chi tiết phân quyền của một chức vụ.
     */
    public function getChiTietPhanQuyen(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|integer|exists:chuc_vus,id',
        ]);

        $id_chuc_vu = $request->id;

        // Tối ưu: Sử dụng Eager Loading qua mối quan hệ đã định nghĩa trong Model PhanQuyen
        $data = PhanQuyen::where('id_chuc_vu', $id_chuc_vu)
            ->with(['chucVu', 'chucNang'])
            ->get()
            ->map(function($item) {
                return [
                    'id_chuc_nang' => $item->id_chuc_nang,
                    'ten_chuc_nang' => $item->chucNang->ten_chuc_nang ?? 'N/A',
                    'ten_chuc_vu' => $item->chucVu->ten_chuc_vu ?? 'N/A',
                ];
            });

        return response()->json([
            'data' => $data
        ]);
    }
}
