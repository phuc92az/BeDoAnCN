<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KhachHangSeeder extends Seeder
{
    public function run(): void
    {
        $khachHang = [
            [
                'ho_va_ten' => 'Phạm Thị Dung',
                'email' => 'dung.pham@gmail.com',
                'so_dien_thoai' => '0934567890',
                'password' => Hash::make('123456'),
                'ngay_sinh' => '1998-03-25',
            ],
            [
                'ho_va_ten' => 'Nguyễn Văn A',
                'email' => 'nguyenvan.a@gmail.com',
                'so_dien_thoai' => '0912345678',
                'password' => Hash::make('123456'),
                'ngay_sinh' => '1998-03-25',
            ],
            [
                'ho_va_ten' => 'Trần Thị B',
                'email' => 'tranthi.b@gmail.com',
                'so_dien_thoai' => '0945678901',
                'password' => Hash::make('123456'),
                'ngay_sinh' => '1998-03-25',
            ],
            [
                'ho_va_ten' => 'Lê Văn C',
                'email' => 'levan.c@gmail.com',
                'so_dien_thoai' => '0912345678',
                'password' => Hash::make('123456'),
                'ngay_sinh' => '1998-03-25',
            ],
        ];
        DB::table('khach_hangs')->truncate();
        DB::table('khach_hangs')->delete();
        DB::table('khach_hangs')->insert($khachHang);
    }
}
