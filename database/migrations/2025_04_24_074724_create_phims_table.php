<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('phims', function (Blueprint $table) {
            $table->id();
            $table->string('ten_phim');
            $table->string('slug_phim')->unique(); // Nên có slug để tạo URL thân thiện
            $table->string('hinh_anh')->nullable();
            $table->string('dao_dien')->nullable();
            $table->string('dien_vien')->nullable();
            $table->date('ngay_phat_hanh')->nullable();
            $table->integer('thoi_luong')->nullable(); // Tính bằng phút
            $table->text('mo_ta')->nullable();
            $table->string('trailer')->nullable(); // Thêm cột trailer nếu cần
            $table->integer('trang_thai')->default(1); // Ví dụ: 1 = Sắp chiếu, 2 = Đang chiếu, 0 = Ngừng chiếu
            $table->boolean('is_active')->default(true); // Có
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phims');
    }
};
