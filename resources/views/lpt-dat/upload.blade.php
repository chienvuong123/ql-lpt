<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LPT - Tra cứu dữ liệu DAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="icon" href="{{ asset('images/a.jpg') }}" type="image/jpeg">
    <style>
        .table-container {
            max-height: 600px;
            overflow: auto;
        }

        .table-scroll {
            overflow-x: auto;
        }

        .table-scroll table {
            min-width: 100%;
        }

        .table-scroll th {
            position: sticky;
            top: 0;
            background: #4f46e5;
            color: white;
            z-index: 10;
        }

        .loading {
            display: none;
        }
    </style>

</head>

<body class="bg-gray-50" {{-- style="background-image: url('{{ asset('images/b.jpg') }}')" --}}>

    @include(view: 'partials.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    <div class="container mx-auto p-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center mb-2">
                <!-- Logo -->
                <div class="text-center  ">
                    <div class="flex items-center justify-center mb-4">



                        <!-- Tiêu đề LỚN -->
                        <div>
                            <h1 class="text-5xl font-bold text-gray-800 mb-4">
                                <i class=" text-blue-600 mr-4"></i>TRA CỨU DỮ LIỆU DAT
                            </h1>
                        </div>
                    </div>
                </div>



            </div>
        </div>

        <!-- Flash Messages -->
        <div id="flash-messages">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-info-circle mr-2"></i>{{ session('info') }}
                </div>
            @endif
        </div>

        <!-- Upload Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">


            <!-- 2 File Upload trên cùng 1 hàng -->
            <!-- Logo nhỏ để mở form upload -->
            <div class="fixed top-4 left-4 z-50">
                <button id="toggleUploadBtn"
                    class="bg-blue-600 text-white p-2 rounded-lg shadow-lg hover:bg-blue-700 transition">
                    <i class="fas fa-cloud-upload-alt text-sm"></i>
                </button>
            </div>

            <!-- Form upload ẩn/hiện -->
            <div id="uploadContainer" class="fixed top-12 left-4 w-40 space-y-1 hidden">
                <!-- File 1 -->
                <div
                    class="border border-dashed border-blue-300 rounded-lg p-1 text-center bg-blue-50 hover:bg-blue-100 transition">
                    <form id="uploadForm1" enctype="multipart/form-data" class="space-y-0.5">
                        @csrf
                        <div class="text-blue-600">
                        </div>
                        <h3 class="text-xs  text-gray-800">File dữ liệu DAT</h3>

                        <input type="file" name="file1" id="fileInput1"
                            class="w-full border border-gray-300 rounded px-0.5 py-0 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500"
                            accept=".xlsx,.xls,.csv">

                        <div class="flex items-center justify-center space-x-0.5 mt-0.5">
                            <button type="submit" id="uploadBtn1"
                                class="bg-blue-600 text-white px-1.5 py-0.5 rounded text-xs font-semibold hover:bg-blue-700 transition flex items-center">
                                <i class="fas fa-cloud-upload-alt mr-0.5 text-s"></i>Up
                            </button>

                            <div id="loadingSpinner1" class="loading flex items-center text-blue-600 text-xs hidden">
                                <i class="fas fa-spinner fa-spin mr text-xs"></i>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- File 2 -->
                <div
                    class="border border-dashed border-green-300 rounded-lg p-1 text-center bg-green-50 hover:bg-green-100 transition">
                    <form id="uploadForm2" enctype="multipart/form-data" class="space-y-0.5">
                        @csrf
                        <div class="text-green-600">
                            <i class="fas fa-file-excel text-xs"></i>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-800">File Danh sách học viên</h3>

                        <input type="file" name="file2" id="fileInput2"
                            class="w-full border border-gray-300 rounded px-0.5 py-0 text-xs focus:outline-none focus:ring-1 focus:ring-green-500"
                            accept=".xlsx,.xls,.csv">

                        <div class="flex items-center justify-center space-x-0.5 mt-0.5">
                            <button type="submit" id="uploadBtn2"
                                class="bg-green-600 text-white px-1.5 py-0.5 rounded text-xs font-semibold hover:bg-green-700 transition flex items-center">
                                <i class="fas fa-cloud-upload-alt  text-s"></i>Up
                            </button>

                            <div id="loadingSpinner2" class="loading flex items-center text-green-600 text-xs hidden">
                                <i class="fas fa-spinner fa-spin mr-0.5 text-xs"></i>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                document.getElementById('toggleUploadBtn').addEventListener('click', function () {
                    const container = document.getElementById('uploadContainer');
                    container.classList.toggle('hidden');
                });

                // Ẩn form khi click ra ngoài
                document.addEventListener('click', function (event) {
                    const container = document.getElementById('uploadContainer');
                    const toggleBtn = document.getElementById('toggleUploadBtn');

                    if (!container.contains(event.target) && !toggleBtn.contains(event.target)) {
                        container.classList.add('hidden');
                    }
                });
            </script>


        </div>

        <!-- Form Filter -->
        <form method="GET" action="{{ request()->url() }}" class="space-y-4 mt-6 border-t pt-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Filter theo khóa học -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-list mr-2 text-green-600"></i>Danh sách mã đăng kí
                    </label>
                    <textarea id="courseFilterTextarea" name="course_filter" value="{{ request('course_filter') }}"
                        rows="10" placeholder="Nhập các mã đăng kí "
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none font-mono text-sm"></textarea>
                    <div class="flex justify-between items-center mt-1">
                        <p class="text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Tối đa 150 mã đăng kí.
                        </p>
                        <p id="codeCount" class="text-xs text-gray-500">0 mã</p>
                    </div>
                </div>

                <!-- Filter theo phiên học -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt mr-1"></i> Mã đăng kí
                    </label>
                    <input type="text" name="session_filter" value="{{ request('session_filter') }}"
                        placeholder="Nhập mã phiên học..." list="sessionSuggestions"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Filter theo tên học viên -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-1"></i>Tên học viên
                    </label>
                    <input type="text" name="student_filter" value="{{ request('student_filter') }}"
                        placeholder="Nhập tên học viên..."
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Tìm kiếm theo tên học viên</p>
                </div>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit"
                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded transition duration-200">
                    <i class="fas fa-filter mr-1"></i>Áp dụng bộ lọc
                </button>
                <a href="{{ request()->url() }}"
                    class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded transition duration-200 text-center">
                    <i class="fas fa-redo mr-1"></i>Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Bảng đơn giản chỉ hiển thị tổng hợp -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Filter Section -->
        <div class="p-4 border-b bg-gray-50">
            <div class="flex flex-col md:flex-row gap-4 items-center">
                <div class="w-full md:w-64">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lọc theo mã đăng ký</label>
                    <input type="text" id="filterMaDangKi" placeholder="Nhập mã đăng ký..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="w-full md:w-64">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lọc theo trạng thái</label>
                    <select id="filterStatus"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Tất cả trạng thái</option>
                        <option value="DAT">ĐẠT</option>
                        <option value="KHONG DAT">KHÔNG ĐẠT</option>
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button id="resetFilter"
                        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition text-sm">
                        <i class="fas fa-redo mr-1"></i>Reset
                    </button>
                    <button id="exportBtn"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm">
                        <i class="fas fa-download mr-1"></i>Export
                    </button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="resultsTable">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left cursor-pointer sortable" data-sort="madangki">
                            Mã ĐK <i class="fas fa-sort ml-1"></i>
                        </th>
                        <th class="px-4 py-3 text-center cursor-pointer sortable" data-sort="name">
                            Tên <i class="fas fa-sort ml-1"></i>
                        </th>
                        <th class="px-4 py-3 text-center cursor-pointer sortable" data-sort="quangduong">
                            Quãng đường <i class="fas fa-sort ml-1"></i>
                        </th>
                        <th class="px-4 py-3 text-center cursor-pointer sortable" data-sort="giohoc">
                            Giờ học <i class="fas fa-sort ml-1"></i>
                        </th>
                        <th class="px-4 py-3 text-center cursor-pointer sortable" data-sort="quangduongdem">
                            Quãng đường đêm <i class="fas fa-sort ml-1"></i>
                        </th>
                        <th class="px-4 py-3 text-center cursor-pointer sortable" data-sort="nhandienthap">
                            Số phiên nhận diện thấp <i class="fas fa-sort ml-1"></i>
                        </th>
                        <th class="px-4 py-3 text-center cursor-pointer sortable" data-sort="thieuvantoc">
                            Số phiên thiếu vận tốc <i class="fas fa-sort ml-1"></i>
                        </th>
                        <th class="px-4 py-3 text-center cursor-pointer sortable" data-sort="phienngan">
                            Số phiên ngắn <i class="fas fa-sort ml-1"></i>
                        </th>
                        <th class="px-4 py-3 text-center cursor-pointer sortable" data-sort="status">
                            Trạng thái <i class="fas fa-sort ml-1"></i>
                        </th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @foreach($results as $madangki => $result)
                        <tr class="border-b hover:bg-gray-50" data-madangki="{{ $madangki }}"
                            data-status="{{ $result['thong_ke']['check'] }}">
                            <td class="px-4 py-3 font-bold text-blue-600">{{ $madangki }}</td>
                            <td class="px-4 py-3 text-center">{{ $result['thong_ke']['name'] ?? '-' }}</td>
                            <td class="px-4 py-3 text-center font-bold"
                                data-value="{{ $result['thong_ke']['tong_quang_duong'] }}">
                                {{ number_format($result['thong_ke']['tong_quang_duong'], 1) }}km
                            </td>
                            <td class="px-4 py-3 text-center font-bold" data-value="{{ $result['thong_ke']['tong_gio'] }}">
                                {{ number_format($result['thong_ke']['tong_gio'], 1) }}h
                            </td>
                            <td class="px-4 py-3 text-center font-bold"
                                data-value="{{ $result['thong_ke']['tong_quang_duong_dem'] }}">
                                {{ number_format($result['thong_ke']['tong_quang_duong_dem'], 1) }}km
                            </td>
                            <td class="px-4 py-3 text-center" data-value="{{ $result['thong_ke']['nhan_dien_thap'] }}">
                                {{ number_format($result['thong_ke']['nhan_dien_thap'], 1) }}
                            </td>
                            <td class="px-4 py-3 text-center" data-value="{{ $result['thong_ke']['thieu_van_toc'] }}">
                                {{ number_format($result['thong_ke']['thieu_van_toc'], 1) }}
                            </td>
                            <td class="px-4 py-3 text-center" data-value="{{ $result['thong_ke']['phien_ngan'] }}">
                                {{ number_format($result['thong_ke']['phien_ngan'], 1) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($result['thong_ke']['check'] == 'DAT')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">
                                        {{ $result['thong_ke']['check'] }}
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">
                                        {{ $result['thong_ke']['check'] }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination/Info -->
        <div class="p-4 border-t bg-gray-50 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Hiển thị <span id="visibleCount">{{ count($results) }}</span> trên tổng số {{ count($results) }} kết quả
            </div>
            <div class="text-sm text-gray-600">
                <span id="datCount" class="text-green-600 font-semibold"></span> |
                <span id="khongDatCount" class="text-red-600 font-semibold"></span>
            </div>
        </div>
    </div>

    <hr>
    <!-- Hoặc với class Tailwind -->
    <hr class="my-4 border-gray-300">

    <!-- Statistics Labels -->
    {{-- <div class="flex flex-wrap gap-4 mb-6">
        <!-- Label 1 -->
        <div class="flex items-center bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm">
            <div>
                <div class="text-sm text-gray-500">Học viên hạng</div>
                <div class="text-xl font-bold text-gray-800"> {{ is_string($loaiKhoaHoc) ? $loaiKhoaHoc :
                    ($loaiKhoaHoc->loai_khoa_hoc ?? 'Chưa có dữ liệu') }}</div>
            </div>
        </div>

        <!-- Label 2 -->
        <div class="flex items-center bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm">
            <div>
                <div class="text-sm text-gray-500">Tổng quãng đường</div>
                <div class="text-xl font-bold text-gray-800">{{ $tongQuangDuong ? number_format($tongQuangDuong, 1) . '
                    km' : '0 km' }}</div>
            </div>
        </div>


        <div class="flex items-center bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm">
            <div>
                <div class="text-sm text-gray-500">Tổng giờ đêm</div>
                <div class="text-xl font-bold text-gray-800">{{ $tongGiodem ? number_format($tongGiodem, 1) . ' km' : '0
                    km' }}</div>
            </div>
        </div>

        <div class="flex items-center bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm">
            <div>
                <div class="text-sm text-gray-500">Tổng quãng đường đêm</div>
                <div class="text-xl font-bold text-gray-800">{{ $tong_quang_duong_dem ?
                    number_format($tong_quang_duong_dem, 1) . ' km' : '0 km' }}</div>
            </div>
        </div>
        <!-- Label 3 -->
        <div class="flex items-center bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm">
            <div>
                <div class="text-sm text-gray-500">Giờ học</div>
                <div class="text-xl font-bold text-gray-800">{{ $tongGio ? number_format($tongGio, 1) . 'h' : '0 h' }}
                </div>
            </div>
        </div>

        <div class="flex items-center bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm">
            <div>
                <div class="text-sm text-gray-500">Giáo viên</div>
                <div class="text-xl font-bold text-gray-800">{{ is_string($tenGiaoVien) ? $tenGiaoVien :
                    ($tenGiaoVien->giao_vien ?? 'Chưa có dữ liệu') }}</div>
            </div>
        </div>
        <div class="flex items-center bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm">
            <div>
                <div class="text-sm text-gray-500">xe B2</div>
                <div class="text-xl font-bold text-gray-800">{{ is_string($xeB2) ? $xeB2 : ($xeB2->xeB2 ?? 'Chưa có dữ
                    liệu') }}</div>
            </div>
        </div>
    </div>
    <div class="flex items-center bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm">
        <div>
            <div class="text-sm text-gray-500">xe B1</div>
            <div class="text-xl font-bold text-gray-800">{{ is_string($xeB1) ? $xeB1 : ($xeB1->xeB1 ?? 'Chưa có dữ
                liệu') }}</div>
        </div>
    </div>
    </div> --}}
    <div class="flex flex-col lg:flex-row gap-8 mb-8">
        <!-- Bảng 1 -->
        <div class="flex-1">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                <div class="bg-gradient-to-r from-gray-800 to-gray-700 px-6 py-4">
                    <h3 class="text-xl font-bold text-white text-center">
                        <i class="fas fa-user-graduate mr-3"></i>
                        HỌC VIÊN HẠNG {{ is_string($loaiKhoaHoc) ? $loaiKhoaHoc : ($loaiKhoaHoc->loai_khoa_hoc ?? '') }}
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-gray-100 to-gray-200">
                                <th
                                    class="px-6 py-4 border border-gray-300 text-center text-base font-bold text-gray-800 uppercase tracking-wide">
                                    {{ is_string($loaiKhoaHoc) ? $loaiKhoaHoc : ($loaiKhoaHoc->loai_khoa_hoc ?? '') }}
                                </th>
                                <th
                                    class="px-6 py-4 border border-gray-300 text-center text-base font-bold text-gray-800 uppercase tracking-wide">
                                    TỔNG</th>
                                <th
                                    class="px-6 py-4 border border-gray-300 text-center text-base font-bold text-gray-800 uppercase tracking-wide">
                                    PHIÊN NGÀY</th>
                                <th
                                    class="px-6 py-4 border border-gray-300 text-center text-base font-bold text-gray-800 uppercase tracking-wide">
                                    PHIÊN ĐÊM</th>
                                <th
                                    class="px-6 py-4 border border-gray-300 text-center text-base font-bold text-gray-800 uppercase tracking-wide">
                                    PHIÊN B11</th>
                                <th
                                    class="px-6 py-4 border border-gray-300 text-center text-base font-bold text-gray-800 uppercase tracking-wide">
                                    NGHỈ</th>
                                <th
                                    class="px-6 py-4 border border-gray-300 text-center text-base font-bold text-gray-800 uppercase tracking-wide">
                                    LOẠI</th>
                                <th
                                    class="px-6 py-4 border border-gray-300 text-center text-base font-bold text-gray-800 uppercase tracking-wide">
                                    PHIÊN</th>
                                <th
                                    class="px-6 py-4 border border-gray-300 text-center text-base font-bold text-gray-800 uppercase tracking-wide">
                                    THIẾU VẬN TỐC</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <!-- Dòng Quãng đường -->
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-semibold text-gray-900 bg-gray-50">
                                    QUÃNG ĐƯỜNG</td>
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-bold text-blue-700">
                                    {{ $tongQuangDuong ? number_format($tongQuangDuong, 1) . ' km' : '0 km' }}
                                </td>
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-semibold text-green-600">
                                    {{ ($tongQuangDuong - $tong_quang_duong_dem) ? number_format($tongQuangDuong - $tong_quang_duong_dem, 1) . ' km' : '0 km' }}
                                </td>
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-semibold text-purple-600">
                                    {{ $tong_quang_duong_dem ? number_format($tong_quang_duong_dem, 1) . ' km' : '0 km' }}
                                </td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">
                                    {{ $tong_quang_duong_b1 ? number_format($tong_quang_duong_b1, 1) . ' km' : '0 km' }}
                                </td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">
                                    {{ $count ? number_format($count, 1) . '' : '0 phiên' }}
                                </td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">
                                    {{ $count2 ? number_format($count2, 1) . '' : '0 phiên' }}
                                </td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">
                                    {{ $count3 ? number_format($count3, 1) . '' : '0 phiên' }}
                                </td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">
                                    {{ $count4 ? number_format($count4, 1) . '' : '0 phiên' }}
                                </td>
                            </tr>

                            <!-- Dòng Số giờ chạy -->
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-semibold text-gray-900 bg-gray-50">
                                    SỐ GIỜ CHẠY</td>
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-bold text-blue-700">
                                    {{ $tongGio ? number_format($tongGio, 1) . 'h' : '0 h' }}
                                </td>
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-semibold text-green-600">
                                    {{ ($tongGio - $tongGiodem) ? number_format($tongGio - $tongGiodem, 1) . 'h' : '0 h' }}
                                </td>
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-semibold text-purple-600">
                                    {{ $tongGiodem ? number_format($tongGiodem, 1) . 'h' : '0 h' }}
                                </td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">
                                    {{ $tong_thoi_gian_b1 ? number_format($tong_thoi_gian_b1, 1) . 'h' : '0 h' }}
                                </td>

                            </tr>

                            <!-- Dòng Số phiên học -->
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-semibold text-gray-900 bg-gray-50">
                                    SỐ PHIÊN HỌC</td>
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-bold text-blue-700">
                                    {{ $soLuongKhoaHoc ?? 0 }}
                                </td>
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-semibold text-green-600">
                                    -</td>
                                <td
                                    class="px-6 py-4 border border-gray-200 text-center text-lg font-semibold text-purple-600">
                                    -</td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">-</td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">-</td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">-</td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">-</td>
                                <td class="px-6 py-4 border border-gray-200 text-center text-lg text-gray-500">-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Bảng 2 -->
        <div class="flex-1">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                <div class="bg-gradient-to-r from-gray-800 to-gray-700 px-6 py-4">
                    <h3 class="text-xl font-bold text-white text-center">
                        <i class="fas fa-database mr-3"></i>
                        DỮ LIỆU NGUỒN
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-gray-100 to-gray-200">
                                <th
                                    class="px-8 py-5 border border-gray-300 text-center text-lg font-bold text-gray-800 uppercase tracking-wide">
                                    GIÁO VIÊN</th>
                                <th
                                    class="px-8 py-5 border border-gray-300 text-center text-lg font-bold text-gray-800 uppercase tracking-wide">
                                    XE B2</th>
                                <th
                                    class="px-8 py-5 border border-gray-300 text-center text-lg font-bold text-gray-800 uppercase tracking-wide">
                                    XE B1</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td
                                    class="px-8 py-6 border border-gray-200 text-center text-xl font-bold text-gray-900 bg-blue-50">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-chalkboard-teacher text-2xl text-blue-600 mb-2"></i>
                                        <span>{{ $tenGiaoVien ?? 'Chưa có thông tin' }}</span>
                                    </div>
                                </td>
                                <td
                                    class="px-8 py-6 border border-gray-200 text-center text-xl font-bold text-gray-900 bg-green-50">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-car text-2xl text-green-600 mb-2"></i>
                                        <span>{{ $xeB2 ?? 'Chưa có thông tin' }}</span>
                                    </div>
                                </td>
                                <td
                                    class="px-8 py-6 border border-gray-200 text-center text-xl font-bold text-gray-900 bg-yellow-50">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-car-side text-2xl text-yellow-600 mb-2"></i>
                                        <span>{{ $xeB1 ?? 'Chưa có thông tin' }}</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Thêm thông tin bổ sung -->
                {{-- <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="bg-white rounded-lg p-3 shadow-sm">
                            <div class="text-sm text-gray-500 font-medium">KHÓA HỌC</div>
                            <div class="text-lg font-bold text-gray-800">{{ $khoaHoc ?? 'Chưa có thông tin' }}</div>
                        </div>
                        <div class="bg-white rounded-lg p-3 shadow-sm">
                            <div class="text-sm text-gray-500 font-medium">MÃ ĐĂNG KÝ</div>
                            <div class="text-lg font-bold text-gray-800">{{ $maDangKi ?? 'Chưa có thông tin' }}</div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
    <!-- Data Preview Section -->
    <div id="previewSection">
        @if(session('show_preview') || (isset($excelData) && !empty($excelData)))
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-table mr-2"></i>Dữ liệu sau khi lọc
                    <span class="text-sm text-gray-600 ml-2">({{ count($excelData) }} dòng)</span>
                </h2>

                @if(!empty($excelData))
                    <div class="table-container border rounded">
                        <div class="table-scroll">
                            <table class="w-full bg-white text-s">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-1 py-1 border text-left">STT</th>
                                        <th class="px-1 py-1 border text-left">Tỉ lệ nhận diện</th>
                                        <th class="px-1 py-1 border text-left">Ngày bắt đầu</th>
                                        <th class="px-1 py-1 border text-left">Giờ bắt đầu</th>
                                        <th class="px-1 py-1 border text-left">Ngày kết thúc</th>
                                        {{-- <th class="px-1 py-1 border text-left">Giờ kết thúc</th> --}}
                                        <th class="px-1 py-1 border text-left">Thời gian kết thúc</th>
                                        <th class="px-1 py-1 border text-left">Thời gian thực hành</th>
                                        <th class="px-1 py-1 border text-left">Quãng đường</th>
                                        <th class="px-1 py-1 border text-left">Mã học viên</th>
                                        <th class="px-1 py-1 border text-left">Tên học viên</th>
                                        <th class="px-1 py-1 border text-left">Mã khóa học</th>
                                        <th class="px-1 py-1 border text-left">Tên khóa học</th>
                                        {{-- <th class="px-1 py-1 border text-left">Loại khóa học</th> --}}
                                        <th class="px-1 py-1 border text-left">Tên giáo viên</th>
                                        {{-- <th class="px-1 py-1 border text-left">Mã giáo viên</th> --}}
                                        <th class="px-1 py-1 border text-left">Biển số xe</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(array_slice($excelData, 0, 100) as $index => $row)
                                        <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}">
                                            <td class="px-1 py-1 border">{{ $row->stt ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->ti_le_nhan_dien ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->ngay_bat_dau ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->gio_bat_dau ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->ngay_ket_thuc ?? '' }}</td>
                                            {{-- <td class="px-1 py-1 border">{{ $row->gio_ket_thuc ?? '' }}</td> --}}
                                            <td class="px-1 py-1 border">{{ $row->timeTo ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->thoi_gian_thuc_hanh ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->quang_duong ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->ma_hoc_vien ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->ten_hoc_vien ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->ma_khoa_hoc ?? '' }}</td>
                                            <td class="px-1 py-1 border">{{ $row->ten_khoa_hoc ?? '' }}</td>
                                            {{-- <td class="px-1 py-1 border">{{ $row->loai_khoa_hoc ?? '' }}</td> --}}
                                            <td class="px-1 py-1 border">{{ $row->ten_giao_vien ?? '' }}</td>
                                            {{-- <td class="px-1 py-1 border">{{ $row->ma_giao_vien ?? '' }}</td> --}}
                                            <td class="px-1 py-1 border">{{ $row->bien_so_xe ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4 text-sm text-gray-600">
                        <i class="fas fa-info-circle mr-1"></i>
                        Đang hiển thị {{ min(100, count($excelData)) }} dòng đầu tiên.
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-file-excel text-4xl mb-4 text-gray-300"></i>
                        <p>Chưa có dữ liệu. Vui lòng upload file Excel để xem trước.</p>
                    </div>
                @endif
            </div>
        @endif
    </div>
    </div>

    <script>

        $(document).ready(function () {
            // Xử lý form upload file 1
            $('#uploadForm1').on('submit', function (e) {
                e.preventDefault();
                uploadFile(this, '#uploadBtn1', '#loadingSpinner1', 'file1', '{{ route("dat.process.file1") }}');
            });

            // Xử lý form upload file 2
            $('#uploadForm2').on('submit', function (e) {
                e.preventDefault();
                uploadFile(this, '#uploadBtn2', '#loadingSpinner2', 'file2', '{{ route("dat.process.file2") }}');
            });

            // Hàm chung để upload file
            function uploadFile(form, btnSelector, spinnerSelector, fileType, url) {
                var formData = new FormData(form);
                var fileInput = $(form).find('input[type="file"]')[0];

                if (!fileInput.files[0]) {
                    showFlashMessage('error', 'Vui lòng chọn file ' + fileType);
                    return;
                }

                // Hiển thị loading
                $(spinnerSelector).show();
                $(btnSelector).prop('disabled', true);

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        $(spinnerSelector).hide();
                        $(btnSelector).prop('disabled', false);

                        if (response.success) {
                            // Cập nhật bảng dữ liệu
                            updateDataTable(response.data);
                            showFlashMessage('success', response.message);

                            // Hiển thị thống kê
                            showUploadStats(response.stats, fileType);
                        } else {
                            showFlashMessage('error', response.message);
                        }
                    },
                    error: function (xhr) {
                        $(spinnerSelector).hide();
                        $(btnSelector).prop('disabled', false);

                        var errorMessage = 'Có lỗi xảy ra khi upload file ' + fileType;
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        showFlashMessage('error', errorMessage);
                    }
                });
            }
            document.querySelectorAll('input[type="file"]').forEach(input => {
                input.addEventListener('change', function () {
                    if (this.files.length > 0) {
                        this.parentElement.classList.add('ring-2', 'ring-blue-500');
                        setTimeout(() => {
                            this.parentElement.classList.remove('ring-2', 'ring-blue-500');
                        }, 1000);
                    }
                });
            });
            // Hàm cập nhật bảng dữ liệu
            function updateDataTable(data) {
                var tbody = $('#dataTable tbody');
                tbody.empty();

                if (data.length === 0) {
                    tbody.html('<tr><td colspan="17" class="text-center py-4 text-gray-500">Không có dữ liệu</td></tr>');
                    return;
                }

                $.each(data, function (index, row) {
                    var tr = $('<tr>').addClass(index % 2 === 0 ? 'bg-white' : 'bg-gray-50');

                    tr.append('<td class="px-1 py-1 border">' + (row.stt || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.ti_le_nhan_dien || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.ngay_bat_dau || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.gio_bat_dau || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.ngay_ket_thuc || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.gio_ket_thuc || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.timeTo || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.thoi_gian_thuc_hanh || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.quang_duong || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.ma_hoc_vien || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.ten_hoc_vien || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.ma_khoa_hoc || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.ten_khoa_hoc || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.loai_khoa_hoc || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.ten_giao_vien || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.ma_giao_vien || '') + '</td>');
                    tr.append('<td class="px-1 py-1 border">' + (row.bien_so_xe || '') + '</td>');

                    tbody.append(tr);
                });
            }

            // Hàm hiển thị thống kê upload
            function showUploadStats(stats, fileType) {
                var statsHtml = '<div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded mb-4">' +
                    '<i class="fas fa-chart-bar mr-2"></i>' +
                    '<strong>Thống kê ' + fileType + ':</strong> ' +
                    'Đã lưu: ' + stats.saved_count + ' | ' +
                    'Bỏ qua: ' + stats.skipped_count + ' | ' +
                    'Lỗi: ' + stats.error_count +
                    '</div>';

                $('#flash-messages').append(statsHtml);
            }

            // Hàm hiển thị flash message
            function showFlashMessage(type, message) {
                var icon = '';
                var bgColor = '';

                switch (type) {
                    case 'success':
                        icon = 'fa-check-circle';
                        bgColor = 'bg-green-50 border-green-200 text-green-700';
                        break;
                    case 'error':
                        icon = 'fa-exclamation-circle';
                        bgColor = 'bg-red-50 border-red-200 text-red-700';
                        break;
                }

                var flashHtml = '<div class="' + bgColor + ' px-4 py-3 rounded mb-4">' +
                    '<i class="fas ' + icon + ' mr-2"></i>' + message +
                    '</div>';

                $('#flash-messages').html(flashHtml);

                setTimeout(function () {
                    $('#flash-messages').empty();
                }, 5000);
            }
        });
    </script>
    <script>
        // Đếm số mã đã nhập
        document.getElementById('courseFilterTextarea').addEventListener('input', function () {
            const codes = this.value.split('\n').filter(code => code.trim() !== '');
            document.getElementById('codeCount').textContent = codes.length + ' mã';
        });

        // Hiển thị số mã khi tải trang
        document.addEventListener('DOMContentLoaded', function () {
            const textarea = document.getElementById('courseFilterTextarea');
            const codes = textarea.value.split('\n').filter(code => code.trim() !== '');
            document.getElementById('codeCount').textContent = codes.length + ' mã';
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterMaDangKi = document.getElementById('filterMaDangKi');
            const filterStatus = document.getElementById('filterStatus');
            const resetFilter = document.getElementById('resetFilter');
            const tableBody = document.getElementById('tableBody');
            const rows = tableBody.getElementsByTagName('tr');
            const visibleCount = document.getElementById('visibleCount');
            const datCount = document.getElementById('datCount');
            const khongDatCount = document.getElementById('khongDatCount');

            let currentSort = { column: null, direction: 'asc' };

            // Đếm số lượng ban đầu
            updateCounters();

            // Filter theo mã đăng ký
            filterMaDangKi.addEventListener('input', filterTable);

            // Filter theo trạng thái
            filterStatus.addEventListener('change', filterTable);

            // Reset filter
            resetFilter.addEventListener('click', function () {
                filterMaDangKi.value = '';
                filterStatus.value = '';
                filterTable();
            });

            // Sort table
            document.querySelectorAll('.sortable').forEach(header => {
                header.addEventListener('click', function () {
                    const column = this.dataset.sort;
                    sortTable(column);
                });
            });

            function filterTable() {
                const madangkiFilter = filterMaDangKi.value.toLowerCase();
                const statusFilter = filterStatus.value;

                let visibleRows = 0;
                let dat = 0;
                let khongDat = 0;

                for (let row of rows) {
                    const madangki = row.dataset.madangki.toLowerCase();
                    const status = row.dataset.status;

                    const matchMaDangKi = madangki.includes(madangkiFilter);
                    const matchStatus = !statusFilter || status === statusFilter;

                    if (matchMaDangKi && matchStatus) {
                        row.style.display = '';
                        visibleRows++;
                        if (status === 'DAT') dat++;
                        else khongDat++;
                    } else {
                        row.style.display = 'none';
                    }
                }

                visibleCount.textContent = visibleRows;
                datCount.textContent = `ĐẠT: ${dat}`;
                khongDatCount.textContent = `KHÔNG ĐẠT: ${khongDat}`;
            }

            function sortTable(column) {
                const rowsArray = Array.from(rows);

                // Xác định hướng sort
                if (currentSort.column === column) {
                    currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSort.column = column;
                    currentSort.direction = 'asc';
                }

                // Cập nhật icon sort
                document.querySelectorAll('.sortable i').forEach(icon => {
                    icon.className = 'fas fa-sort ml-1';
                });

                const currentHeader = document.querySelector(`[data-sort="${column}"] i`);
                currentHeader.className = currentSort.direction === 'asc'
                    ? 'fas fa-sort-up ml-1'
                    : 'fas fa-sort-down ml-1';

                // Sort rows
                rowsArray.sort((a, b) => {
                    let aValue, bValue;

                    switch (column) {
                        case 'madangki':
                            aValue = a.dataset.madangki;
                            bValue = b.dataset.madangki;
                            break;
                        case 'name':
                            aValue = a.cells[1].textContent;
                            bValue = b.cells[1].textContent;
                            break;
                        case 'status':
                            aValue = a.dataset.status;
                            bValue = b.dataset.status;
                            break;
                        default:
                            // Các cột số
                            aValue = parseFloat(a.querySelector(`td[data-value]`).dataset.value) || 0;
                            bValue = parseFloat(b.querySelector(`td[data-value]`).dataset.value) || 0;
                    }

                    if (currentSort.direction === 'asc') {
                        return aValue > bValue ? 1 : -1;
                    } else {
                        return aValue < bValue ? 1 : -1;
                    }
                });

                // Cập nhật table
                rowsArray.forEach(row => tableBody.appendChild(row));
            }

            function updateCounters() {
                let dat = 0;
                let khongDat = 0;

                for (let row of rows) {
                    if (row.dataset.status === 'DAT') dat++;
                    else khongDat++;
                }

                datCount.textContent = `ĐẠT: ${dat}`;
                khongDatCount.textContent = `KHÔNG ĐẠT: ${khongDat}`;
            }

            // Export function
            document.getElementById('exportBtn').addEventListener('click', function () {
                // Code export CSV/Excel sẽ thêm ở đây
                alert('Tính năng export sẽ được thêm sau!');
            });
        });
    </script>

</body>

</html>