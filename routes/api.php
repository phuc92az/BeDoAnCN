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

//Chức Vụ
Route::get('/admin/chuc-vu/get-data', [ChucVuController::class, 'getData']);

//Chức Năng
Route::get('/admin/chuc-nang/get-data', [ChucNangController::class, 'getData']);


//Khách Hàng
Route::get('/admin/khach-hang/get-data', [KhachHangController::class, 'getData']);

//Phim
Route::get('/admin/phim/get-data', [PhimController::class, 'getData']);

//Thể Loại Phim
Route::get('/admin/the-loai-phim/get-data', [TheLoaiPhimController::class, 'getData']);
Route::post('/admin/the-loai-phim/add-data', [TheLoaiPhimController::class, 'addData']);


//Phong Chieu
Route::get('/admin/phong-chieu/get-data', [PhongChieuController::class, 'getData']);
Route::post('/admin/phong-chieu/add-data', [PhongChieuController::class, 'addData']);


//Dịch Vụ
Route::get('/admin/dich-vu/get-data', [DichVuController::class, 'getData']);
Route::post('/admin/dich-vu/add-data', [DichVuController::class, 'addData']);


//Voucher
Route::get('/admin/voucher/get-data', [VoucherController::class, 'getData']);
Route::post('/admin/voucher/add-data', [VoucherController::class, 'addData']);

//Suất Chiếu
Route::get('/admin/suat-chieu/get-data', [SuatChieuController::class, 'getData']);
Route::post('/admin/suat-chieu/add-data', [SuatChieuController::class, 'addData']);


//Vé
Route::get('/admin/ve/get-data', [VeController::class, 'getData']);

// Ghế
Route::get('/admin/ghe/get-data', [GheController::class, 'getData']);



