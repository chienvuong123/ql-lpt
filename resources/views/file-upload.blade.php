<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 20px; }
        .main-container { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table-container { border: 1px solid #dee2e6; border-radius: 5px; margin-bottom: 15px; }
        .table-header { background: #007bff; color: white; padding: 10px; font-weight: bold; }
        .table-2 .table-header { background: #28a745; }
        .excel-table { width: 100%; font-size: 12px; }
        .excel-table th { background: #f8f9fa; border: 1px solid #dee2e6; padding: 6px; }
        .excel-table td { border: 1px solid #dee2e6; padding: 4px; max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .file-info { background: #f8f9fa; padding: 8px 10px; border-bottom: 1px solid #dee2e6; }
        .horizontal-layout { display: flex; gap: 15px; }
        .table-wrapper { flex: 1; }
        .upload-status { padding: 10px; border-radius: 5px; margin-bottom: 15px; border-left: 4px solid; }
        .status-success { background: #d4edda; border-left-color: #28a745; color: #155724; }
        .status-warning { background: #fff3cd; border-left-color: #ffc107; color: #856404; }
        .status-danger { background: #f8d7da; border-left-color: #dc3545; color: #721c24; }
        .table-responsive { max-height: 300px; overflow-y: auto; }
        .file-type-badge { 
            background: #6c757d; 
            color: white; 
            padding: 2px 6px; 
            border-radius: 3px; 
            font-size: 10px; 
            margin-left: 5px;
        }
        .csv-badge { background: #28a745; }
        .excel-badge { background: #007bff; }
        .other-badge { background: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <div class="main-container">
            <div class="text-center mb-3">
                <h4>📁 File Viewer</h4>
                <small class="text-muted">Hỗ trợ CSV/TXT • Excel (chỉ xem thông tin)</small>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show py-2">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @php
                // Helper function trong view
                function getBadgeClass($extension) {
                    switch (strtolower($extension)) {
                        case 'csv': return 'csv-badge';
                        case 'txt': return 'csv-badge';
                        case 'xlsx': return 'excel-badge';
                        case 'xls': return 'excel-badge';
                        default: return 'other-badge';
                    }
                }
                
                $uploadMessage = $uploadMessage ?? ['status' => 'danger', 'message' => 'Chưa có file!', 'icon' => '❌'];
                $table1Files = $table1Files ?? [];
                $table2Files = $table2Files ?? [];
            @endphp

            <div class="upload-status status-{{ $uploadMessage['status'] }} py-2">
                <strong>{{ $uploadMessage['icon'] }} {{ $uploadMessage['message'] }}</strong>
                <small class="d-block">Bảng 1: {{ count($table1Files) }} file • Bảng 2: {{ count($table2Files) }} file</small>
            </div>

            <form action="{{ route('file.upload.submit') }}" method="POST" enctype="multipart/form-data" class="mb-3">
                @csrf
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="file" name="excel_file_1" class="form-control form-control-sm" accept=".xlsx,.xls,.csv,.txt" required>
                        <small class="form-text text-muted">File 1 (.csv, .txt, .xlsx, .xls)</small>
                    </div>
                    <div class="col-md-6">
                        <input type="file" name="excel_file_2" class="form-control form-control-sm" accept=".xlsx,.xls,.csv,.txt" required>
                        <small class="form-text text-muted">File 2 (.csv, .txt, .xlsx, .xls)</small>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success btn-sm w-100">📤 Upload 2 Files</button>
                    </div>
                </div>
            </form>

            <div class="horizontal-layout">
                <!-- Bảng 1 -->
                <div class="table-wrapper">
                    <div class="table-container">
                        <div class="table-header">BẢNG 1 ({{ count($table1Files) }})</div>
                        @if(count($table1Files) > 0)
                            @foreach($table1Files as $fileIndex => $file)
                                @php
                                    $allFiles = session('excel_files', []);
                                    $actualIndex = null;
                                    foreach ($allFiles as $i => $f) {
                                        if ($f['name'] === $file['name'] && $f['upload_time'] === $file['upload_time']) {
                                            $actualIndex = $i;
                                            break;
                                        }
                                    }
                                    $badgeClass = getBadgeClass($file['extension'] ?? '');
                                @endphp
                                <div class="file-info">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="small">{{ $file['name'] }}</strong>
                                            <span class="file-type-badge {{ $badgeClass }}">
                                                {{ strtoupper($file['extension'] ?? '') }}
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ $file['data']['rows'] }}d × {{ $file['data']['columns'] }}c</small>
                                        </div>
                                        @if($actualIndex !== null)
                                            <a href="{{ route('file.delete', $actualIndex) }}" class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Xóa file {{ $file['name'] }}?')">🗑️</a>
                                        @endif
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="excel-table table table-bordered table-sm">
                                        <tbody>
                                            @foreach($file['data']['data'] as $row)
                                                <tr>
                                                    @foreach($row as $cell)
                                                        <td @if(in_array($file['extension'] ?? '', ['xlsx', 'xls'])) style="background: #fff3cd;" @endif>
                                                            {{ $cell }}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-3 text-muted small">📄 Chưa có file</div>
                        @endif
                    </div>
                </div>

                <!-- Bảng 2 -->
            
            </div>

            @if(count($table1Files) + count($table2Files) > 0)
                <div class="text-center mt-3">
                    <a href="{{ route('file.clear') }}" class="btn btn-danger btn-sm" onclick="return confirm('Xóa tất cả files?')">🗑️ Xóa Tất Cả</a>
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>