<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tra cứu kết quả</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Full screen styles */
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .full-screen-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .content-area {
            flex: 1;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .table-scroll {
            overflow-x: auto;
            max-height: 500px;
            border: 1px solid #ddd;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .table-scroll table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }

        .table-scroll thead {
            position: sticky;
            top: 0;
            background-color: #2c5aa0;
            color: white;
            z-index: 1;
        }

        .table-scroll th {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 2px solid #1e3d6f;
            font-weight: 600;
            font-size: 14px;
        }

        .table-scroll td {
            padding: 10px;
            border-right: 1px solid #e0e0e0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 13px;
        }

        .table-scroll tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .table-scroll tbody tr:hover {
            background-color: #e2e8f0;
            transition: background-color 0.2s;
        }

        .empty-table {
            text-align: center;
            color: #4b68b5ff;
            font-style: italic;
            padding: 40px 20px;
        }

        .upload-section {
            padding: 1rem;
            background: white;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: nowrap;
            margin-top: 1rem;
        }

        .file-upload-box {
            flex: 1;
            min-width: 0;
        }

        .file-label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            color: #7c2d12;
            margin-bottom: 5px;
        }

        .file-label i {
            margin-right: 6px;
            color: #ea580c;
        }

        .file-input {
            width: 100%;
            padding: 8px;
            border: 1px solid #fed7aa;
            border-radius: 6px;
            background-color: white;
            font-size: 14px;
        }

        .btn-update {
            background: #ea580c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            height: 40px;
            margin-top: 20px;
            transition: background-color 0.2s;
        }

        .btn-update:hover {
            background: #dc2626;
        }

        .btn-export {
            background: #059669;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 1rem;
            transition: background-color 0.2s;
        }

        .btn-export:hover {
            background: #047857;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 16px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-left: 4px solid;
        }

        .stat-card.total {
            border-left-color: #3b82f6;
        }

        .stat-card.passed {
            border-left-color: #10b981;
        }

        .stat-card.failed {
            border-left-color: #ef4444;
        }

        .stat-card.rate {
            border-left-color: #8b5cf6;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .file-upload-area {
            border: 2px dashed;
            border-radius: 8px;
            padding: 16px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .file-upload-area:hover {
            background-color: rgba(59, 130, 246, 0.05);
        }

        .file-upload-area.excel {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }

        .file-upload-area.xml {
            border-color: #f59e0b;
            background-color: #fffbeb;
        }

        .file-upload-area.active {
            border-color: #10b981;
            background-color: #ecfdf5;
        }

        .filter-section {
            background: #f8fafc;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
        }

        @media (max-width: 768px) {
            .table-scroll {
                max-height: 400px;
            }
            
            .form-row {
                flex-wrap: wrap;
            }
            
            .file-upload-box {
                min-width: 100%;
            }
        }
    </style>
</head>

<body class="bg-gray-50">

    @include('partials.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <div class="full-screen-container">
        <!-- Header Section -->
        <div class="upload-section">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">📊 Báo cáo khóa thi</h1>
                        <p class="text-gray-600 text-sm">
                            Upload file theo thứ tự lý thuyết - hình
                        </p>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if(isset($joined_data1) && count($joined_data1) > 0)
                            <a href="{{ route('excel.clear.data') }}"
                                class="bg-red-500 text-white px-3 py-1.5 rounded text-sm hover:bg-red-600 transition flex items-center"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa toàn bộ dữ liệu?')">
                                <i class="fas fa-trash mr-1"></i>Xóa dữ liệu
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mt-2 bg-green-50 border border-green-200 text-green-700 px-3 py-2 rounded text-sm">
                        <i class="fas fa-check-circle mr-1"></i>{{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mt-2 bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded text-sm">
                        <i class="fas fa-exclamation-circle mr-1"></i>{{ session('error') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Upload Form -->
        <div class="upload-section">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Upload Form -->
                    <div class="lg:col-span-1">
                        <h2 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-upload mr-2"></i>Upload Files
                        </h2>
                        <form action="{{ route('excel.upload.process') }}" method="POST" enctype="multipart/form-data" class="space-y-4" id="uploadForm">
                            @csrf
                            <!-- Thêm hidden field để phân biệt -->
                            <input type="hidden" name="upload_type" value="excel_and_xml">
                            
                            <!-- File Excel 1 - Lý thuyết -->
                            <div class="file-upload-area excel" id="excel1Area">
                                <label class="block text-sm font-semibold text-blue-700 mb-2">
                                    <i class="fas fa-file-excel mr-1"></i>File lý thuyết
                                </label>
                                <input type="file" name="file1" id="file1"
                                    class="w-full text-sm border border-blue-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    accept=".xlsx,.xls,.csv">
                                <p class="text-xs text-gray-500 mt-1">Định dạng: .xlsx, .xls, .csv</p>
                            </div>

                            <!-- File Excel 2 - Hình -->
                            <div class="file-upload-area excel" id="excel2Area">
                                <label class="block text-sm font-semibold text-green-700 mb-2">
                                    <i class="fas fa-file-excel mr-1"></i>File hình
                                </label>
                                <input type="file" name="file2" id="file2"
                                    class="w-full text-sm border border-green-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                                    accept=".xlsx,.xls,.csv">
                                <p class="text-xs text-gray-500 mt-1">Định dạng: .xlsx, .xls, .csv</p>
                            </div>

                            <!-- File XML - Lý thuyết -->
                            <div class="file-upload-area xml" id="xmlArea">
                                <label class="block text-sm font-semibold text-orange-700 mb-2">
                                    <i class="fas fa-file-code mr-1"></i>File XML
                                </label>
                                <input type="file" name="xml_file1" id="xml_file1"
                                    class="w-full text-sm border border-orange-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                    accept=".xml">
                                <p class="text-xs text-gray-500 mt-1">Định dạng: .xml</p>
                            </div>

                            <button type="submit" id="uploadBtn"
                                class="w-full bg-blue-600 text-white py-2.5 px-4 rounded text-sm font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition flex items-center justify-center">
                                <i class="fas fa-cloud-upload-alt mr-2"></i>Upload Files
                            </button>
                        </form>
                    </div>

                    <!-- Filter Section -->
                    <div class="lg:col-span-2">
                        <h2 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-filter mr-2"></i>Tìm kiếm & Lọc
                        </h2>

                        <!-- Form tìm kiếm chính -->
                        <form method="GET" action="{{ route('excel.upload.form') }}" class="filter-section">
                            <!-- Tìm theo tên -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-purple-700 mb-2">
                                    <i class="fas fa-search mr-1"></i>Nhập tên thí sinh
                                </label>
                                <div class="flex space-x-2">
                                    <input type="text" name="filter01" value="{{ $filter01 ?? '' }}"
                                        placeholder="Nhập từ khóa tìm kiếm..."
                                        class="flex-1 text-sm border border-purple-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <button type="submit"
                                        class="bg-purple-600 text-white px-4 py-2 rounded text-sm hover:bg-purple-700 transition flex items-center">
                                        <i class="fas fa-filter mr-1"></i>Tìm kiếm
                                    </button>
                                    @if(!empty($filter01 ?? ''))
                                        <a href="{{ route('excel.upload.form') }}"
                                            class="bg-gray-500 text-white px-4 py-2 rounded text-sm hover:bg-gray-600 transition flex items-center">
                                            <i class="fas fa-times mr-1"></i>Làm mới
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Lọc theo ngày thi và kết quả -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-green-700 mb-2">
                                        <i class="fas fa-calendar-alt mr-1"></i>Lọc theo ngày thi
                                    </label>
                                    <input type="date" name="filter_ngaythi" value="{{ $filter_ngaythi ?? '' }}"
                                        class="w-full text-sm border border-green-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-green-700 mb-2">
                                        <i class="fas fa-chart-bar mr-1"></i>Lọc kết quả
                                    </label>
                                    <div class="flex space-x-4 mt-2">
                                        <div class="flex items-center space-x-2">
                                            <input type="radio" name="filter_ketqua" value="Đạt" 
                                                {{ request('filter_ketqua') === 'Đạt' ? 'checked' : '' }}
                                                class="w-4 h-4 text-green-600 border-green-300 rounded focus:ring-green-500">
                                            <span class="text-sm text-gray-700">Đạt</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <input type="radio" name="filter_ketqua" value="Không đạt" 
                                                {{ request('filter_ketqua') === 'Không đạt' ? 'checked' : '' }}
                                                class="w-4 h-4 text-green-600 border-green-300 rounded focus:ring-green-500">
                                            <span class="text-sm text-gray-700">Không đạt</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <button type="submit"
                                    class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700 transition flex items-center">
                                    <i class="fas fa-filter mr-1"></i>Áp dụng bộ lọc
                                </button>
                            </div>
                        </form>

                        <!-- Thống kê -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                            <div class="stat-card total">
                                <div class="text-gray-500 text-sm">Tổng số</div>
                                <div class="text-2xl font-bold text-blue-600">
                                    {{ $thong_ke['tong_so'] ?? 0 }}
                                </div>
                            </div>
                            <div class="stat-card passed">
                                <div class="text-gray-500 text-sm">Đạt</div>
                                <div class="text-2xl font-bold text-green-600">
                                    {{ $thong_ke['dat'] ?? 0 }}
                                </div>
                            </div>
                            <div class="stat-card failed">
                                <div class="text-gray-500 text-sm">Trượt</div>
                                <div class="text-2xl font-bold text-red-600">
                                    {{ $thong_ke['truot'] ?? 0 }}
                                </div>
                            </div>
                            <div class="stat-card rate">
                                <div class="text-gray-500 text-sm">Tỷ lệ đạt</div>
                                <div class="text-2xl font-bold text-purple-600">
                                    {{ $thong_ke['ty_le_dat'] ?? 0 }}%
                                </div>
                            </div>
                        </div>

                        <!-- Nút export Excel -->
                        <form 
                        {{-- action="{{ route('excel.export') }}" --}}
                         method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="filter01" value="{{ $filter01 ?? '' }}">
                            <input type="hidden" name="filter_ngaythi" value="{{ $filter_ngaythi ?? '' }}">
                            <input type="hidden" name="filter_ketqua" value="{{ $filter_ketqua ?? '' }}">
                            <button type="submit" class="btn-export w-full flex items-center justify-center">
                                <i class="fas fa-file-excel mr-2"></i> Xuất Excel
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="content-area p-4">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Họ và tên</th>
                            <th>CCCD</th>
                            <th>Ngày sinh</th>
                            <th>Nơi cư trú</th>
                            <th>Hạng</th>
                            <th>Kết quả Lý thuyết</th>
                            <th>Note</th>
                            <th>Điểm</th>
                            <th>Note thi lý thuyết</th>
                            <th>Kết quả</th>
                            <th>Ngày tạo</th>
                            <th>Ngày thi</th>
                            <th>Khóa học</th>
                            <th>Mã đăng kí</th>
                            <th>Giới tính</th>
                            <th>Điểm lý thuyết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($joined_data1) && count($joined_data1) > 0)
                            @foreach($joined_data1 as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="font-medium">{{ $row->name ?? '' }}</td>
                                    <td>{{ $row->cccd ?? '' }}</td>
                                    <td>{{ $row->dob ?? '' }}</td>
                                    <td>{{ $row->place ?? '' }}</td>
                                    <td>{{ $row->type ?? '' }}</td>
                                    <td>
                                        <span class="px-2 py-1 rounded-full text-xs {{ ($row->lt_result ?? '') === 'Đạt' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $row->lt_result ?? '' }}
                                        </span>
                                    </td>
                                    <td>{{ $row->note_lt ?? '' }}</td>
                                    <td class="font-semibold">{{ $row->score ?? '' }}</td>
                                    <td>{{ $row->hinh_result ?? '' }}</td>
                                    <td>
                                        <span class="px-2 py-1 rounded-full text-xs {{ ($row->note ?? '') === 'Đạt' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $row->note ?? '' }}
                                        </span>
                                    </td>
                                    <td>{{ $row->created_at ?? '' }}</td>
                                    <td>{{ $row->updated_at ?? '' }}</td>
                                    <td>{{ $row->khoahoc ?? '' }}</td>
                                    <td>{{ $row->madk ?? '' }}</td>
                                    <td>{{ $row->gender ?? '' }}</td>
                                    <td class="font-semibold">{{ $row->diem_lt ?? '' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="17" class="empty-table">
                                    <i class="fas fa-database mr-2 text-2xl mb-2 block"></i>
                                    <span class="text-lg">Chưa có dữ liệu</span>
                                    <p class="text-sm mt-1">Vui lòng upload file Excel để xem dữ liệu</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Auto filter với debounce
        let filterTimeout;
        document.querySelectorAll('input[name="filter01"]').forEach(input => {
            input.addEventListener('input', function () {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(() => {
                    if (this.value.length >= 2 || this.value.length === 0) {
                        this.form.submit();
                    }
                }, 800);
            });
        });

        // Xử lý form upload
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            const file1 = document.getElementById('file1').files[0];
            const file2 = document.getElementById('file2').files[0];
            const xmlFile = document.getElementById('xml_file1').files[0];
            
            // Kiểm tra ít nhất một file được chọn
            if (!file1 && !file2 && !xmlFile) {
                e.preventDefault();
                alert('Vui lòng chọn ít nhất một file để upload.');
                return;
            }
            
            // Hiển thị loading
            const loadingOverlay = document.getElementById('loadingOverlay');
            const btn = document.getElementById('uploadBtn');
            const originalText = btn.innerHTML;
            
            loadingOverlay.style.display = 'flex';
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Đang xử lý...';
            btn.disabled = true;
            
            // Tự động enable lại sau 30s (phòng trường hợp có lỗi)
            setTimeout(() => {
                loadingOverlay.style.display = 'none';
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 30000);
        });

        // Thêm hiệu ứng khi chọn file
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function() {
                const area = this.closest('.file-upload-area');
                if (this.files.length > 0) {
                    area.classList.add('active');
                    
                    // Hiển thị tên file
                    const fileName = this.files[0].name;
                    const existingBadge = area.querySelector('.file-badge');
                    if (existingBadge) {
                        existingBadge.remove();
                    }
                    
                    const badge = document.createElement('div');
                    badge.className = 'file-badge text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded mt-2';
                    badge.innerHTML = `<i class="fas fa-file mr-1"></i>${fileName}`;
                    area.appendChild(badge);
                } else {
                    area.classList.remove('active');
                    const badge = area.querySelector('.file-badge');
                    if (badge) {
                        badge.remove();
                    }
                }
            });
        });

        // Hiệu ứng hover cho các khu vực upload
        document.querySelectorAll('.file-upload-area').forEach(area => {
            area.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('active');
            });
            
            area.addEventListener('dragleave', function(e) {
                e.preventDefault();
                if (!this.querySelector('input[type="file"]').files.length) {
                    this.classList.remove('active');
                }
            });
            
            area.addEventListener('drop', function(e) {
                e.preventDefault();
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    const input = this.querySelector('input[type="file"]');
                    input.files = files;
                    input.dispatchEvent(new Event('change'));
                }
            });
        });

        // Xác nhận xóa dữ liệu
        document.querySelectorAll('a[href*="clear.data"]').forEach(link => {
            link.addEventListener('click', function(e) {
                if (!confirm('Bạn có chắc chắn muốn xóa toàn bộ dữ liệu? Hành động này không thể hoàn tác.')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>