<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CabinController extends Controller
{
    /**
     * Hiển thị form upload DAT
     */
public function showUploadForm()
{
    // Lấy kết quả từ session nếu có
    $uploadResult = session('upload_result');
    $recentRecords = [];
    
    if ($uploadResult && $uploadResult['success']) {
        // Lấy các bản ghi gần đây từ database - SỬA Ở ĐÂY
        $recentRecords = DB::table('lpt_cabin_master')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->toArray(); // Chuyển thành array
    }
    
    return view('cabin.upload', compact('uploadResult', 'recentRecords'));
}

    /**
     * Xử lý upload file DAT
     */
    public function uploadDat(Request $request)
    {
        // Validate file upload
        $request->validate([
            'cabin' => 'required|file|mimes:dat,txt|max:10240' // 10MB max
        ]);

        try {
            // Xử lý upload file
            if ($request->hasFile('cabin')) {
                $file = $request->file('cabin');
                $filename = time() . '_' . $file->getClientOriginalName();
                
                // Lưu file
                $filePath = $file->storeAs('cabin', $filename, 'local');
                
                // TODO: Xử lý đọc và parse file DAT ở đây
                
                return redirect()->route('cabin.upload')
                    ->with('success', 'File DAT đã được upload thành công!');
            }
            
        } catch (\Exception $e) {
            return redirect()->route('cabin.upload')
                ->with('error', 'Lỗi khi upload file: ' . $e->getMessage());
        }

        return redirect()->route('cabin.upload')
            ->with('error', 'Có lỗi xảy ra khi upload file.');
    }

    /**
     * Xử lý file Excel từ cabin
     */
    public function processFile1(Request $request)
    {
        try {
            // Validate file
            $request->validate([
                'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
                'data_type' => 'required|in:students,scores,courses'
            ]);

            $file = $request->file('excel_file');
            $dataType = $request->input('data_type');
            $updateExisting = $request->has('update_existing');
            $skipErrors = $request->has('skip_errors');

            // Xử lý file Excel trực tiếp từ file upload
            $result = $this->processExcelFile($file, $dataType, $updateExisting, $skipErrors);

            // Lưu vào database nếu thành công
            if ($result['success']) {
                $savedCount = $this->saveToCabinMaster($result['data'], $dataType);
                $result['saved_count'] = $savedCount;
            }

            // Lưu kết quả vào session để hiển thị ở view
            session(['upload_result' => $result]);

            // Trả về kết quả JSON
            return response()->json([
                'success' => $result['success'],
                'message' => $result['success'] ? 'Xử lý file thành công!' : 'Lỗi khi xử lý file',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            $errorResult = [
                'success' => false,
                'error' => $e->getMessage(),
                'data' => []
            ];
            
            session(['upload_result' => $errorResult]);
            
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi xử lý file: ' . $e->getMessage(),
                'data' => $errorResult
            ], 500);
        }
    }

    /**
     * Hàm xử lý file Excel - chỉ đọc và trả về mảng
     */
    private function processExcelFile($file, $dataType, $updateExisting, $skipErrors)
    {
        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            
            $data = [];
            
            // Bắt đầu đọc từ dòng 13
            for ($row = 13; $row <= $worksheet->getHighestRow(); $row++) {
                $rowData = [];
                
                // Đọc 10 cột đầu tiên
                for ($col = 1; $col <= 10; $col++) {
                    $cellCoordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row;
                    $cellValue = $worksheet->getCell($cellCoordinate)->getCalculatedValue();
                    $rowData[] = $cellValue;
                }
                
                // Chỉ thêm nếu dòng không rỗng
                if (!$this->isEmptyRow($rowData)) {
                    $data[] = [
                        'row_number' => $row,
                        'data' => $rowData
                    ];
                }
            }
            
            return [
                'success' => true,
                'total_rows' => count($data),
                'data' => $data,
                'data_type' => $dataType,
                'file_info' => [
                    'file_name' => $file->getClientOriginalName(),
                    'total_worksheet_rows' => $worksheet->getHighestRow()
                ]
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'data' => []
            ];
        }
    }

    /**
     * Lưu dữ liệu vào bảng lpt_cabin_master
     */
    private function saveToCabinMaster($data, $dataType)
    {
        $savedCount = 0;
        
        try {
            DB::beginTransaction();
            
            foreach ($data as $row) {
                $rowData = $row['data'];
                
                // Xác định cấu trúc dữ liệu dựa trên dataType
                $recordData = $this->mapRowData($rowData, $dataType, $row['row_number']);
                
                if ($recordData) {
                    // Thêm thông tin metadata
                    $recordData['import_batch'] = 'batch_' . time();
                    $recordData['data_type'] = $dataType;
                    $recordData['source_row'] = $row['row_number'];
                    $recordData['created_at'] = now();
                    $recordData['updated_at'] = now();
                    
                    // Lưu vào database
                    DB::table('lpt_cabin_master')->insert($recordData);
                    $savedCount++;
                }
            }
            
            DB::commit();
            return $savedCount;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception("Lỗi khi lưu vào database: " . $e->getMessage());
        }
    }

    /**
     * Ánh xạ dữ liệu từ row sang cấu trúc bảng lpt_cabin_master
     */
    private function mapRowData($rowData, $dataType, $rowNumber)
    {
        // Giả sử cấu trúc bảng lpt_cabin_master có các trường cơ bản
        // Bạn có thể điều chỉnh mapping này theo cấu trúc thực tế của bảng
        
        switch ($dataType) {
            case 'students':
                // Giả sử: [0]Mã HV, [1]Họ tên, [2]Email, [3]Điện thoại, [4]Lớp, [5]Địa chỉ
                return [
                    'student_code' => $rowData[0] ?? null,
                    'full_name' => $rowData[1] ?? null,
                    'email' => $rowData[2] ?? null,
                    'phone' => $rowData[3] ?? null,
                    'class' => $rowData[4] ?? null,
                    'address' => $rowData[5] ?? null,
                    'note' => 'Import từ Excel - Dòng ' . $rowNumber,
                ];
                
            case 'scores':
                // Giả sử: [0]Mã HV, [1]Môn học, [2]Điểm, [3]Ngày thi, [4]Loại điểm
                return [
                    'student_code' => $rowData[0] ?? null,
                    'subject' => $rowData[1] ?? null,
                    'score' => $rowData[2] ?? null,
                    'exam_date' => $this->parseDate($rowData[3] ?? null),
                    'score_type' => $rowData[4] ?? 'THI_THU',
                    'note' => 'Import điểm từ Excel - Dòng ' . $rowNumber,
                ];
                
            case 'courses':
                // Giả sử: [0]Mã khóa, [1]Tên khóa, [2]Ngày bắt đầu, [3]Ngày kết thúc
                return [
                    'course_code' => $rowData[0] ?? null,
                    'course_name' => $rowData[1] ?? null,
                    'start_date' => $this->parseDate($rowData[2] ?? null),
                    'end_date' => $this->parseDate($rowData[3] ?? null),
                    'note' => 'Import khóa học từ Excel - Dòng ' . $rowNumber,
                ];
                
            default:
                return null;
        }
    }

    /**
     * Parse ngày từ nhiều định dạng
     */
    private function parseDate($dateString)
    {
        if (empty($dateString)) {
            return null;
        }
        
        try {
            // Thử parse từ các định dạng phổ biến
            if (is_numeric($dateString)) {
                // Nếu là số (Excel date serial)
                return \Carbon\Carbon::createFromTimestamp((($dateString - 25569) * 86400));
            } else {
                // Thử từ các định dạng string
                return \Carbon\Carbon::createFromFormat('d/m/Y', $dateString) ?:
                       \Carbon\Carbon::createFromFormat('Y-m-d', $dateString) ?:
                       \Carbon\Carbon::parse($dateString);
            }
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Kiểm tra dòng rỗng
     */
    private function isEmptyRow($rowData)
    {
        foreach ($rowData as $cell) {
            if ($cell !== null && trim($cell) !== '') {
                return false;
            }
        }
        return true;
    }

    /**
     * Xóa kết quả upload từ session
     */
    public function clearUploadResult()
    {
        session()->forget('upload_result');
        return redirect()->route('cabin.upload')
            ->with('success', 'Đã xóa kết quả upload.');
    }
}