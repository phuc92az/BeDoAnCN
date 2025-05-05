<?php

use App\Http\Controllers\ChucNangController;
use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\TheLoaiPhimController;
use App\Http\Controllers\PhongChieuController;
use App\Http\Controllers\DichVuController;
use App\Http\Controllers\GheController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\PhimController;
use App\Http\Controllers\SuatChieuController;
use App\Http\Controllers\VeController;
use App\Http\Controllers\VoucherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//Nhân Viên
Route::get('/admin/nhan-vien/get-data', [NhanVienController::class, 'getData']);
Route::post('/admin/nhan-vien/add-data', [NhanVienController::class, 'addData']);
Route::post('/admin/nhan-vien/update', [NhanVienController::class, 'update']);
Route::post('/admin/nhan-vien/delete', [NhanVienController::class, 'destroy']);
Route::post('/admin/nhan-vien/change-status', [NhanVienController::class, 'changeStatus']);

//Chức Vụ
Route::get('/admin/chuc-vu/get-data', [ChucVuController::class, 'getData']);

//Chức Năng
Route::get('/admin/chuc-nang/get-data', [ChucNangController::class, 'getData']);


//Khách Hàng
Route::get('/admin/khach-hang/get-data', [KhachHangController::class, 'getData']);


//Phim
Route::get('/admin/phim/get-data', [PhimController::class, 'getData']);
Route::post('/admin/phim/add-data', [PhimController::class, 'addData']);
Route::post('/admin/phim/update', [PhimController::class, 'update']);
Route::post('/admin/phim/delete', [PhimController::class, 'destroy']);
Route::post('/admin/phim/change-status', [PhimController::class, 'changeStatus']);

//Thể Loại Phim
Route::get('/admin/the-loai-phim/get-data', [TheLoaiPhimController::class, 'getData']);
Route::post('/admin/the-loai-phim/add-data', [TheLoaiPhimController::class, 'addData']);
Route::post('/admin/the-loai-phim/update', [TheLoaiPhimController::class, 'update']);
Route::post('/admin/the-loai-phim/delete', [TheLoaiPhimController::class, 'destroy']);
Route::post('/admin/the-loai-phim/change-status', [TheLoaiPhimController::class, 'changeStatus']);

//Phong Chieu
Route::get('/admin/phong-chieu/get-data', [PhongChieuController::class, 'getData']);
Route::post('/admin/phong-chieu/add-data', [PhongChieuController::class, 'addData']);
Route::post('/admin/phong-chieu/update', [PhongChieuController::class, 'update']);
Route::post('/admin/phong-chieu/delete', [PhongChieuController::class, 'destroy']);
Route::post('/admin/phong-chieu/change-status', [PhongChieuController::class, 'changeStatus']);


//Dịch Vụ
Route::get('/admin/dich-vu/get-data', [DichVuController::class, 'getData']);
Route::post('/admin/dich-vu/add-data', [DichVuController::class, 'addData']);
Route::post('/admin/dich-vu/update', [DichVuController::class, 'update']);
Route::post('/admin/dich-vu/delete', [DichVuController::class, 'destroy']);
Route::post('/admin/dich-vu/change-status', [DichVuController::class, 'changeStatus']);


//Voucher
Route::get('/admin/voucher/get-data', [VoucherController::class, 'getData']);
Route::post('/admin/voucher/add-data', [VoucherController::class, 'addData']);
Route::post('/admin/voucher/update', [VoucherController::class, 'update']);
Route::post('/admin/voucher/delete', [VoucherController::class, 'destroy']);
Route::post('/admin/voucher/change-status', [VoucherController::class, 'changeStatus']);


//Suất Chiếu
Route::get('/admin/suat-chieu/get-data', [SuatChieuController::class, 'getData']);
Route::post('/admin/suat-chieu/add-data', [SuatChieuController::class, 'addData']);
Route::post('/admin/suat-chieu/update', [SuatChieuController::class, 'update']);
Route::post('/admin/suat-chieu/delete', [SuatChieuController::class, 'destroy']);
Route::post('/admin/suat-chieu/change-status', [SuatChieuController::class, 'changeStatus']);


//Vé
Route::get('/admin/ve/get-data', [VeController::class, 'getData']);
Route::post('/admin/ve/add-data', [VeController::class, 'addData']);
Route::post('/admin/ve/update', [VeController::class, 'update']);
Route::post('/admin/ve/delete', [VeController::class, 'destroy']);
Route::post('/admin/ve/change-status', [VeController::class, 'changeStatus']);

// Ghế
Route::get('/admin/ghe/get-data', [GheController::class, 'getData']);
Route::post('/admin/ghe/add-data', [GheController::class, 'addData']);
Route::post('/admin/ghe/update', [GheController::class, 'update']);
Route::post('/admin/ghe/delete', [GheController::class, 'destroy']);
Route::post('/admin/ghe/change-status', [GheController::class, 'changeStatus']);
