<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucNangSeeder extends Seeder
{
    public function run(): void
    {
        $chucNang = [
            [
                'ten_chuc_nang' => 'Quản lý phim',
                'mo_ta' => 'Thêm, sửa, xóa và xem thông tin phim',
                'trang_thai' => 1,
            ],
            [
                'ten_chuc_nang' => 'Quản lý suất chiếu',
                'mo_ta' => 'Thêm, sửa, xóa và xem thông tin suất chiếu',
                'trang_thai' => 1,
            ],
            [
                'ten_chuc_nang' => 'Quản lý nhân viên',
                'mo_ta' => 'Thêm, sửa, xóa và xem thông tin nhân viên',
                'trang_thai' => 1,
            ],
            [
                'ten_chuc_nang' => 'Quản lý khách hàng',
                'mo_ta' => 'Xem và cập nhật thông tin khách hàng',
                'trang_thai' => 1,
            ],
            [
                'ten_chuc_nang' => 'Quản lý voucher',
                'mo_ta' => 'Thêm, sửa, xóa và xem thông tin voucher',
                'trang_thai' => 1,
            ],
            [
                'ten_chuc_nang' => 'Quản lý dịch vụ',
                'mo_ta' => 'Thêm, sửa, xóa và xem thông tin dịch vụ',
                'trang_thai' => 1,
            ],
            [
                'ten_chuc_nang' => 'Báo cáo thống kê',
                'mo_ta' => 'Xem các báo cáo và thống kê',
                'trang_thai' => 1,
            ],
        ];
        DB::table('chuc_nangs')->truncate();
        DB::table('chuc_nangs')->delete();
        DB::table('chuc_nangs')->insert($chucNang);
    }
}
