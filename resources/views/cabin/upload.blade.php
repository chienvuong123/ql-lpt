<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Excel - Cabin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .overlay {
            display: none;
            transition: opacity 0.3s ease-in-out;
        }

        .overlay.open {
            display: block;
            opacity: 1;
        }

        .drop-zone {
            border: 2px dashed #3b82f6;
            transition: all 0.3s ease;
        }

        .drop-zone.dragover {
            border-color: #10b981;
            background-color: #f0f9ff;
        }

        .record-table {
            max-height: 500px;
            overflow-y: auto;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center">
                    <div class="h-10 w-10 bg-blue-500 rounded-lg mr-3 shadow flex items-center justify-center">
                        <i class="fas fa-database text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-lg">LPT DAT SYSTEM</h1>
                        <p class="text-blue-200 text-xs">Cabin Upload - Quản lý bản ghi</p>
                    </div>
                </div>
                <div class="text-white">
                    <span class="text-sm">Tổng bản ghi: <strong>{{ $totalRecords ?? 0 }}</strong></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Toggle Button -->
    <button id="toggleSidebar"
        class="fixed left-4 top-20 z-50 bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg shadow-lg transition duration-200">
        <i class="fas fa-upload text-lg"></i>
    </button>

    <!-- Overlay -->
    <div id="overlay" class="overlay fixed inset-0 bg-black bg-opacity-50 z-30"></div>

    <!-- Sidebar Upload Form -->
    <div id="sidebar" class="sidebar fixed left-0 top-0 h-full w-96 bg-white shadow-2xl z-40 overflow-y-auto">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-file-excel text-white text-2xl mr-3"></i>
                    <div>
                        <h2 class="text-xl font-bold text-white">Upload Excel</h2>
                        <p class="text-blue-100 text-sm">Import vào cabin database</p>
                    </div>
                </div>
                <button id="closeSidebar" class="text-white hover:text-blue-200 transition duration-200">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Form Content -->
        <div class="p-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('cabin.process.file1') }}" method="POST" enctype="multipart/form-data"
                id="uploadForm">
                @csrf

                <!-- Data Type -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-3">Loại dữ liệu</label>
                    <div class="space-y-2">
                        <label
                            class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition duration-200">
                            <input type="radio" name="data_type" value="students" class="mr-3" checked>
                            <div class="flex items-center">
                                <i class="fas fa-user-graduate text-blue-500 text-lg mr-3"></i>
                                <div>
                                    <div class="font-medium text-gray-800">Học viên</div>
                                    <div class="text-sm text-gray-600">Dữ liệu học viên</div>
                                </div>
                            </div>
                        </label>
                        <label
                            class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition duration-200">
                            <input type="radio" name="data_type" value="scores" class="mr-3">
                            <div class="flex items-center">
                                <i class="fas fa-chart-bar text-green-500 text-lg mr-3"></i>
                                <div>
                                    <div class="font-medium text-gray-800">Điểm thi</div>
                                    <div class="text-sm text-gray-600">Kết quả điểm thi</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- File Upload -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-3">Chọn file Excel</label>
                    <div class="drop-zone border-2 border-dashed border-blue-300 rounded-lg p-6 text-center bg-blue-50 transition duration-200"
                        id="dropZone">
                        <i class="fas fa-cloud-upload-alt text-blue-400 text-3xl mb-3"></i>
                        <h3 class="text-md font-semibold text-gray-700 mb-2">Kéo thả file vào đây</h3>
                        <p class="text-gray-500 text-sm mb-3">Hoặc click để chọn file</p>
                        <p class="text-xs text-gray-400 mb-3">Hỗ trợ: .xlsx, .xls, .csv (Tối đa: 20MB)</p>

                        <div class="flex items-center justify-center">
                            <label for="excel_file" class="cursor-pointer">
                                <div
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200 flex items-center text-sm">
                                    <i class="fas fa-folder-open mr-2"></i>
                                    Chọn File
                                </div>
                                <input type="file" name="excel_file" id="excel_file" class="hidden"
                                    accept=".xlsx,.xls,.csv">
                            </label>
                        </div>
                    </div>

                    <!-- File Info -->
                    <div id="file-info" class="mt-3 p-3 bg-white rounded-lg border border-gray-200 hidden">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-file-excel text-green-500 text-xl mr-3"></i>
                                <div>
                                    <div id="file-name" class="font-medium text-gray-800 text-sm"></div>
                                    <div id="file-size" class="text-xs text-gray-600"></div>
                                </div>
                            </div>
                            <button type="button" id="remove-file" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Options -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-3">Tùy chọn xử lý</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="update_existing" value="1" class="mr-3 rounded text-blue-600">
                            <span class="text-gray-700 text-sm">Cập nhật bản ghi đã tồn tại</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="skip_errors" value="1" class="mr-3 rounded text-blue-600"
                                checked>
                            <span class="text-gray-700 text-sm">Bỏ qua dòng lỗi</span>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex space-x-3">
                    <button type="reset"
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-3 rounded-lg font-medium transition duration-200 text-sm">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </button>
                    <button type="submit" id="submit-btn"
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg font-medium transition duration-200 flex items-center justify-center text-sm"
                        disabled>
                        <i class="fas fa-upload mr-2"></i>
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Main Content - Hiển thị bản ghi -->
    <div class="ml-0 p-8 transition-all duration-300" id="mainContent">
        <div class="max-w-7xl mx-auto">
            <!-- Thống kê -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-database text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-500">Tổng bản ghi</h3>
                            <p class="text-2xl font-bold text-gray-800">{{ $totalRecords ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-upload text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-500">Upload gần nhất</h3>
                            <p class="text-2xl font-bold text-gray-800">{{ session('importedCount', 0) }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-clock text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-500">Cập nhật</h3>
                            <p class="text-lg font-bold text-gray-800">{{ now()->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="bg-orange-100 p-3 rounded-lg">
                            <i class="fas fa-list text-orange-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-500">Hiển thị</h3>
                            <p class="text-2xl font-bold text-gray-800">{{ count($recentRecords ?? []) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danh sách bản ghi -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-list-ol mr-3"></i>
                        Danh sách bản ghi gần đây
                    </h2>
                    <p class="text-green-100 text-sm">Các bản ghi đã được import vào hệ thống</p>
                </div>

                <div class="p-6">
                    @if(isset($recentRecords) && $recentRecords->count() > 0)
                        <div class="record-table">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            ID</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tên</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Email</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Điện thoại</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Ngày tạo</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($recentRecords as $record)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $record->id }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $record->name ?? 'N/A' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $record->email ?? 'N/A' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $record->phone ?? 'N/A' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $record->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">Chưa có bản ghi nào. Hãy upload file Excel để import dữ liệu.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Hiển thị kết quả upload từ session -->
@if(isset($uploadResult))
    <div class="mb-6">
        @if($uploadResult['success'])
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <h4 class="font-bold">✅ Upload thành công!</h4>
                <p>Tổng số dòng: {{ $uploadResult['total_rows'] ?? 0 }}</p>
                <p>Đã lưu vào database: {{ $uploadResult['saved_count'] ?? 0 }} bản ghi</p>
                <p>Loại dữ liệu: {{ $uploadResult['data_type'] ?? 'N/A' }}</p>
                <p>File: {{ $uploadResult['file_info']['file_name'] ?? 'N/A' }}</p>
                
                <a href="{{ route('cabin.clear.result') }}" class="text-blue-600 hover:text-blue-800 text-sm mt-2 inline-block">
                    🗑️ Xóa thông báo
                </a>
            </div>
        @else
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <h4 class="font-bold">❌ Lỗi upload!</h4>
                <p>{{ $uploadResult['error'] ?? 'Có lỗi xảy ra' }}</p>
                
                <a href="{{ route('cabin.clear.result') }}" class="text-blue-600 hover:text-blue-800 text-sm mt-2 inline-block">
                    🗑️ Xóa thông báo
                </a>
            </div>
        @endif
    </div>
@endif

<!-- Hiển thị danh sách bản ghi gần đây -->
{{-- @if(isset($recentRecords) && count($recentRecords) > 0) --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">📊 Bản ghi gần đây trong lpt_cabin_master</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Mã HV</th>
                        <th class="px-4 py-2 text-left">Họ tên</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentRecords as $record)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $record->id }}</td>
                        <td class="px-4 py-2">{{ $record->student_code ?? 'N/A' }}</td>
                        <td class="px-4 py-2">{{ $record->full_name ?? 'N/A' }}</td>
                        <td class="px-4 py-2">{{ $record->email ?? 'N/A' }}</td>
                        <td class="px-4 py-2">{{ $record->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
{{-- @endif --}}

    <script>
        // Sidebar Toggle
        const toggleSidebar = document.getElementById('toggleSidebar');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const mainContent = document.getElementById('mainContent');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('open');
            mainContent.classList.add('ml-96');
        }

        function closeSidebarFunc() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            mainContent.classList.remove('ml-96');
        }

        toggleSidebar.addEventListener('click', openSidebar);
        closeSidebar.addEventListener('click', closeSidebarFunc);
        overlay.addEventListener('click', closeSidebarFunc);

        // File Upload Functionality
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('excel_file');
        const fileInfo = document.getElementById('file-info');
        const fileName = document.getElementById('file-name');
        const fileSize = document.getElementById('file-size');
        const removeFileBtn = document.getElementById('remove-file');
        const submitBtn = document.getElementById('submit-btn');

        // Drag and Drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            dropZone.classList.add('dragover');
        }

        function unhighlight() {
            dropZone.classList.remove('dragover');
        }

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const files = e.dataTransfer.files;
            handleFiles(files);
        }

        fileInput.addEventListener('change', function () {
            handleFiles(this.files);
        });

        removeFileBtn.addEventListener('click', function () {
            fileInput.value = '';
            fileInfo.classList.add('hidden');
            submitBtn.disabled = true;
        });

        function handleFiles(files) {
            if (files.length > 0) {
                const file = files[0];
                const validTypes = ['.xlsx', '.xls', '.csv'];
                const fileExtension = '.' + file.name.split('.').pop().toLowerCase();

                if (!validTypes.includes(fileExtension)) {
                    alert('Chỉ chấp nhận file Excel (.xlsx, .xls, .csv)');
                    return;
                }

                if (file.size > 20 * 1024 * 1024) {
                    alert('File quá lớn. Kích thước tối đa là 20MB');
                    return;
                }

                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                fileInfo.classList.remove('hidden');
                submitBtn.disabled = false;
            }
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Form validation
        document.getElementById('uploadForm').addEventListener('submit', function (e) {
            const file = fileInput.files[0];
            if (!file) {
                e.preventDefault();
                alert('Vui lòng chọn file Excel để upload!');
                return false;
            }
            return true;
        });

        // Close sidebar when pressing Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeSidebarFunc();
            }
        });

        // Auto-close sidebar on successful submission
        @if(session('success'))
            setTimeout(() => {
                closeSidebarFunc();
                // Tự động reload để cập nhật danh sách bản ghi
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }, 2000);
        @endif
    </script>
</body>

</html>