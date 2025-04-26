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
                'ten_phim' => 'Tây Du Hàng Ma Truyện: Khoái Hoạt Thành',
                'dao_dien' => 'Anthony và Joe Russo',
                'dien_vien' => 'Robert Downey Jr., Chris Evans, Mark Ruffalo',
                'hinh_anh' => 'https://img.ophim.live/uploads/movies/tay-du-hang-ma-truyen-khoai-hoat-thanh-thumb.jpg',
                'thoi_luong' => 181,
                'ngay_phat_hanh' => '2023-12-01',
                'mo_ta' => 'Tại tòa nhà Hoa Viễn, quản lý sảnh Tô Tiểu Ninh đang trong giai đoạn quan trọng để trở thành nhân viên chính thức. Cùng lúc đó, chàng trai trẻ tài năng Kỷ Dục Hành, làm việc tại tầng 17, là nhân viên cốt cán đang nổi bật trong công việc. Họ có cùng nhu cầu là nhanh chóng kết hôn, và thế là hai con đường song song bắt đầu giao nhau. Trong mắt Đồ Tiểu Ninh, Kỷ Dục Hành là người bạn đời lý tưởng vượt xa mong đợi, còn trong mắt Kỷ Dục Hành, Đồ Tiểu Ninh là ánh sáng đã từng chiếu rọi cuộc đời anh, kết hôn với cô là sự lựa chọn duy nhất mà anh kiên định. Sau khi cả hai vừa đủ dũng khí để xác nhận quan hệ hôn nhân, Kỷ Dục Hành bất ngờ trở thành cấp trên của Đồ Tiểu Ninh. Họ, những người bạn học từ mười năm trước, giờ đây lại tình cờ có mối quan hệ công việc và vợ chồng, cùng nhau khám phá ý nghĩa của hôn nhân và cuộc sống.',
                'tinh_trang' => 1, // Sắp chiếu
                'id_the_loai' => 1, // Hành động
            ],
            [
                'ten_phim' => 'Lãnh Địa Tử Chiến',
                'dao_dien' => 'Christopher Nolan',
                'dien_vien' => 'Tom Hardy, Cillian Murphy, Kenneth Branagh',
                'hinh_anh' => 'https://img.ophim.live/uploads/movies/lanh-dia-tu-chien-thumb.jpg',
                'thoi_luong' => 156,
                'ngay_phat_hanh' => '2023-12-15',
                'mo_ta' => 'Anna, Elsa, Kristoff, Olaf và Sven rời Arendelle để du hành đến một khu rừng cổ xưa.',
                'tinh_trang' => 2, // Đã chiếu
                'id_the_loai' => 4, // Hoạt hình
            ],
            [
                'ten_phim' => 'Vương Quốc Của Những Kẻ Phản Diện',
                'dao_dien' => 'James Wan',
                'dien_vien' => 'Vera Farmiga, Patrick Wilson',
                'hinh_anh' => 'https://img.ophim.live/uploads/movies/vuong-quoc-cua-nhung-ke-phan-dien-thumb.jpg',
                'thoi_luong' => 112,
                'ngay_phat_hanh' => '2024-01-01',
                'mo_ta' => 'Dựa trên câu chuyện có thật về một gia đình gặp phải hiện tượng siêu nhiên đáng sợ.',
                'tinh_trang' => 2, // Đã chiếu
                'id_the_loai' => 2, // Kinh dị
            ],
        ];
        DB::table('phims')->truncate();
        DB::table('phims')->delete();
        DB::table('phims')->insert($phims);
    }
}
