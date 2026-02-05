<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Carbon\Carbon;

class ThiSinhImport implements ToCollection, WithStartRow
{
    public $data;

    public function __construct()
    {
        $this->data = [
            'trung_tam' => 'TRUNG TÂM GDNN & SHLX LẬP PHƯƠNG THÀNH',
            'thong_tin_ky_thi' => [
                'ngay_thi' => '',
                'khoa_thi' => '',
                'tong_so' => 0,
                'so_dat' => 0,
                'so_truot' => 0,
                'khong_thi' => 0,
            ],
            'danh_sach_thi_sinh' => []
        ];
    }

    public function startRow(): int
    {
        return 1; // Bắt đầu từ dòng đầu tiên để đọc thông tin kỳ thi
    }

    public function collection(Collection $rows)
    {
        // Xử lý thông tin kỳ thi từ các dòng đầu
        $this->processThongTinKyThi($rows);
        
        // Xử lý danh sách thí sinh từ dòng 5 trở đi
        $this->processDanhSachThiSinh($rows);
        
        // Thống kê kết quả
        $this->thongKeKetQua();
    }

    private function processThongTinKyThi(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            // Tìm dòng có chứa "Ngày thi:"
            if (isset($row[0]) && str_contains($row[0], 'Ngày thi:')) {
                $this->data['thong_tin_ky_thi']['ngay_thi'] = trim(str_replace('Ngày thi:', '', $row[0]));
            }
            
            // Tìm dòng có chứa "Khoa thi:"
            if (isset($row[0]) && str_contains($row[0], 'Khoa thi:')) {
                $this->data['thong_tin_ky_thi']['khoa_thi'] = $row[1] ?? '';
                
                // Lấy các thông tin thống kê
                if (isset($row[2]) && str_contains($row[2], 'Tổng số:')) {
                    $this->data['thong_tin_ky_thi']['tong_so'] = intval(str_replace('Tổng số:', '', $row[2]));
                }
                if (isset($row[3]) && str_contains($row[3], 'Số đạt:')) {
                    $this->data['thong_tin_ky_thi']['so_dat'] = intval(str_replace('Số đạt:', '', $row[3]));
                }
                if (isset($row[4]) && str_contains($row[4], 'Số trượt:')) {
                    $this->data['thong_tin_ky_thi']['so_truot'] = intval(str_replace('Số trượt:', '', $row[4]));
                }
            }
            
            // Tìm dòng có chứa "Không thi:"
            if (isset($row[0]) && str_contains($row[0], 'Không thi:')) {
                $this->data['thong_tin_ky_thi']['khong_thi'] = intval(str_replace('Không thi:', '', $row[0]));
            }
            
            // Dừng khi gặp tiêu đề bảng
            if (isset($row[0]) && $row[0] == 'STT') {
                break;
            }
        }
    }

    private function processDanhSachThiSinh(Collection $rows)
    {
        $startProcessing = false;
        
        foreach ($rows as $row) {
            // Bắt đầu xử lý khi gặp dòng STT
            if (isset($row[0]) && $row[0] == 'STT') {
                $startProcessing = true;
                continue;
            }
            
            if ($startProcessing && !empty($row[0]) && is_numeric($row[0])) {
                $this->data['danh_sach_thi_sinh'][] = [
                    'stt' => intval($row[0]),
                    'sbd' => intval($row[1]),
                    'ho_ten' => $row[2] ?? '',
                    'so_cmt' => $row[3] ?? '',
                    'ngay_sinh' => $this->parseDate($row[4]),
                    'noi_cu_tru' => $row[5] ?? '',
                    'ket_qua' => $row[6] ?? '',
                    'ghi_chu' => $row[7] ?? '',
                ];
            }
        }
    }

    private function thongKeKetQua()
    {
        // Thống kê lại từ danh sách thí sinh
        $this->data['thong_tin_ky_thi']['tong_so'] = count($this->data['danh_sach_thi_sinh']);
        $this->data['thong_tin_ky_thi']['so_dat'] = count(array_filter($this->data['danh_sach_thi_sinh'], fn($ts) => $ts['ket_qua'] == 'Đạt'));
        $this->data['thong_tin_ky_thi']['so_truot'] = count(array_filter($this->data['danh_sach_thi_sinh'], fn($ts) => $ts['ket_qua'] == 'Không đạt' || $ts['ket_qua'] == 'Trượt'));
        $this->data['thong_tin_ky_thi']['khong_thi'] = count(array_filter($this->data['danh_sach_thi_sinh'], fn($ts) => $ts['ket_qua'] == 'Vắng'));
    }

    private function parseDate($date)
    {
        try {
            if (is_numeric($date)) {
                return Carbon::createFromDate(1900, 1, 1)->addDays($date - 2)->format('d/m/Y');
            }
            
            if ($date instanceof \DateTime) {
                return $date->format('d/m/Y');
            }
            
            return $date ?: '';
        } catch (\Exception $e) {
            return $date ?: '';
        }
    }

    public function getData()
    {
        return $this->data;
    }
} 