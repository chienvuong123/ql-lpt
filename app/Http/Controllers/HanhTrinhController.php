<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HanhTrinhController extends Controller
{
    public function getAnhHanhTrinh($maDK)
    {
        try {
            // Lấy token từ session hoặc env
            $token = session('auth_token') ?? env('API_TOKEN');
            
            if (!$token) {
                return response()->json(['error' => 'Token không tồn tại'], 401);
            }

            // Gọi API external
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json',
                ])
                ->get('http://113.160.131.3:7782/api/AnhHanhTrinh', [
                    'MaDK' => '30004-' . $maDK,
                    'page' => 1,
                    'limit' => 100
                ]);

            if ($response->successful()) {
                return $response->json();
            } else {
                return response()->json([
                    'error' => 'API request failed',
                    'status' => $response->status()
                ], $response->status());
            }

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Lỗi kết nối: ' . $e->getMessage()
            ], 500);
        }
    }
}