<?php

use App\Http\Controllers\TheLoaiPhimController;
use App\Http\Controllers\PhongChieuController;
use App\Http\Controllers\DichVuController;
use App\Http\Controllers\VoucherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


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











