<?php

use App\Http\Controllers\DATController;

Route::prefix('dat')->group(function () {
    Route::post('/upload', [DATController::class, 'uploadExcel']); // Upload và lưu DB
    Route::post('/preview', [DATController::class, 'previewExcel']); // Chỉ xem trước
    Route::get('/data', [DATController::class, 'getData']); // Lấy dữ liệu
});