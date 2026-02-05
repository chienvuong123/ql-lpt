<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TracuuDATController extends Controller
{
    private $filesArray = [];

    public function __construct()
    {
        // Khởi tạo mảng files từ session
        $this->filesArray = session('filesArray', []);
    }

    /**
     * Hiển thị trang upload file
     */
    public function index()
    {
        $files = $this->filesArray;
        return view('file-upload', compact('files'));
    }

    /**
     * Lưu file vào mảng (session)
     */
    public function store(Request $request)
    {
        $request->validate([
            'files.*' => 'file|max:10240' // max 10MB per file
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                // Lưu thông tin file vào mảng
                $fileInfo = [
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'type' => $file->getMimeType(),
                    'extension' => $file->getClientOriginalExtension(),
                    'temp_path' => $file->getRealPath(),
                    'upload_time' => now()->toString()
                ];

                $this->filesArray[] = $fileInfo;
            }

            // Lưu mảng vào session
            session(['filesArray' => $this->filesArray]);

            return redirect()->route('file.upload')
                ->with('success', 'Files đã được thêm vào mảng thành công!');
        }

        return redirect()->route('file.upload')
            ->with('error', 'Vui lòng chọn ít nhất một file.');
    }

    /**
     * Xóa file khỏi mảng
     */
    public function destroy($index)
    {
        if (isset($this->filesArray[$index])) {
            array_splice($this->filesArray, $index, 1);
            session(['filesArray' => $this->filesArray]);

            return redirect()->route('file.upload')
                ->with('success', 'File đã được xóa khỏi mảng!');
        }

        return redirect()->route('file.upload')
            ->with('error', 'File không tồn tại trong mảng.');
    }

    /**
     * Xóa tất cả files khỏi mảng
     */
    public function clear()
    {
        session()->forget('filesArray');

        return redirect()->route('file.upload')
            ->with('success', 'Tất cả files đã được xóa khỏi mảng!');
    }

    /**
     * Tải file về máy
     */
    public function download($index)
    {
        if (isset($this->filesArray[$index])) {
            $fileInfo = $this->filesArray[$index];
            
            // Trong thực tế, bạn có thể lưu file tạm thời hoặc xử lý khác
            // Ở đây giả sử file được lưu tạm trong thư mục storage
            $tempPath = $fileInfo['temp_path'] ?? null;
            
            if ($tempPath && file_exists($tempPath)) {
                return response()->download($tempPath, $fileInfo['name']);
            }

            return redirect()->route('file.upload')
                ->with('error', 'File không tồn tại trên server.');
        }

        return redirect()->route('file.upload')
            ->with('error', 'File không tồn tại trong mảng.');
    }

    /**
     * Lấy thông tin files array (API)
     */
    public function getFiles()
    {
        return response()->json([
            'files' => $this->filesArray,
            'total' => count($this->filesArray)
        ]);
    }
}