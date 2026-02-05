<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DATController extends Controller
{

    public function showUploadForm(Request $request)
    {
        // Query dữ liệu từ database
        $query = DB::table('lpt_dat_master')
            ->select([
                'stt',
                'ma_phien_hoc',
                'ti_le_nhan_dien',
                'timeFrom',
                'timeTo',
                'thoi_gian_thuc_hanh',
                'quang_duong',
                'date_to_server',
                'ma_hoc_vien',
                'ten_hoc_vien',
                'ma_khoa_hoc',
                'ten_khoa_hoc',
                'loai_khoa_hoc',
                'ten_giao_vien',
                'ma_giao_vien',
                'bien_so_xe'
            ]);
        $courses = null;
        $results = []; // Mảng để lưu kết quả cho từng mã đăng kí

        if ($request->filled('course_filter')) {
            // Chuyển đổi chuỗi thành mảng (mỗi dòng là 1 phần tử)
            $courses = array_filter(
                explode("\n", $request->course_filter),
                function ($line) {
                    return trim($line) !== '';
                }
            );

            // Loại bỏ khoảng trắng thừa
            $courses = array_map('trim', $courses);

            // dd($courses); // Mảng các khóa học

            foreach ($courses as $madangki) {
                $results[$madangki] = $this->checkbymadk($madangki);
            }


        }

        // dd($results);


        if ($request->filled('session_filter')) {
            $query->where('ma_hoc_vien', 'like', '%' . $request->session_filter . '%');
        }

        if ($request->filled('student_filter')) {
            $query->where('ten_hoc_vien', 'like', '%' . $request->student_filter . '%');
        }
        $loaiKhoaHoc = null;
        $tongQuangDuong = 0;
        $tongGio = 0;
        $tenGiaoVien = null;
        $tongGiodem = 0;
        $xeB2 = null;
        $xeB1 = null;
        $tong_quang_duong_dem = 0;
        $soLuongKhoaHoc = 0;
        $tong_quang_duong_b1 = 0;
        $count = 0;
        $tong_thoi_gian_b1 = 0;
        $count2 = 0;
        $count3 = 0;
        $count4 = 0;

        if ($request->filled('session_filter')) {
            // Lấy thông tin từ bảng hocvien_final
            $hocVienInfo = DB::table('hocvien_final')
                ->where('ma_dang_ki', $request->session_filter)
                ->first();
            $loaiKhoaHoc = DB::table('lpt_dat_master')
                ->select('loai_khoa_hoc')
                ->where('ma_hoc_vien', 'like', '%' . $request->session_filter . '%') // Sửa thành student_filter
                ->orderBy('created_at', 'desc')
                ->value('loai_khoa_hoc');
            $studentStats = DB::table('lpt_dat_master')
                ->select(
                    DB::raw('COALESCE(SUM(quang_duong), 0) as tong_quang_duong'),
                    DB::raw('COALESCE(SUM(thoi_gian_thuc_hanh), 0) as tong_gio')
                )
                ->where('ma_hoc_vien', 'like', '%' . $request->session_filter . '%') // Sửa thành student_filter
                ->first();

            $soLuongKhoaHoc = DB::table('lpt_dat_master')
                ->where('ma_hoc_vien', 'like', '%' . $request->session_filter . '%')
                ->distinct('ma_phien_hoc')
                ->count('ma_phien_hoc');


            $studentStats1 = DB::table('lpt_dat_master')
                ->select(
                    DB::raw('COALESCE(SUM(quang_duong), 0) as tong_quang_duong'),
                    DB::raw('COALESCE(SUM(thoi_gian_thuc_hanh), 0) as tong_gio'),
                    DB::raw('COALESCE(SUM(
            CASE 
                WHEN TIME(STR_TO_DATE(TRIM(BOTH "\'" FROM timeFrom), "%d/%m/%Y %H:%i:%s")) >= "16:00:00" 
                THEN thoi_gian_thuc_hanh 
                ELSE 0 
            END
        ), 0) as tong_gio_dem'),
                    DB::raw('COALESCE(SUM(
            CASE 
                WHEN TIME(STR_TO_DATE(TRIM(BOTH "\'" FROM timeFrom), "%d/%m/%Y %H:%i:%s")) >= "16:00:00" 
                THEN quang_duong 
                ELSE 0 
            END
        ), 0) as tong_quang_duong_dem')
                )
                ->where('ma_hoc_vien', 'like', '%' . $request->session_filter . '%')
                ->first();



            $tenGiaoVien = $hocVienInfo->giao_vien ?? 'Chưa có thông tin';





            $xeB2 = $hocVienInfo->xe_B2 ?? null;
            $xeB1 = $hocVienInfo->xe_B1 ?? null;




            $tongQuangDuong = $studentStats->tong_quang_duong ?? 0;
            $tongGio = $studentStats->tong_gio ?? 0;
            $tongGiodem = $studentStats1->tong_gio_dem ?? 0;
            $tong_quang_duong_dem = $studentStats1->tong_quang_duong_dem ?? 0;


            if ($xeB1) {
                $xeB1 = str_replace(['.', '-'], '', $xeB1);
            }

            if ($xeB2) {
                $xeB2 = str_replace(['.', '-'], '', $xeB2);
            }

            $studentStats2 = DB::table('lpt_dat_master')
                ->select(
                    DB::raw('SUM(CASE WHEN bien_so_xe = ? THEN quang_duong ELSE 0 END) as tong_quang_duong_b1'),
                    DB::raw('SUM(CASE WHEN bien_so_xe = ? THEN thoi_gian_thuc_hanh ELSE 0 END) as tong_thoi_gian_b1'),
                    DB::raw('COUNT(CASE WHEN bien_so_xe = ? THEN 1 ELSE NULL END) as so_lan_chay_b1')
                )
                ->where('ma_hoc_vien', 'like', '?')
                ->setBindings([
                    $xeB1,
                    $xeB1,
                    $xeB1, // 3 bindings cho CASE WHEN
                    '%' . $request->session_filter . '%' // binding cho WHERE
                ])
                ->first();


            $tong_quang_duong_b1 = $studentStats2->tong_quang_duong_b1 ?? 0;
            $tong_thoi_gian_b1 = $studentStats2->tong_thoi_gian_b1 ?? 0;


            $count = DB::table('lpt_dat_master')
                ->select(DB::raw('COUNT(*) as so_luong_ban_ghi'))
                ->fromSub(function ($query) use ($request) {
                    $query->from('lpt_dat_master')
                        ->select('*')
                        ->selectRaw('LAG(timeto) OVER (ORDER BY STR_TO_DATE(timefrom, "%d/%m/%Y %H:%i:%s")) as prev_timeto')
                        ->selectRaw('LAG(ti_le_nhan_dien) OVER (ORDER BY STR_TO_DATE(timefrom, "%d/%m/%Y %H:%i:%s")) as prev_ty_le_nhan_dien')
                        ->where('ma_hoc_vien', 'like', $request->session_filter);
                }, 'temp')
                ->whereRaw('TIMESTAMPDIFF(MINUTE, STR_TO_DATE(prev_timeto, "%d/%m/%Y %H:%i:%s"), STR_TO_DATE(timefrom, "%d/%m/%Y %H:%i:%s")) < 15')
                // ->whereRaw('prev_ty_le_nhan_dien > 75')
                ->where('ma_hoc_vien', 'like', $request->session_filter)
                ->value('so_luong_ban_ghi');
        }
        $count2 = DB::table('lpt_dat_master')
            ->where('ti_le_nhan_dien', '<', 75)
            ->when($request->session_filter, function ($query, $sessionFilter) {
                return $query->where('ma_hoc_vien', 'like', $sessionFilter);
            })
            ->count();
        $excelData = $query->get()->map(function ($item) {
            $timeFrom = $this->parseTimeForDisplay($item->timeFrom ?? '');
            $timeTo = $this->parseTimeForDisplay($item->timeTo ?? '');

            $item->ngay_bat_dau = $timeFrom['ngay'];
            $item->gio_bat_dau = $timeFrom['gio'];
            $item->ngay_ket_thuc = $timeTo['ngay'];
            $item->gio_ket_thuc = $timeTo['gio'];

            return $item;
        })->toArray();
        $count3 = DB::table('lpt_dat_master')
            ->whereRaw('TIMESTAMPDIFF(MINUTE, 
                STR_TO_DATE(timefrom, "%d/%m/%Y %H:%i:%s"), 
                STR_TO_DATE(timeto, "%d/%m/%Y %H:%i:%s")) < 5')
            ->where(function ($query) use ($request) {
                if (!empty($request->session_filter)) {
                    $query->where('ma_hoc_vien', 'like', $request->session_filter);
                }
            })
            ->count();

        $count4 = DB::table('lpt_dat_master')
            ->whereRaw('(quang_duong / NULLIF(thoi_gian_thuc_hanh, 0)) < 20')
            ->where(function ($query) use ($request) {
                if (!empty($request->session_filter)) {
                    $query->where('ma_hoc_vien', 'like', $request->session_filter);
                }
            })
            ->count();
        // Lấy danh sách cho filters
        // $courses = DB::table('lpt_dat_master')
        //     ->select('ten_khoa_hoc')
        //     ->whereNotNull('ten_khoa_hoc')
        //     ->distinct()
        //     ->pluck('ten_khoa_hoc')
        //     ->toArray();

        $sessions = DB::table('lpt_dat_master')
            ->select('ma_phien_hoc')
            ->whereNotNull('ma_phien_hoc')
            ->distinct()
            ->pluck('ma_phien_hoc')
            ->toArray();

        $headers = [
            'STT',
            'Mã phiên học',
            'Tỉ lệ nhận diện',
            'Thời gian bắt đầu',
            'Thời gian kết thúc',
            'Thời gian thực hành',
            'Quãng đường',
            'Thời gian gửi server',
            'Mã học viên',
            'Tên học viên',
            'Mã khóa học',
            'Tên khóa học',
            'Loại khóa học',
            'Tên giáo viên',
            'Mã giáo viên',
            'Biển số xe'
        ];

        // DB::statement('CALL lpt_convert_giatri()');


        return view('lpt-dat.upload', [
            'excelData' => $excelData,
            'headers' => $headers,
            'loaiKhoaHoc' => $loaiKhoaHoc,
            'tongQuangDuong' => $tongQuangDuong,
            'tongGio' => $tongGio,
            'courses' => $courses,
            'sessions' => $sessions,
            'tenGiaoVien' => $tenGiaoVien,
            'xeB2' => $xeB2,
            'xeB1' => $xeB1,
            'tongGiodem' => $tongGiodem,
            'tong_quang_duong_dem' => $tong_quang_duong_dem,
            'soLuongKhoaHoc' => $soLuongKhoaHoc,
            'tong_quang_duong_b1' => $tong_quang_duong_b1,
            'tong_thoi_gian_b1' => $tong_thoi_gian_b1,
            'count' => $count,
            'count2' => $count2,
            'count3' => $count3,
            'count4' => $count4,
            'results' => $results

        ]);
    }

    public function checkbymadk($madangki)
    {
        $query = DB::table('lpt_dat_master')
            ->select([
                'stt',
                'ma_phien_hoc',
                'ti_le_nhan_dien',
                'timeFrom',
                'timeTo',
                'thoi_gian_thuc_hanh',
                'quang_duong',
                'date_to_server',
                'ma_hoc_vien',
                'ten_hoc_vien',
                'ma_khoa_hoc',
                'ten_khoa_hoc',
                'loai_khoa_hoc',
                'ten_giao_vien',
                'ma_giao_vien',
                'bien_so_xe'
            ]);

        $hocVienInfo = DB::table('hocvien_final')
            ->where('ma_dang_ki', $madangki)
            ->first();
        $xeB2 = $hocVienInfo->xe_B2 ?? null;
        $xeB1 = $hocVienInfo->xe_B1 ?? null;
        $name = $hocVienInfo->ho_va_ten ?? null;



        $loaiKhoaHoc = DB::table('lpt_dat_master')
            ->select('loai_khoa_hoc')
            ->where('ma_hoc_vien', 'like', '%' . $madangki . '%') // Sửa thành student_filter
            ->orderBy('created_at', 'desc')
            ->value('loai_khoa_hoc');
        $count4 = DB::table('lpt_dat_master')
            ->whereRaw('(quang_duong / NULLIF(thoi_gian_thuc_hanh, 0)) < 20')
            ->where(function ($query) use ($madangki) {
                if (!empty($madangki)) {
                    $query->where('ma_hoc_vien', 'like', $madangki);
                }
            })
            ->count();

        $count3 = DB::table('lpt_dat_master')
            ->whereRaw('TIMESTAMPDIFF(MINUTE, 
                STR_TO_DATE(timefrom, "%d/%m/%Y %H:%i:%s"), 
                STR_TO_DATE(timeto, "%d/%m/%Y %H:%i:%s")) < 5')
            ->where('ma_hoc_vien', 'like', $madangki)
            ->count();
        $count2 = DB::table('lpt_dat_master')
            ->where('ti_le_nhan_dien', '<', 75)
            ->when($madangki, function ($query, $sessionFilter) {
                return $query->where('ma_hoc_vien', 'like', $sessionFilter);
            })
            ->count();
        // Tính tổng quãng đường cho từng loại phiên
        $sum_quang_duong_count2 = DB::table('lpt_dat_master')
            ->whereRaw('thoi_gian_thuc_hanh < 10')
            ->where('ma_hoc_vien', 'like', $madangki)
            ->whereRaw('ti_le_nhan_dien < 75')
            ->sum('quang_duong');

        $sum_quang_duong_count3 = DB::table('lpt_dat_master')
            ->whereRaw('TIMESTAMPDIFF(MINUTE, 
                STR_TO_DATE(timefrom, "%d/%m/%Y %H:%i:%s"), 
                STR_TO_DATE(timeto, "%d/%m/%Y %H:%i:%s")) < 5')
            ->where('ma_hoc_vien', 'like', $madangki)
            ->sum('quang_duong');

        $sum_quang_duong_count4 = DB::table('lpt_dat_master')
            ->whereRaw('(quang_duong / NULLIF(thoi_gian_thuc_hanh, 0)) < 20')
            ->where('ma_hoc_vien', 'like', $madangki)
            ->sum('quang_duong');

        $tong_quang_duong_phien = $sum_quang_duong_count2 + $sum_quang_duong_count3 + $sum_quang_duong_count4;
        $studentStats1 = DB::table('lpt_dat_master')
            ->select(
                DB::raw('COALESCE(SUM(quang_duong), 0) as tong_quang_duong'),
                DB::raw('COALESCE(SUM(thoi_gian_thuc_hanh), 0) as tong_gio'),
                DB::raw('COALESCE(SUM(
            CASE 
                WHEN TIME(STR_TO_DATE(TRIM(BOTH "\'" FROM timeFrom), "%d/%m/%Y %H:%i:%s")) >= "16:00:00" 
                THEN thoi_gian_thuc_hanh 
                ELSE 0 
            END
        ), 0) as tong_gio_dem'),
                DB::raw('COALESCE(SUM(
            CASE 
                WHEN TIME(STR_TO_DATE(TRIM(BOTH "\'" FROM timeFrom), "%d/%m/%Y %H:%i:%s")) >= "16:00:00" 
                THEN quang_duong 
                ELSE 0 
            END
        ), 0) as tong_quang_duong_dem')
            )
            ->where('ma_hoc_vien', 'like', '%' . $madangki . '%')
            ->first();
        $studentStats = DB::table('lpt_dat_master')
            ->select(
                DB::raw('COALESCE(SUM(quang_duong), 0) as tong_quang_duong'),
                DB::raw('COALESCE(SUM(thoi_gian_thuc_hanh), 0) as tong_gio')
            )
            ->where('ma_hoc_vien', 'like', '%' . $madangki . '%') // Sửa thành student_filter
            ->first();
        $loaiKhoaHoc = DB::table('lpt_dat_master')
            ->select('loai_khoa_hoc')
            ->where('ma_hoc_vien', 'like', '%' . $madangki . '%') // Sửa thành student_filter
            ->orderBy('created_at', 'desc')
            ->value('loai_khoa_hoc');



        $tongQuangDuong = $studentStats->tong_quang_duong ?? 0;
        $tongGio = $studentStats->tong_gio ?? 0;
        $tongGiodem = $studentStats1->tong_gio_dem ?? 0;
        $tong_quang_duong_dem = $studentStats1->tong_quang_duong_dem ?? 0;

        $check = null;

        $sum_phien = $count4 + $count3 + $count2;


        if ($sum_phien >= 0) {
            $tongQuangDuong = $tongQuangDuong - $tong_quang_duong_phien;
        }
        if ($loaiKhoaHoc == 'B.01') {
            if ($tongQuangDuong >= 710) {
                $check = 'DAT';
            } else {
                $check = 'KHONG DAT'; // For distances less than 710
            }
        } else {
            // For other course types (not 'B')
            if (
                $tongQuangDuong >= 810
                && $tong_quang_duong_dem >= 120
            ) {
                $check = 'DAT';
            } else {
                $check = 'KHONG DAT'; // For distances less than 810
            }
        }
        $result['thong_ke'] = [
            'tong_quang_duong' => $studentStats->tong_quang_duong ?? 0,
            'tong_gio' => $studentStats->tong_gio ?? 0,
            'tong_gio_dem' => $studentStats1->tong_gio_dem ?? 0,
            'tong_quang_duong_dem' => $studentStats1->tong_quang_duong_dem ?? 0,
            'loai_khoa_hoc' => $loaiKhoaHoc,
            // 'so_luong_ban_ghi' => count($),
            'thieu_van_toc' => $count4,
            'phien_ngan' => $count3,
            'nhan_dien_thap' => $count2,
            'name' => $name,
            'check' => $check

        ];

        $result['dem_so_lieu'] = [
            'thieu_van_toc' => $count4,
            'phien_ngan' => $count3,
            'nhan_dien_thap' => $count2
        ];

        return $result;
    }

    public function processFile1(Request $request)
    {
        try {
            $request->validate([
                'file1' => 'required|file|max:20480|mimes:xlsx,xls,csv',
            ]);

            $file = $request->file('file1');

            if (!$file || !$file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'File1 không hợp lệ'
                ], 400);
            }

            // Xử lý file và lưu vào database
            $result = $this->processAndSaveFile1($file, 'file1');

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['data'],
                'stats' => $result['stats']
            ]);

        } catch (\Exception $e) {
            \Log::error('Process File1 Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Lỗi xử lý file1: ' . $e->getMessage()
            ], 500);
        }
    }

    public function processFile2(Request $request)
    {
        try {
            $request->validate([
                'file2' => 'required|file|max:20480|mimes:xlsx,xls,csv',
            ]);

            $file = $request->file('file2');

            if (!$file || !$file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'File2 không hợp lệ'
                ], 400);
            }



            // Xử lý file và lưu vào database
            $result = $this->processAndSaveFile2($file, 'file2');
            // dd($result);
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['data'],
                'stats' => $result['stats']
            ]);

        } catch (\Exception $e) {
            \Log::error('Process File2 Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Lỗi xử lý file2: ' . $e->getMessage()
            ], 500);
        }
    }

    private function processAndSaveFile1($file, $fileType)
    {
        try {
            // Đọc file Excel
            $excelData = $this->processExcelFile($file);

            if (empty($excelData)) {
                throw new \Exception('Không thể đọc dữ liệu từ file');
            }

            if (count($excelData) <= 4) {
                throw new \Exception('File có quá ít dòng dữ liệu (cần ít nhất 5 dòng)');
            }

            // Bỏ 4 dòng đầu
            $filteredData = array_slice($excelData, 4);
            // dd($filteredData);
            // Lưu vào database
            $saveResult = $this->saveToDatabaseFile1($filteredData);

            // Lấy dữ liệu mới nhất để hiển thị
            $latestData = $this->getLatestData();

            return [
                'message' => "{$saveResult['saved_count']} bản ghi từ {$fileType} đã được lưu thành công!",
                'data' => $latestData,
                'stats' => [
                    'saved_count' => $saveResult['saved_count'],
                    'skipped_count' => $saveResult['skipped_count'],
                    'error_count' => $saveResult['error_count']
                ]
            ];

        } catch (\Exception $e) {
            throw new \Exception('Lỗi xử lý file: ' . $e->getMessage());
        }
    }

    private function processAndSaveFile2($file, $fileType)
    {
        try {
            // Đọc file Excel
            $excelData = $this->processExcelFile($file);

            if (empty($excelData)) {
                throw new \Exception('Không thể đọc dữ liệu từ file');
            }

            if (count($excelData) <= 4) {
                throw new \Exception('File có quá ít dòng dữ liệu (cần ít nhất 5 dòng)');
            }

            // Bỏ 4 dòng đầu
            $filteredData = array_slice($excelData, 4);
            // dd($filteredData);
            // Lưu vào database
            $saveResult = $this->saveToDatabaseFile2($filteredData);

            // Lấy dữ liệu mới nhất để hiển thị
            $latestData = $this->getLatestData();

            return [
                'message' => "{$saveResult['saved_count']} bản ghi từ {$fileType} đã được lưu thành công!",
                'data' => $latestData,
                'stats' => [
                    'saved_count' => $saveResult['saved_count'],
                    'skipped_count' => $saveResult['skipped_count'],
                    'error_count' => $saveResult['error_count']
                ]
            ];

        } catch (\Exception $e) {
            throw new \Exception('Lỗi xử lý file: ' . $e->getMessage());
        }
    }

    private function processExcelFile($file)
    {
        try {
            $fileExtension = strtolower($file->getClientOriginalExtension());

            if ($fileExtension === 'xls') {
                $reader = IOFactory::createReader('Xls');
            } elseif ($fileExtension === 'xlsx') {
                $reader = IOFactory::createReader('Xlsx');
            } elseif ($fileExtension === 'csv') {
                $reader = IOFactory::createReader('Csv');
                $reader->setDelimiter(',');
                $reader->setEnclosure('"');
            } else {
                throw new \Exception("Định dạng file không được hỗ trợ: .{$fileExtension}");
            }

            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();

            return $worksheet->toArray();

        } catch (\Exception $e) {
            \Log::error('PhpSpreadsheet error: ' . $e->getMessage());
            throw new \Exception('Lỗi đọc file: ' . $e->getMessage());
        }
    }

    private function saveToDatabaseFile1($data)
    {
        $savedCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        foreach ($data as $row) {
            try {
                $maPhienHoc = $row[1] ?? null;

                // Check trùng mã phiên học
                if ($maPhienHoc && DB::table('lpt_dat_master')->where('ma_phien_hoc', $maPhienHoc)->exists()) {
                    $skippedCount++;
                    continue;
                }

                DB::table('lpt_dat_master')->insert([
                    'stt' => $this->cleanData($row[0] ?? null),
                    'ma_phien_hoc' => $this->cleanData($maPhienHoc),
                    'ti_le_nhan_dien' => $this->cleanData($row[2] ?? null),
                    'timeFrom' => $this->cleanData($row[3] ?? null),
                    'timeTo' => $this->cleanData($row[4] ?? null),
                    'thoi_gian_thuc_hanh' => $this->parseFloat($row[5] ?? null),
                    'quang_duong' => $this->parseFloat($row[6] ?? null),
                    'date_to_server' => $this->cleanData($row[7] ?? null),
                    'ma_hoc_vien' => $this->cleanData($row[8] ?? null),
                    'ten_hoc_vien' => $this->cleanData($row[9] ?? null),
                    'ma_khoa_hoc' => $this->cleanData($row[10] ?? null),
                    'ten_khoa_hoc' => $this->cleanData($row[11] ?? null),
                    'loai_khoa_hoc' => $this->cleanData($row[12] ?? null),
                    'ten_giao_vien' => $this->cleanData($row[13] ?? null),
                    'ma_giao_vien' => $this->cleanData($row[14] ?? null),
                    'bien_so_xe' => $this->cleanData($row[15] ?? null),
                    'so_GTVT' => $this->cleanData($row[16] ?? null),
                    'co_so_dao_tao' => $this->cleanData($row[17] ?? null),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $savedCount++;
            } catch (\Exception $e) {
                $errorCount++;
                \Log::error('Lỗi lưu dòng: ' . $e->getMessage());
            }
        }

        return [
            'saved_count' => $savedCount,
            'skipped_count' => $skippedCount,
            'error_count' => $errorCount
        ];
    }




    private function saveToDatabaseFile2($data)
    {
        $savedCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        foreach ($data as $row) {
            try {

                $maPhienHoc = $row[1] ?? null;

                if ($maPhienHoc && DB::table('hocvien_final')->where('ma_dang_ki', $maPhienHoc)->exists()) {
                    $skippedCount++;
                    continue;
                }

                DB::table('hocvien_final')->insert([
                    'stt' => $this->cleanData($row[0] ?? null),
                    'ma_dang_ki' => $this->cleanData($row[1] ?? null),
                    'khoa' => $this->cleanData($row[2] ?? null),
                    'ho_va_ten' => $this->cleanData($row[3] ?? null),
                    'ngaysinh' => $this->cleanData($row[4] ?? null),
                    'gioi_tinh' => $this->parseFloat($row[5] ?? null),
                    'quoc_tich' => $this->parseFloat($row[6] ?? null),
                    'CCCD' => $this->cleanData($row[7] ?? null),
                    'dia_chi_thuong_tru' => $this->cleanData($row[8] ?? null),
                    'ngay_nhan_hs' => $this->cleanData($row[10] ?? null),
                    'giao_vien' => $this->cleanData($row[11] ?? null),
                    'xe_B2' => $this->cleanData($row[12] ?? null),
                    'xe_B1' => $this->cleanData($row[13] ?? null)
                ]);

                $savedCount++;
            } catch (\Exception $e) {
                $errorCount++;
                \Log::error('Lỗi lưu dòng: ' . $e->getMessage());
            }
        }

        return [
            'saved_count' => $savedCount,
            'skipped_count' => $skippedCount,
            'error_count' => $errorCount
        ];
    }
    private function getLatestData()
    {
        $query = DB::table('lpt_dat_master')
            ->select([
                'stt',
                'ma_phien_hoc',
                'ti_le_nhan_dien',
                'timeFrom',
                'timeTo',
                'thoi_gian_thuc_hanh',
                'quang_duong',
                'date_to_server',
                'ma_hoc_vien',
                'ten_hoc_vien',
                'ma_khoa_hoc',
                'ten_khoa_hoc',
                'loai_khoa_hoc',
                'ten_giao_vien',
                'ma_giao_vien',
                'bien_so_xe'
            ])
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get()
            ->map(function ($item) {
                $timeFrom = $this->parseTimeForDisplay($item->timeFrom ?? '');
                $timeTo = $this->parseTimeForDisplay($item->timeTo ?? '');

                $item->ngay_bat_dau = $timeFrom['ngay'];
                $item->gio_bat_dau = $timeFrom['gio'];
                $item->ngay_ket_thuc = $timeTo['ngay'];
                $item->gio_ket_thuc = $timeTo['gio'];

                return $item;
            });

        return $query;
    }

    private function parseTimeForDisplay($timeString)
    {
        $timeString = trim($timeString);

        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})\s+(\d{2}:\d{2}:\d{2})$/', $timeString, $matches)) {
            return [
                'ngay' => $matches[1] . '/' . $matches[2] . '/' . $matches[3],
                'gio' => $matches[4]
            ];
        }

        $parts = explode(' ', $timeString);
        if (count($parts) >= 2) {
            return [
                'ngay' => $parts[0],
                'gio' => $parts[1]
            ];
        }

        return ['ngay' => $timeString, 'gio' => ''];
    }

    private function parseFloat($value)
    {
        if (empty($value)) {
            return null;
        }

        $value = str_replace(',', '.', $this->cleanData($value));
        return is_numeric($value) ? floatval($value) : null;
    }

    private function cleanData($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return trim($value);
    }
}