<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ExcelUploadController extends Controller
{
    private $file1Columns = [4, 6, 10, 16, 19, 30, 34, 37]; // 2,5,7,11,17,20,31,35,38 (trừ 1 vì index từ 0)

    private $file1Columns2 = [4, 7, 8, 9];

    public function showForm(Request $request)
    {
        // Lấy dữ liệu từ session
        $dls01 = session('dls01', []);
        $dls02 = session('dls02', []);
        $xmlData = session('xmlData', []);

        $targetValue = session('targetValue');
        $headers01 = session('headers01', []);
        $headers02 = session('headers02', []);

        // Lấy filter từ request
        $filter01 = $request->get('filter01', '');
        $filter_ngaythi = $request->get('filter_ngaythi');
        $filter_ketqua = $request->get('filter_ketqua');

        // Xây dựng query với tất cả filter
        $query = DB::table('tracuukhoathi');

        // Áp dụng tất cả filter cùng lúc
        if (! empty($filter_ketqua)) {
            $query->where('note', $filter_ketqua);
        }

        if (! empty($filter01)) {
            $query->where('name', 'LIKE', "%{$filter01}%");
        }

        if (! empty($filter_ngaythi)) {
            $filter_ngaythi = trim((string) $filter_ngaythi);
            $searchDate = \Carbon\Carbon::createFromFormat('Y-m-d', $filter_ngaythi)->format('Y-m-d');
            $query->whereDate('updated_at', $searchDate);
        }

        $joinedData1 = $query->get()->toArray();

        // Chuyển đổi sang array
        $joinedDataArray = array_map(function ($item) {
            return (array) $item;
        }, $joinedData1);

        // Phần xử lý dls01 và dls02 giữ nguyên...
        $filteredDls01 = $dls01;
        $filteredDls02 = $dls02;

        foreach ($filteredDls02 as &$row) {
            if (isset($row[9]) && is_numeric($row[9])) {
                $score = (float) $row[9];
                if ($score >= 80) {
                    $row[10] = 'đạt';
                } else {
                    $row[10] = 'trượt';
                }
            } else {
                $row[10] = '';
            }
        }
// dd($filteredDls01);
        // Join dữ liệu (giữ nguyên)
        $joinedData = [];
        $dls02Map = [];

        foreach ($filteredDls02 as $row) {
            if (isset($row[5])) {
                $dls02Map[$row[5]] = $row;
            }
        }

        foreach ($filteredDls01 as $row01) {
            if (isset($row01[7])) {
                $key = $row01[7];
                if (isset($dls02Map[$key])) {
                    $row02 = $dls02Map[$key];
                    $joinedRow = $row01;
                    $joinedRow[] = isset($row02[9]) ? $row02[9] : '';
                    $joinedRow[] = isset($row02[10]) ? $row02[10] : '';
                    $joinedData[] = $joinedRow;
                } else {
                    $joinedRow = $row01;
                    $joinedRow[] = '';
                    $joinedRow[] = '';
                    $joinedData[] = $joinedRow;
                }
            }
        }

        $joinedHeaders = array_merge(
            $headers01,
            ['Điểm', 'Kết quả']
        );

        foreach ($joinedData as &$row) {
            $col35 = strtolower(trim($row[35] ?? ''));
            $col40 = strtolower(trim($row[40] ?? ''));

            if ($col35 === 'Đạt' && $col40 === 'đạt') {
                $row[] = 'Đạt';
            } else {
                $row[] = 'Không đạt';
            }
        }

        $joinedData = array_filter($joinedData, function ($row) {
            return ($row[5] ?? '') !== 'SBD';
        });
        // dd($joinedData);

        $joinedData = array_values($joinedData);
        // dd($joinedData);
        $this->saveToDatabase($joinedData);
        $thongKe = $this->demSoLuongDatTruot($joinedData1);

        return view('excel-upload', [
            'dls01' => $filteredDls01,
            'dls02' => $filteredDls02,
            'headers01' => $headers01,
            'headers02' => $headers02,
            'original_dls01' => $dls01,
            'original_dls02' => $dls02,
            'selected_columns' => $this->file1Columns,
            'filter01' => $filter01,
            'joined_data' => $joinedData,
            'joined_headers' => $joinedHeaders,
            'thong_ke' => $thongKe,
            'joined_data1' => $joinedData1,
            'filter_ngaythi' => $filter_ngaythi,
        ]);
    }

    private function processXmlFile($file, $fileName)
    {
        try {
            // Lấy nội dung file XML
            $xmlContent = file_get_contents($file->getRealPath());

            // Parse XML
            $xml = simplexml_load_string($xmlContent);

            if ($xml === false) {
                return [
                    'error' => 'Không thể parse file XML',
                    'file_name' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                    'upload_name' => $fileName,
                ];
            }

            // Chuyển đổi sang array
            $json = json_encode($xml);
            $data = json_decode($json, true);

            // Trích xuất tất cả dữ liệu từ XML
            $extractedData = $this->extractAllXmlData($data);

            return [
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'upload_name' => $fileName,
                'original_data' => $data,
                'extracted_data' => $extractedData,
                'raw_xml' => $xmlContent,
                'success' => true,
            ];

        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'upload_name' => $fileName,
            ];
        }
    }

    private function extractAllXmlData($xmlData)
    {
        $result = [];

        // Duyệt đệ quy qua toàn bộ cấu trúc XML
        $this->flattenXmlData($xmlData, $result, '');

        return $result;
    }

    private function flattenXmlData($data, &$result, $path)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $currentPath = $path ? $path.'.'.$key : $key;

                if (is_array($value)) {
                    // Nếu là mảng, tiếp tục đệ quy
                    $this->flattenXmlData($value, $result, $currentPath);
                } else {
                    // Nếu là giá trị, thêm vào kết quả
                    $result[] = [
                        'path' => $currentPath,
                        'key' => $key,
                        'value' => $value,
                        'data_type' => gettype($value),
                    ];
                }
            }
        } else {
            // Trường hợp dữ liệu không phải mảng
            $result[] = [
                'path' => $path,
                'key' => 'root_value',
                'value' => $data,
                'data_type' => gettype($data),
            ];
        }
    }

    /**
     * Áp dụng filter linh hoạt - thử các trường ngày tháng khác nhau
     */

    /**
     * Áp dụng filter theo updated_at cho dữ liệu dạng object/associative array
     */

    /**
     * Chuyển đổi ngày tháng sang định dạng MySQL (YYYY-MM-DD)
     */
    private function formatDateToDMY($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        try {
            // Nếu đã là định dạng dd/mm/yyyy
            if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $dateString)) {
                return $dateString;
            }

            return \Carbon\Carbon::parse($dateString)->format('d/m/Y');

        } catch (\Exception $e) {
            \Log::warning("Không thể chuyển đổi ngày tháng: $dateString");

            return null;
        }
    }

    /**
     * Chuyển đổi ngày tháng sang định dạng DD/MM/YYYY
     */
    private function formatToDMY($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        $dateString = trim($dateString);

        try {
            // Nếu đã là định dạng DD/MM/YYYY
            if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $dateString)) {
                // Đảm bảo đủ 2 chữ số cho ngày và tháng
                $parts = explode('/', $dateString);
                $day = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
                $month = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
                $year = $parts[2];

                return "{$day}/{$month}/{$year}";
            }

            // Nếu là YYYY-MM-DD
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
                $parts = explode('-', $dateString);
                $year = $parts[0];
                $month = $parts[1];
                $day = $parts[2];

                return "{$day}/{$month}/{$year}";
            }

            // Parse với Carbon
            return \Carbon\Carbon::parse($dateString)->format('d/m/Y');

        } catch (\Exception $e) {
            \Log::warning("Không thể chuyển đổi ngày tháng: $dateString");

            return $dateString; // Trả về nguyên bản nếu không parse được
        }
    }

    /**
     * Đảm bảo định dạng DD/MM/YYYY
     */
    private function ensureDMYFormat($dateString)
    {
        $dateString = trim($dateString);

        // Kiểm tra nếu đã đúng định dạng DD/MM/YYYY
        if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $dateString)) {
            $parts = explode('/', $dateString);
            $day = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
            $month = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
            $year = $parts[2];

            return "{$day}/{$month}/{$year}";
        }

        return $this->formatToDMY($dateString);
    }

    private function readFirst22Rows($file)
    {
        if (! $file || ! method_exists($file, 'getPathname')) {
            return [];
        }

        try {
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Lấy 22 dòng đầu (hoặc ít hơn nếu file không đủ 22 dòng)
            return array_slice($rows, 0, 22);
        } catch (\Exception $e) {
            \Log::error('Lỗi đọc 22 dòng đầu: '.$e->getMessage());

            return [];
        }
    }

    private function demSoLuongDatTruot($joinedData1)
    {
        $thongKe = [
            'tong_so' => 0,
            'dat' => 0,
            'truot' => 0,
            'ty_le_dat' => 0,
        ];

        foreach ($joinedData1 as $row) {
            $thongKe['tong_so']++;

            // Chuyển đổi row thành array nếu là object
            $rowArray = (array) $row;

            // Lấy giá trị từ các cột bằng tên
            $lt_result = isset($rowArray['lt_result']) ? strtolower(trim($rowArray['lt_result'])) : '';
            $note_lt = isset($rowArray['note_lt']) ? strtolower(trim($rowArray['note_lt'])) : '';

            // Kiểm tra nếu cả 2 cột đều là "đạt"
            if ($lt_result === 'Đạt' && $note_lt === 'đạt') {
                $thongKe['dat']++;
            } else {
                $thongKe['truot']++;
            }
        }

        // Tính tỷ lệ đạt
        if ($thongKe['tong_so'] > 0) {
            $thongKe['ty_le_dat'] = round(($thongKe['dat'] / $thongKe['tong_so']) * 100, 2);
        }

        return $thongKe;
    }

    private function saveToDatabase($joinedData)
    {
        try {
            $insertedCount = 0;
            $skippedCount = 0;
            $targetValue = session('targetValue');
            $ngaythi = session('ngaythi');

            foreach ($joinedData as $row) {
                $name = $row[7] ?? null;
                $cccd = $row[11] ?? null;
                $stt = $row[5] ?? null;

                // Kiểm tra nếu thiếu dữ liệu bắt buộc
                if (empty($name) || empty($cccd) || empty($ngaythi)) {
                    $skippedCount++;

                    continue;
                }

                // Kiểm tra trùng theo 3 điều kiện: name, cccd, ngaythi
                $existingRecord = DB::table('tracuukhoathi')
                    ->where('name', $name)
                    ->where('cccd', $cccd)  // SỬA: bỏ "operator:"
                    ->where('khoahoc', $targetValue)  // SỬA: kiểm tra theo ngaythi thay vì khoahoc
                    ->first();

                if ($existingRecord) {
                    // Bản ghi đã tồn tại với cả 3 điều kiện trùng
                    \Log::info("Bản ghi đã tồn tại - Name: $name, CCCD: $cccd, Ngày thi: $ngaythi");
                    $skippedCount++;

                    continue;
                }

                // Nếu không trùng cả 3, thêm mới
                DB::table('tracuukhoathi')->insert([
                    'STT' => $stt,
                    'cccd' => $cccd,
                    'created_at' => now(),
                    'dob' => $row[17] ?? null,
                    'hinh_result' => $row[38] ?? 0,
                    'lt_result' => $row[35] ?? null,
                    'name' => $name,
                    'note' => $row[41] ?? null,
                    'note_lt' => $row[40] ?? null,
                    'place' => $row[20] ?? null,
                    'score' => $row[39] ?? null,
                    'type' => $row[31] ?? null,
                    'updated_at' => $ngaythi,
                    'khoahoc' => $targetValue,
                ]);

                $insertedCount++;  // SỬA: đếm bên trong vòng lặp
            }

            $message = "Kết quả: Thêm mới $insertedCount dòng, Bỏ qua: $skippedCount dòng trùng";
            \Log::info($message);
            session()->flash('success', $message);

        } catch (\Exception $e) {
            \Log::error('Lỗi khi lưu dữ liệu vào database: '.$e->getMessage());
            session()->flash('error', 'Lỗi khi lưu dữ liệu: '.$e->getMessage());
        }
    }

    public function process(Request $request)
    {
        $request->validate([
            'file1' => 'sometimes|file|mimes:xlsx,xls,csv|max:10240',
            'file2' => 'sometimes|file|mimes:xlsx,xls,csv|max:10240',
            'xml_file1' => 'sometimes|file|mimes:xml|max:10240', // Thêm validation cho XML
        ]);

        try {
            
         $hasFile1 = $request->hasFile('file1') && $request->file('file1')->isValid();
        $hasFile2 = $request->hasFile('file2') && $request->file('file2')->isValid();
        $hasXmlFile = $request->hasFile('xml_file1') && $request->file('xml_file1')->isValid();
  if (!$hasFile1 && !$hasFile2 && !$hasXmlFile) {
            throw new \Exception('Vui lòng chọn ít nhất một file để upload');
        }

         $file1Data = [];
        $file2Data = [];
        $xmlData = [];
        $targetValue = null;
        $ngaythi = null;

  if ($hasFile1) {
            $file1 = $request->file('file1');
            $file1Data = $this->processFile1($file1, 22);
        }
   if ($hasFile2) {
            $file2 = $request->file('file2');
            $file2Data = $this->processFile($file2, 22);
            $file2DatareadMa = $this->processFile($file2, 1);
            
            // Lấy thông tin ngày thi và target value
            $ngaythi = $file2DatareadMa['data'][4][6] ?? null;
            if ($ngaythi) {
                $ngaythi = $this->formatNgaythi($ngaythi);
            }
            $targetValue = $file2DatareadMa['data'][3][6] ?? null;
        }

    if ($hasXmlFile) {
            $xmlFile1 = $request->file('xml_file1');
            $xmlData = $this->processXmlFile($xmlFile1, $xmlFile1->getClientOriginalName());
        }



            $sessionData = [
            'file_names' => [],
            'targetValue' => $targetValue,
            'ngaythi' => $ngaythi,
        ];

        
        if ($hasFile1 && !empty($file1Data['data'])) {
            $sessionData['dls01'] = $file1Data['data'];
            $sessionData['headers01'] = $file1Data['headers'];
            $sessionData['original_columns_01'] = $file1Data['original_columns'];
            $sessionData['file_names']['file1'] = $request->file('file1')->getClientOriginalName();
        }

        if ($hasFile2 && !empty($file2Data['data'])) {
            $sessionData['dls02'] = $file2Data['data'];
            $sessionData['headers02'] = $file2Data['headers'];
            $sessionData['original_columns_02'] = $file2Data['original_columns'];
            $sessionData['file_names']['file2'] = $request->file('file2')->getClientOriginalName();
        }

        if ($hasXmlFile && !empty($xmlData)) {
            $sessionData['xmlData'] = $xmlData;
            $sessionData['file_names']['xml_file1'] = $request->file('xml_file1')->getClientOriginalName();
        }
        session($sessionData);



            $file1 = $request->file('file1');
            $file2 = $request->file('file2');
            $xmlFile1 = $request->file('xml_file1'); // Lấy file XML
  
            // Kiểm tra tính hợp lệ của file
            if (! $file1->isValid() || ! $file2->isValid()) {
                throw new \Exception('File upload không hợp lệ');
            }

            $file2First22Rows = $this->readFirst22Rows($file2);

            $file1Data = $this->processFile1($file1, 22);
            if ($xmlFile1 !== null) {
            $xmlData = $this->processXmlFile($xmlFile1, 2);
} 




            // Xử lý file 2 -> dls02 (từ dòng 25, lấy tất cả cột có dữ liệu)
            $file2Data = $this->processFile($file2, 22);
            $file2DatareadMa = $this->processFile($file2, 1);
            $fullTextContent = '';
            // dd(vars: $xmlFile1);
dd($xmlData);
            // Thêm toàn bộ dữ liệu
            if (! empty($file2DatareadMa[' dữ liệu '])) {
                $fullTextContent .= '=== TOÀN BỘ DỮ LIỆU ('.count($file2DatareadMa[' dữ liêu ']).' dòng) ==='.PHP_EOL;

                foreach ($file2DatareadMa[' dữ liệu '] as $index => $row) {
                    $fullTextContent .= 'Dòng '.($index + 1).': '.implode(' | ', $row).PHP_EOL;
                }
            }

            $ngaythi = $file2DatareadMa['data'][4][6] ?? null;
            if ($ngaythi) {
                $ngaythi = $this->formatNgaythi($ngaythi);
            }
            $targetValue = $file2DatareadMa['data'][3][6] ?? null;
// dd($file1Data['data']);
            session([
                'dls01' => $file1Data['data'],
                'dls02' => $file2Data['data'],
                'headers01' => $file1Data['headers'],
                'headers02' => $file2Data['headers'],
                'file_names' => [
                    'file1' => $file1->getClientOriginalName(),
                    'file2' => $file2->getClientOriginalName(),
                ],
                'original_columns_01' => $file1Data['original_columns'],
                'original_columns_02' => $file2Data['original_columns'],
                'targetValue' => $targetValue,
                'ngaythi' => $ngaythi,
                                'xmlData' => $xmlData,


            ]);

            $message = 'Upload thành công!';

            return redirect()->route('excel.upload.form')
                ->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Lỗi xử lý file: '.$e->getMessage());

            return redirect()->route('excel.upload.form')
                ->with('error', 'Lỗi xử lý file: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Xử lý kết quả thi - tìm từ "đạt" và xác định ai đạt/trượt
     */

    /**
     * Phương thức đọc mã khóa học nâng cao - tìm kiếm toàn diện
     */
    private function formatNgaythi($ngaythi)
    {
        if (empty($ngaythi)) {
            return null;
        }

        try {
            // Giả sử định dạng là dd/mm/yyyy (phổ biến ở Việt Nam)
            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $ngaythi, $matches)) {
                $day = $matches[1];
                $month = $matches[2];
                $year = $matches[3];

                // Đảm bảo đủ 2 chữ số cho ngày và tháng
                $day = str_pad($day, 2, '0', STR_PAD_LEFT);
                $month = str_pad($month, 2, '0', STR_PAD_LEFT);

                return "{$year}-{$month}-{$day}";
            }

            return $ngaythi; // Trả về giá trị gốc nếu không khớp

        } catch (\Exception $e) {
            \Log::warning("Không thể format ngaythi: $ngaythi");

            return $ngaythi;
        }
    }

    private function processExamResults($data)
    {
        $processedData = [];
        $foundAchievement = false;

        foreach ($data as $row) {
            $processedRow = [];
            $hasAchievement = false;
            $isBeforeAchievement = false;

            foreach ($row as $key => $value) {
                $cellValue = strtolower(trim($value ?? ''));

                // Kiểm tra nếu ô chứa từ "đạt"
                if (strpos($cellValue, 'đạt') !== false) {
                    $foundAchievement = true;
                    $hasAchievement = true;
                    $processedRow[$key] = [
                        'value' => $value,
                        'status' => 'achievement', // Ô chứa từ "đạt"
                        'color' => 'achievement-cell',
                    ];
                } else {
                    // Nếu chưa tìm thấy từ "đạt" trong file
                    if (! $foundAchievement) {
                        $processedRow[$key] = [
                            'value' => $value,
                            'status' => 'before_achievement', // Trước từ "đạt" → trượt
                            'color' => 'failed-cell',
                        ];
                    } else {
                        $processedRow[$key] = [
                            'value' => $value,
                            'status' => 'after_achievement', // Sau từ "đạt" → đạt
                            'color' => 'passed-cell',
                        ];
                    }
                }
            }

            // Nếu dòng này có từ "đạt", đánh dấu đã tìm thấy
            if ($hasAchievement) {
                $foundAchievement = true;
            }

            $processedData[] = $processedRow;
        }

        return $processedData;
    }

    /**
     * Xử lý file 1 - chỉ lấy các cột được chọn
     */
    private function processFile1($file, $startRow = 25)
    {
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $data = [];
        $headers = [];
        $originalColumns = count($rows[0] ?? []);

        foreach ($rows as $index => $row) {
            // Bỏ qua các dòng trước startRow
            if ($index < $startRow - 1) {
                continue;
            }

            // Làm sạch dữ liệu - FIX: Không tự động chuyển đổi ngày tháng
            $cleanedRow = array_map(function ($cell) {
                if ($cell === null) {
                    return '';
                }

                // CHỈ chuyển đổi ngày tháng nếu cell thực sự là ngày tháng Excel
                // và có định dạng date trong Excel
                if (is_numeric($cell) && $cell > 25569) {
                    // Kiểm tra xem cell có được định dạng là date trong Excel không
                    try {
                        // Thử chuyển đổi nhưng chỉ giữ lại nếu thực sự là ngày hợp lệ
                        $date = Date::excelToDateTimeObject($cell);
                        // Chỉ trả về định dạng ngày nếu năm hợp lý (không quá xa hiện tại)
                        $currentYear = date('Y');
                        $cellYear = $date->format('Y');
                        if ($cellYear >= 1900 && $cellYear <= $currentYear + 10) {
                            return $date->format('d/m/Y');
                        }
                    } catch (\Exception $e) {
                        // Nếu có lỗi, giữ nguyên giá trị
                    }
                }

                // Với các số khác, giữ nguyên dạng string để bảo toàn định dạng
                if (is_numeric($cell)) {
                    return (string) $cell;
                }

                return is_string($cell) ? trim($cell) : (string) $cell;
            }, $row);

            // Lấy headers từ dòng đầu tiên sau startRow
            if ($index === $startRow - 1) {
                // Chỉ lấy headers từ các cột được chọn
                $headers = $this->generateSelectedHeaders($this->file1Columns);

                continue;
            }

            // Bỏ qua dòng trống hoàn toàn
            if (empty(array_filter($cleanedRow, function ($value) {
                return $value !== '' && $value !== null && $value !== ' ';
            }))) {
                continue;
            }

            // Chỉ lấy dữ liệu từ các cột được chọn
            $selectedRow = [];
            foreach ($this->file1Columns as $newIndex => $originalIndex) {
                $value = $cleanedRow[$originalIndex] ?? '';
                $selectedRow[$headers[$newIndex]] = $value;
            }

            // Chỉ thêm dòng nếu có ít nhất 1 giá trị không rỗng
            if (! empty(array_filter($selectedRow))) {
                $data[] = $selectedRow;
            }
        }

        return [
            'data' => $data,
            'headers' => $headers,
            'start_row' => $startRow,
            'original_columns' => $originalColumns,
            'selected_columns' => count($headers),
        ];
    }

    /**
     * Xử lý file 2 - lấy tất cả cột có dữ liệu
     */
    private function processFile($file, $startRow = 25)
    {
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $data = [];
        $headers = [];
        $allColumnData = [];
        $originalColumns = count($rows[0] ?? []);

        foreach ($rows as $index => $row) {
            // Bỏ qua các dòng trước startRow
            if ($index < $startRow - 1) {
                continue;
            }

            // Làm sạch dữ liệu - Áp dụng cùng logic xử lý ngày tháng như file1
            $cleanedRow = array_map(function ($cell) {
                if ($cell === null) {
                    return '';
                }
                if (is_numeric($cell)) {
                    return (string) $cell;
                }

                return is_string($cell) ? trim($cell) : (string) $cell;
            }, $row);

            // Lấy headers từ dòng đầu tiên sau startRow
            if ($index === $startRow - 1) {
                $tempHeaders = $this->generateHeaders(count($cleanedRow));

                // Khởi tạo mảng lưu dữ liệu theo cột
                foreach ($tempHeaders as $colIndex => $header) {
                    $allColumnData[$colIndex] = [];
                }

                continue;
            }

            // Bỏ qua dòng trống hoàn toàn
            if (empty(array_filter($cleanedRow, function ($value) {
                return $value !== '' && $value !== null && $value !== ' ';
            }))) {
                continue;
            }

            // Lưu dữ liệu vào từng cột để kiểm tra
            foreach ($cleanedRow as $colIndex => $cell) {
                if (isset($allColumnData[$colIndex])) {
                    $allColumnData[$colIndex][] = $cell;
                }
            }

            // Thêm dòng dữ liệu tạm thời
            $formattedRow = [];
            foreach ($cleanedRow as $colIndex => $cell) {
                $headerKey = $tempHeaders[$colIndex] ?? $colIndex;
                $formattedRow[$headerKey] = $cell;
            }

            if (! empty(array_filter($formattedRow))) {
                $data[] = $formattedRow;
            }
        }

        // Xác định các cột có dữ liệu
        $validColumns = [];
        foreach ($allColumnData as $colIndex => $columnData) {
            $hasData = ! empty(array_filter($columnData, function ($value) {
                return $value !== '' && $value !== null && $value !== ' ';
            }));

            if ($hasData) {
                $validColumns[] = $colIndex;
            }
        }

        // Tạo headers chỉ cho các cột có dữ liệu
        $filteredHeaders = [];
        $filteredData = [];

        foreach ($validColumns as $newIndex => $originalIndex) {
            $filteredHeaders[$newIndex] = (string) ($newIndex + 1);
        }

        // Lọc dữ liệu chỉ giữ lại các cột có dữ liệu
        foreach ($data as $row) {
            $filteredRow = [];
            foreach ($validColumns as $newIndex => $originalIndex) {
                $originalHeader = $tempHeaders[$originalIndex] ?? $originalIndex;
                $filteredRow[$filteredHeaders[$newIndex]] = $row[$originalHeader] ?? '';
            }
            $filteredData[] = $filteredRow;
        }

        return [
            'data' => $filteredData,
            'headers' => $filteredHeaders,
            'start_row' => $startRow,
            'original_columns' => $originalColumns,
            'selected_columns' => count($filteredHeaders),
        ];
    }

    /**
     * Tạo headers cho các cột được chọn
     */
    private function generateSelectedHeaders($selectedColumns)
    {
        $headers = [];
        foreach ($selectedColumns as $index => $originalIndex) {
            // Hiển thị số cột gốc (original column number)
            $headers[$index] = (string) ($originalIndex + 1);
        }

        return $headers;
    }

    /**
     * Tạo headers tự động (1, 2, 3, ...)
     */
    private function generateHeaders($count)
    {
        $headers = [];
        for ($i = 1; $i <= $count; $i++) {
            $headers[] = (string) $i;
        }

        return $headers;
    }

    /**
     * Áp dụng filter theo tên (tìm trong tất cả các cột có thể chứa tên)
     */
    private function applyFilterByName($data, $filter)
    {
        if (empty($filter) || empty($data)) {
            return $data;
        }

        $filter = strtolower(trim($filter));

        return array_filter($data, function ($row) use ($filter) {
            // Duyệt qua tất cả các cột trong dòng
            foreach ($row as $value) {
                $value = strtolower(trim($value ?? ''));

                // Tìm kiếm trong giá trị của cột
                if (strpos($value, $filter) !== false) {
                    return true;
                }
            }

            return false;
        });
    }

    /**
     * Clear dữ liệu
     */
    public function clearData()
    {
        session()->forget([
            'dls01', 'dls02', 'headers01', 'headers02', 'file_names',
            'original_columns_01', 'original_columns_02',
        ]);

        return redirect()->route('excel.upload.form')->with('info', 'Đã xóa dữ liệu!');
    }
}
