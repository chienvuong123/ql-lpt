<?php

use App\Http\Controllers\HocVienController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HanhTrinhController;
// use App\Http\Controllers\HomeController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\ExcelUploadController;
use App\Http\Controllers\DATController;
use App\Http\Controllers\CabinController;


// Trả về JSON (mặc định)
// routes/web.php
Route::prefix('hocvien')->group(function () {
    Route::get('/', [HocVienController::class, 'index'])->name('hocvien.index');
    Route::get('/view', [HocVienController::class, 'index'])->name('hocvien.view');
    Route::post('/logout', [HocVienController::class, 'logout'])->name('hocvien.logout');
    Route::get('/check-token', [HocVienController::class, 'checkToken'])->name('hocvien.checkToken');
    Route::post('/refresh-token', [HocVienController::class, 'refreshToken'])->name('hocvien.refreshToken');
});
// Trả về View
Route::get('/hocvien/view', [HocVienController::class, 'index']);

// API với phân trang
Route::get('/hocvien/list', [HocVienController::class, 'list']);

// Hoặc đơn giản hơn - chỉ cần 2 routes:
Route::get('/hocvien/json', [HocVienController::class, 'index']); // JSON
Route::get('/hocvien', [HocVienController::class, 'index']); // View


Route::get('/hanh-trinh', [HanhTrinhController::class, 'index']);

// API trả về JSON
Route::get('/api/hanh-trinh', [HanhTrinhController::class, 'getJson']);

Route::get('/test-api', [App\Http\Controllers\HocVienController::class, 'testApi']);
// Routes chính
Route::get('/test-db', function() {
    try {
        DB::connection()->getPdo();
        echo "Kết nối database thành công! Database: " . DB::connection()->getDatabaseName();
        
        // Test query với bảng tracuukhoathi
        $results = DB::table('tracuukhoathi')->limit(5)->get();
        dd($results);
        
    } catch (\Exception $e) {
        die("Lỗi kết nối database: " . $e->getMessage());
    }
});
// Route API lấy dữ liệu ảnh hành trình
Route::get('/anh-hanh-trinh/{maDK}', [App\Http\Controllers\HocVienController::class, 'getAnhHanhTrinh'])
    ->name('anh-hanh-trinh.api');

// Route hiển thị view ảnh hành trình  
Route::get('/anh-hanh-trinh-view/{maDK}', [App\Http\Controllers\HocVienController::class, 'showAnhHanhTrinh'])
    ->name('anh-hanh-trinh.view');


// Route mặc định

Route::get('/excel-upload', [ExcelUploadController::class, 'showForm'])->name('excel.upload.form');
Route::post('/excel-upload', [ExcelUploadController::class, 'process'])->name('excel.upload.process');
Route::get('/clear-data', [ExcelUploadController::class, 'clearData'])->name('excel.clear.data');
Route::get('/download-data/{type}', [ExcelUploadController::class, 'downloadData'])->name('excel.download.data');



Route::get('/dat/upload', [DATController::class, 'showUploadForm'])->name('dat.upload');
Route::post('/dat/process-file1', [DATController::class, 'processFile1'])->name('dat.process.file1');
Route::post('/dat/process-file2', [DATController::class, 'processFile2'])->name('dat.process.file2');


Route::get('/cabin/upload', [CabinController::class, 'showUploadForm'])->name('cabin.upload');
Route::post('/cabin/process-file1', [CabinController::class, 'processFile1'])->name('cabin.process.file1');
Route::post('/cabin/process-file2', [CabinController::class, 'processFile2'])->name('cabin.process.file2');
