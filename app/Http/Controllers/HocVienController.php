<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class HocVienController extends Controller
{
    public $baseUrl = 'http://113.160.131.3:7782/api/';

    public function index()
    {
        $request = request();
        try {
            $returnView = $request->has('view') || $request->is('hocvien/view');

            // Kiểm tra token trong session trước
            $token = Session::get('api_token');

            // Nếu không có token hoặc token hết hạn, đăng nhập lại
            if (!$token) {
                $token = $this->loginWithRetry();

                if (!$token) {
                    $errorMessage = 'Không thể đăng nhập sau nhiều lần thử';
                    if ($returnView) {
                        return view('hocvien.error', ['error' => $errorMessage]);
                    }
                    return response()->json([
                        'success' => false,
                        'error' => $errorMessage
                    ], 500);
                }

                // Lưu token vào session
                Session::put('api_token', $token);
                Session::put('api_token_time', now());
            }

            $url = $this->baseUrl . 'HocVienTH';
            $params = [
                'page' => $request->input('page', 1),
                'limit' => $request->input('limit', 20),
            ];


            $courseUrl = $this->baseUrl . 'course';
            $idKhoaHoc = null;

            $courseResponse = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json',
                ])
                ->get($courseUrl);

            if ($courseResponse->successful()) {
                $courseData = $courseResponse->json();
                $courses = $courseData['Data'] ?? [];

                \Log::info('📊 Courses received', [
                    'total_courses' => count($courses),
                    'sample_courses' => array_slice($courses, 0, 3) // Log 3 khóa học đầu tiên
                ]);

                // LƯU DANH SÁCH KHÓA HỌC ĐỂ HIỂN THỊ
                $danhSachKhoaHoc = $courses;

                // TÌM ID KHÓA HỌC THEO TÊN
                if ($request->has('khoahoc') && !empty($request->khoahoc)) {
                    $tenKhoaHocCanTim = $request->khoahoc;

                    $khoaHoc = collect($courses)->first(function ($course) use ($tenKhoaHocCanTim) {
                        return isset($course['Ten']) &&
                            strtolower(trim($course['Ten'])) === strtolower(trim($tenKhoaHocCanTim));
                    });

                    if ($khoaHoc) {
                        $idKhoaHoc = $khoaHoc['ID'];
                        \Log::info('✅ Found course ID', [
                            'course_name' => $tenKhoaHocCanTim,
                            'course_id' => $idKhoaHoc
                        ]);
                    } else {
                        \Log::warning('❌ Course not found', ['course_name' => $tenKhoaHocCanTim]);
                    }
                }
            } else {
                \Log::error('Failed to fetch courses', [
                    'status' => $courseResponse->status(),
                    'body' => $courseResponse->body()
                ]);
            }



            \Log::info('📚 Fetching courses from API', ['url' => $courseUrl]);

            $courseResponse = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json',
                ])
                ->get($courseUrl);
            // dd($idKhoaHoc);

            if ($idKhoaHoc) {
                $params['idkhoahoc'] = $idKhoaHoc;
            }

            if ($request->ten) {
                $params['soCmt'] = $request->ten;
            }


            \Log::info('🚀 DIRECT API CALL', [
                'url' => $url,
                'params' => $params
            ]);

            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json',
                ])
                ->get($url, $params);

            // Xử lý response
            if ($response->successful()) {
                $data = $response->json();

                \Log::info('✅ DIRECT API SUCCESS', [
                    'data_count' => isset($data['Data']) ? count($data['Data']) : 0,
                    'has_data' => isset($data['Data'])
                ]);

                $danhSachHocVien = $data['Data'] ?? [];
                $pagination = $data['PhanTrang'] ?? $data['pagination'] ?? [];

                // Xử lý từng học viên
                foreach ($danhSachHocVien as &$hocVien) {
                    $tongQD = $hocVien['TongQD'] ?? 0;
                    $hangDaoTao = $hocVien['HangDaoTao'] ?? '';

                    if ($hangDaoTao === 'B.01') {
                        $hocVien['note'] = $tongQD > 710 ? 'ĐẠT' : 'KHÔNG ĐẠT';
                    } elseif (in_array($hangDaoTao, ['B', 'B2'])) {
                        $hocVien['note'] = $tongQD > 810 ? 'ĐẠT' : 'KHÔNG ĐẠT';
                    } else {
                        $hocVien['note'] = $tongQD > 825 ? 'ĐẠT' : 'KHÔNG ĐẠT';
                    }
                }

                return view('hocvien.index', [
                    'danhSachHocVien' => $danhSachHocVien,
                    'pagination' => $pagination,
                    'params' => $params,
                    'token' => $token
                ]);
            } else {
                \Log::error('❌ DIRECT API FAILED', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return view('hocvien.index', [
                    'danhSachHocVien' => [],
                    'pagination' => [],
                    'params' => $params,
                    'token' => $token,
                    'error' => 'Không thể tải dữ liệu học viên. Status: ' . $response->status()
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('HocVienController error: ' . $e->getMessage());

            if ($request->has('view') || $request->is('hocvien/view')) {
                return view('hocvien.error', [
                    'error' => 'Lỗi hệ thống: ' . $e->getMessage()
                ]);
            }
            return response()->json([
                'success' => false,
                'error' => 'Lỗi hệ thống: ' . $e->getMessage()
            ], 500);
        }
    }
    private function fetchAllCourses($token)
    {
        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json',
                ])
                ->get($this->baseUrl . '/course');

            // CHUYỂN RESPONSE VỀ MẢNG
            if ($response->successful()) {
                $data = $response->json();

                // Đảm bảo data là mảng
                if (is_object($data)) {
                    $data = json_decode(json_encode($data), true);
                } elseif (!is_array($data)) {
                    $data = (array) $data;
                }

                return [
                    'success' => true,
                    'data' => $data,
                    'message' => 'Lấy danh sách khóa học thành công'
                ];
            }

            // Nếu token hết hạn, trả về false để refresh token
            if ($response->status() === 401) {
                return false;
            }

            return [
                'success' => false,
                'data' => [],
                'message' => 'Lỗi khi lấy khóa học: ' . $response->status()
            ];

        } catch (\Exception $e) {
            \Log::error('fetchAllCourses error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => [],
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Hàm đăng nhập với cơ chế retry
     */
    private function loginWithRetry($maxRetries = 3)
    {
        for ($retry = 0; $retry < $maxRetries; $retry++) {
            try {
                $loginResponse = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'No-Auth' => 'True',
                ])->timeout(30)->post('http://113.160.131.3:7782/api/Login', [
                            'UserName' => 'khoanv',
                            'Password' => '123456',
                        ]);

                if ($loginResponse->successful()) {
                    $loginData = $loginResponse->json();
                    $token = $loginData['Token'] ?? $loginData['token'] ?? null;

                    if ($token) {
                        \Log::info('Login successful, token saved to session');
                        return $token;
                    }
                }

                // Log lỗi đăng nhập
                \Log::warning("Login attempt {$retry} failed. Status: " . $loginResponse->status());

                // Nếu không thành công, chờ một chút rồi thử lại
                if ($retry < $maxRetries - 1) {
                    sleep(2 * ($retry + 1));
                }

            } catch (\Exception $e) {
                \Log::error("Login attempt {$retry} failed: " . $e->getMessage());

                if ($retry < $maxRetries - 1) {
                    sleep(2 * ($retry + 1));
                }
            }
        }

        return null;
    }

    /**
     * API để xóa token (đăng xuất)
     */
    public function logout()
    {
        Session::forget('api_token');
        Session::forget('api_token_time');

        return response()->json([
            'success' => true,
            'message' => 'Đã đăng xuất thành công'
        ]);
    }

    /**
     * API để kiểm tra token
     */
    public function checkToken()
    {
        $token = Session::get('api_token');
        $tokenTime = Session::get('api_token_time');

        return response()->json([
            'has_token' => !empty($token),
            'token_time' => $tokenTime,
            'token_age' => $tokenTime ? now()->diffInMinutes($tokenTime) . ' minutes' : null
        ]);
    }

    /**
     * API để refresh token (đăng nhập lại)
     */
    public function refreshToken()
    {
        Session::forget('api_token');
        Session::forget('api_token_time');

        $newToken = $this->loginWithRetry();
        if ($newToken) {
            Session::put('api_token', $newToken);
            Session::put('api_token_time', now());

            return response()->json([
                'success' => true,
                'message' => 'Refresh token thành công'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Không thể refresh token'
        ], 500);
    }

    /**
     * Gọi API học viên với retry - TRẢ VỀ MẢNG
     */
    private function callApiWithRetry($token, $params)
    {
        $maxRetries = 3;
        $retryCount = 0;

        while ($retryCount < $maxRetries) {
            try {
                $response = Http::timeout(30)
                    ->withHeaders([
                        'Authorization' => 'Bearer ' . $token,
                        'Accept' => 'application/json',
                    ])
                    ->get($this->baseUrl . '/HocVienTH', $params);

                if ($response->successful()) {
                    $data = $response->json();

                    // CHUYỂN VỀ MẢNG
                    if (is_object($data)) {
                        $data = json_decode(json_encode($data), true);
                    } elseif (!is_array($data)) {
                        $data = (array) $data;
                    }

                    return $data;
                }

                // Nếu token hết hạn, trả về false để đăng nhập lại
                if ($response->status() === 401) {
                    return false;
                }

                $retryCount++;
                if ($retryCount < $maxRetries) {
                    sleep(1); // Chờ 1 giây trước khi thử lại
                }

            } catch (\Exception $e) {
                \Log::error('callApiWithRetry error: ' . $e->getMessage());
                $retryCount++;
                if ($retryCount < $maxRetries) {
                    sleep(1);
                }
            }
        }

        return false;
    }

    /**
     * Hàm debug để xem cấu trúc dữ liệu
     */
    private function debugResponse($response, $label = 'Debug')
    {
        echo "<pre><strong>$label:</strong>\n";

        if (is_object($response)) {
            echo "Type: Object\n";
            $array = json_decode(json_encode($response), true);
            print_r($array);
        } elseif (is_array($response)) {
            echo "Type: Array\n";
            print_r($response);
        } else {
            echo "Type: " . gettype($response) . "\n";
            var_dump($response);
        }

        echo "</pre>";

        // Nếu muốn dừng execution
        // die();
    }

public function getAnhHanhTrinh($maDK)
{
    try {
        $token = Session::get('api_token');

        if (!$token) {
            return response()->json(['success' => false, 'error' => 'Token không tồn tại'], 401);
        }

        $maDK = trim($maDK);
        $maDKFull = $maDK;

        $fullUrl = 'http://113.160.131.3:7782/api/AnhHanhTrinh?MaDK=' . $maDKFull . '&page=1&limit=200';

        \Log::info('🔍 API ANH HANH TRINH', ['maDK' => $maDKFull, 'url' => $fullUrl]);

        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ])
            ->get($fullUrl);

        // XÓA DD() VÀ XỬ LÝ DỮ LIỆU
        if ($response->successful()) {
            // CHUYỂN THÀNH MẢNG
            $hanhtrinh = $response->json(); // Trả về mảng
            // Đảm bảo là mảng
            if (is_object($hanhtrinh)) {
                $hanhtrinh = json_decode(json_encode($hanhtrinh), true);
            }

            \Log::info('💾 HANH TRINH DATA', [
                'maDK' => $maDKFull,
                'data_type' => gettype($hanhtrinh),
                'is_array' => is_array($hanhtrinh),
                'data_count' => isset($hanhtrinh['Data']) ? count($hanhtrinh['Data']) : 0
            ]);

            // Lưu toàn bộ dữ liệu hành trình vào session
            Session::put('hanh_trinh_data', $hanhtrinh);
            Session::put('hanh_trinh_maDK', $maDKFull);
            Session::put('hanh_trinh_time', now());

            // TRẢ VỀ JSON VỚI MẢNG
            return response()->json([
                'success' => true,
                'data' => $hanhtrinh, // Mảng dữ liệu
                'maDK' => $maDKFull,
                'data_count' => isset($hanhtrinh['Data']) ? count($hanhtrinh['Data']) : 0
            ]);

        } else {
            \Log::error('❌ API FAILED', ['status' => $response->status()]);
            return response()->json([
                'success' => false,
                'error' => 'Không thể tải dữ liệu hành trình'
            ], 500);
        }

    } catch (\Exception $e) {
        \Log::error('💥 EXCEPTION', ['error' => $e->getMessage()]);
        return response()->json([
            'success' => false,
            'error' => 'Lỗi hệ thống: ' . $e->getMessage()
        ], 500);
    }
}
}