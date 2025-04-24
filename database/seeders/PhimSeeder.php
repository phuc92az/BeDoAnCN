<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhimSeeder extends Seeder
{
    public function run(): void
    {
        $phims = [
            [
                'ten_phim' => 'Avengers: Endgame',
                'dao_dien' => 'Anthony và Joe Russo',
                'dien_vien' => 'Robert Downey Jr., Chris Evans, Mark Ruffalo',
                'thoi_luong' => 181,
                'ngay_phat_hanh' => '2023-12-01',
                'mo_ta' => 'Biệt đội Avengers tập hợp một lần nữa để đảo ngược những thiệt hại mà Thanos đã gây ra.',
                'tinh_trang' => 1, // Sắp chiếu
                'id_the_loai' => 1, // Hành động
            ],
            [
                'ten_phim' => 'Frozen II',
                'dao_dien' => 'Chris Buck, Jennifer Lee',
                'dien_vien' => 'Kristen Bell, Idina Menzel',
                'thoi_luong' => 103,
                'ngay_phat_hanh' => '2023-12-15',
                'mo_ta' => 'Anna, Elsa, Kristoff, Olaf và Sven rời Arendelle để du hành đến một khu rừng cổ xưa.',
                'tinh_trang' => 1, // Sắp chiếu
                'id_the_loai' => 4, // Hoạt hình
            ],
            [
                'ten_phim' => 'The Conjuring',
                'dao_dien' => 'James Wan',
                'dien_vien' => 'Vera Farmiga, Patrick Wilson',
                'thoi_luong' => 112,
                'ngay_phat_hanh' => '2024-01-01',
                'mo_ta' => 'Dựa trên câu chuyện có thật về một gia đình gặp phải hiện tượng siêu nhiên đáng sợ.',
                'tinh_trang' => 1, // Sắp chiếu
                'id_the_loai' => 2, // Kinh dị
            ],
        ];
        DB::table('phims')->truncate();
        DB::table('phims')->delete();
        DB::table('phims')->insert($phims);
    }
}
