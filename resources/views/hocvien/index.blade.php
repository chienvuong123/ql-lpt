<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách học viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px 12px;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .status-badge {
            font-size: 0.75em;
            padding: 4px 8px;
        }

        .action-buttons .btn {
            padding: 4px 8px;
            font-size: 0.875rem;
        }
    </style>

    <style>
        .filter-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 1px solid #dee2e6;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }
    </style>
    <style>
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
        }

        .loading-spinner {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>

<body>


    {{-- @include(view: 'views.partials.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main> --}}
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0 text-primary">
                        <i class="fas fa-users me-2"></i>DANH SÁCH HỌC VIÊN
                    </h1>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary">
                            <i class="fas fa-download me-1"></i> Xuất Excel
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Thêm mới
                        </button>
                    </div>
                </div>
                <p class="text-muted mt-2">Tổng số: {{ count($danhSachHocVien) }} học viên</p>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ request()->url() }}" class="row g-3 align-items-end">
                            <!-- Filter theo tên -->
                            <div class="col-md-4">
                                <label for="filter_ten" class="form-label">Tìm theo tên</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="filter_ten" name="ten"
                                        placeholder="Nhập tên học viên..." value="{{ request()->get('ten') }}">
                                </div>
                            </div>

                            <!-- Filter theo khóa học -->
                            <div class="col-md-4">
                                <label for="filter_khoahoc" class="form-label">Khóa học</label>
                                <input type="text" class="form-control" id="filter_khoahoc" name="khoahoc"
                                    placeholder="Nhập khóa học" value="{{ request()->get('khoahoc') }}">
                            </div>

                            <!-- Nút hành động -->
                            <div class="col-md-4">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter me-1"></i> Lọc
                                    </button>
                                    <a href="{{ request()->url() }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-refresh me-1"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th width="50">STT</th>
                            <th width="120">Mã ĐK</th>
                            <th width="120">Họ và tên</th>
                            <th width="120">Ngày sinh</th>
                            <th width="150">CMND/CCCD</th>
                            <th width="100" class="text-center">Ảnh</th>
                            <th width="20">Hạng</th>
                            <th width="50">Thời gian</th>
                            <th width="120">Quãng đường</th>
                            <th width="100">Ban đêm</th>
                            <th width="120" class="text-center">Trạng thái</th>
                            <th width="100" class="text-center">Thao tác</th>


                        </tr>
                    </thead>
                    <tbody>
                        @forelse($danhSachHocVien as $index => $hocVien)
                            <tr>
                                <td class="fw-bold text-center">{{ $hocVien['STT'] ?? $index + 1 }}</td>
                                <td>
                                    <span class="fw-bold text-primary">{{ $hocVien['MaDK'] ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <span class="text-white fw-bold">
                                                    {{ substr($hocVien['HoTen'] ?? 'N', 0, 1) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $hocVien['HoTen'] ?? 'Chưa có tên' }}</div>
                                            <small class="text-muted">{{ $hocVien['MaCSDT'] ?? '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if(isset($hocVien['NgaySinh']))
                                        {{ \Carbon\Carbon::parse($hocVien['NgaySinh'])->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <code>{{ $hocVien['SoCMT'] ?? 'N/A' }}</code>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            @if(isset($hocVien['srcAvatar']) && Str::startsWith($hocVien['srcAvatar'], 'data:image'))
                                                <img src="{{ $hocVien['srcAvatar'] }}" alt="Avatar {{ $hocVien['HoTen'] }}"
                                                    class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;"
                                                    loading="lazy">
                                            @else
                                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px;">
                                                    <span class="text-white fw-bold">
                                                        {{ substr($hocVien['HoTen'] ?? 'N', 0, 1) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        {{-- <div>
                                            <div class="fw-bold">{{ $hocVien['HoTen'] ?? 'Chưa có tên' }}</div>
                                            <small class="text-muted">{{ $hocVien['MaCSDT'] ?? '' }}</small>
                                        </div> --}}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info status-badge">{{ $hocVien['HangGPLX'] ?? 'B' }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">{{ $hocVien['TongTGFont'] ?? '0h00' }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-primary">
                                        {{ isset($hocVien['TongQuangDuong']) ? number_format($hocVien['TongQuangDuong'], 1) : '0' }}
                                        km
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $hocVien['TGBanDemFont'] ?? '0h00' }}<br>
                                        {{ isset($hocVien['QuangDuongBanDem']) ? number_format($hocVien['QuangDuongBanDem'], 1) : '0' }}
                                        km
                                    </small>
                                </td>
                                <td class="text-center">
                                    {{ $hocVien['note'] ?? '' }}
                                </td>
                                <td class="text-center action-buttons">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-primary" title="Xem ảnh hành trình"
                                            onclick="xemAnhHanhTrinh('{{ $hocVien['MaDK'] }}', '{{ $hocVien['HoTen'] }}')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="printReport()" class="btn btn-primary">
                                            In Báo Cáo
                                        </button>

                                    </div>


                                </td>



                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-2x mb-3"></i>
                                        <p class="mb-0">Không có dữ liệu học viên</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Phân trang -->
        @if(isset($pagination) && count($danhSachHocVien) > 0)
            @php
                $currentPage = $pagination['current_page'] ?? $pagination['page'] ?? $pagination['trang_hien_tai'] ?? 1;
                $totalPages = $pagination['total_pages'] ?? $pagination['total_pages'] ?? $pagination['tong_trang'] ?? 1;
                $hasNextPage = $pagination['has_next'] ?? $pagination['next_page'] ?? ($currentPage < $totalPages);
                $hasPrevPage = $pagination['has_prev'] ?? $pagination['prev_page'] ?? ($currentPage > 1);
            @endphp

            <div class="row mt-4">
                <div class="col-md-6">
                    <p class="text-muted">
                        Hiển thị {{ count($danhSachHocVien) }} học viên
                        @if(isset($pagination['total_records']))
                            / Tổng {{ $pagination['total_records'] }} học viên
                        @endif
                    </p>
                </div>
                <div class="col-md-6">
                    <nav aria-label="Page navigation" class="float-end">
                        <ul class="pagination justify-content-center mb-0">
                            <!-- Nút Trước -->
                            @if($hasPrevPage)
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?page={{ $currentPage - 1 }}&{{ http_build_query(request()->except('page')) }}">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                                </li>
                            @endif

                            <!-- Các số trang -->
                            @for($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++)
                                <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                                    <a class="page-link"
                                        href="?page={{ $i }}&{{ http_build_query(request()->except('page')) }}">{{ $i }}</a>
                                </li>
                            @endfor

                            <!-- Nút Sau -->
                            @if($hasNextPage)
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?page={{ $currentPage + 1 }}&{{ http_build_query(request()->except('page')) }}">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
        @endif
    </div>

    <div class="modal fade" id="chiTietModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle me-2"></i>
                        Chi Tiết Ảnh Hành Trình
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalBody">
                    <!-- Nội dung sẽ được thêm bằng JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Thêm hiệu ứng hover cho các hàng
        document.addEventListener('DOMContentLoaded', function () {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('click', function () {
                    // Xóa highlight từ các hàng khác
                    rows.forEach(r => r.classList.remove('table-active'));
                    // Thêm highlight cho hàng được click
                    this.classList.add('table-active');
                });
            });
        });
    </script>
    <script>
        // Biến toàn cục để kiểm tra Google Maps đã load chưa
        let isGoogleMapsLoaded = false;
        let googleMapsLoadCallbacks = [];

        /**
         * Hàm xem ảnh hành trình - nhận mảng dữ liệu
         */
        function xemAnhHanhTrinh(maDK, hoTen) {
            console.log('🎯 Đang gọi ảnh hành trình:', { maDK, hoTen });

            showLoading('Đang tải dữ liệu hành trình...');

            // Gọi API
            fetch(`/anh-hanh-trinh/${maDK}`)
                .then(response => response.json())
                .then(result => {
                    hideLoading();

                    if (result.success) {
                        console.log('✅ API thành công - Data:', result.data);

                        // NHẬN MẢNG DỮ LIỆU TỪ API
                        const hanhTrinhData = result.data;

                        // HIỂN THỊ MODAL VỚI MẢNG DỮ LIỆU
                        displayHanhTrinhModal(hanhTrinhData, hoTen, maDK);

                    } else {
                        console.error('❌ API lỗi:', result.error);
                        showError('Lỗi: ' + (result.error || 'Không thể tải dữ liệu hành trình'));
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('💥 Fetch error:', error);
                    showError('Lỗi kết nối: ' + error.message);
                });
        }

        /**
         * Hiển thị modal với mảng dữ liệu hành trình
         */
        function displayHanhTrinhModal(hanhTrinhData, hoTen, maDK) {
            // LẤY MẢNG DỮ LIỆU TỪ DỮ LIỆU
            const locations = hanhTrinhData.Data || [];
            const totalCount = hanhTrinhData.total_count || 0;

            console.log('🗺️ Data for modal:', {
                totalLocations: totalCount,
                locationsArray: locations,
                arrayLength: locations.length
            });

            // Lọc ra các điểm có tọa độ
            const locationsWithCoords = locations.filter(loc => loc.KinhDo && loc.VyDo);

            // TẠO HTML MODAL
            const modalHtml = `
            <div class="modal fade" id="hanhTrinhModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-route me-2"></i>
                                Hành Trình - ${hoTen}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Thông tin tổng quan -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <p><strong>Mã ĐK:</strong> ${maDK}</p>
                                            <p><strong>Họ tên:</strong> ${hoTen}</p>
                                            <p><strong>Số điểm có tọa độ:</strong> ${locationsWithCoords.length}</p>
                                            <p><strong>Tổng số bản ghi:</strong> ${totalCount}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <button class="btn btn-success w-100 mb-2" onclick="showAllLocationsOnMap(${JSON.stringify(locationsWithCoords).replace(/"/g, '&quot;')})">
                                                        <i class="fas fa-map-marked-alt me-2"></i>
                                                        Xem tất cả vị trí
                                                    </button>
                                                </div>
                                                <div class="col-md-6">
                                                    <button class="btn btn-info w-100 mb-2" onclick="showRouteOnMap(${JSON.stringify(locationsWithCoords).replace(/"/g, '&quot;')})">
                                                        <i class="fas fa-road me-2"></i>
                                                        Xem lộ trình
                                                    </button>
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                Hiển thị ${locationsWithCoords.length} điểm có tọa độ trên bản đồ
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Bản đồ hiển thị -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-map me-2"></i>
                                                Bản đồ hành trình
                                            </h6>
                                        </div>
                                        <div class="card-body p-0">
                                            <div id="mainMapContainer" style="height: 500px; width: 100%; border-radius: 0 0 8px 8px;">
                                                <div class="d-flex justify-content-center align-items-center h-100 bg-light">
                                                    <div class="text-center">
                                                        <div class="spinner-border text-primary mb-2" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                        <p>Đang tải bản đồ...</p>
                                                        <button class="btn btn-primary btn-sm mt-2" onclick="initializeMainMap(${JSON.stringify(locationsWithCoords).replace(/"/g, '&quot;')})">
                                                            Tải bản đồ
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Danh sách tọa độ -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-list me-2"></i>
                                                Danh sách tọa độ (${locationsWithCoords.length} điểm)
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            ${generateCoordinatesList(locationsWithCoords)}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i> Đóng
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

            // Xóa modal cũ nếu có
            const oldModal = document.getElementById('hanhTrinhModal');
            if (oldModal) {
                oldModal.remove();
            }

            // Thêm modal mới
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Hiển thị modal
            const modal = new bootstrap.Modal(document.getElementById('hanhTrinhModal'));
            modal.show();

            // Load Google Maps API và khởi tạo bản đồ chính
            loadGoogleMapsAPI()
                .then(() => {
                    initializeMainMap(locationsWithCoords);
                })
                .catch(error => {
                    console.error('❌ Cannot load Google Maps:', error);
                    document.getElementById('mainMapContainer').innerHTML = `
                    <div class="d-flex justify-content-center align-items-center h-100 bg-light">
                        <div class="text-center text-danger">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <p>Không thể tải bản đồ</p>
                            <p class="small">${error.message}</p>
                        </div>
                    </div>
                `;
                });
        }

        /**
         * Tạo danh sách tọa độ - ĐÃ SỬA LỖI forEach
         */
        function generateCoordinatesList(locationsArray) {
            if (!locationsArray || locationsArray.length === 0) {
                return `
                <div class="text-center py-3">
                    <i class="fas fa-map-marker-alt fa-2x text-muted mb-2"></i>
                    <p class="text-muted">Không có tọa độ để hiển thị</p>
                </div>
            `;
            }

            // SỬA LỖI: Sử dụng .map() để xử lý mảng
            const tableRows = locationsArray.map((location, index) => {
                const thoiGian = formatDateTime(location.ThoiGian);
                return `
                <tr>
                    <td>${index + 1}</td>
                    <td>${thoiGian}</td>
                    <td>${location.BienSo || 'N/A'}</td>
                    <td>${location.KinhDo}</td>
                    <td>${location.VyDo}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" 
                                onclick="focusOnLocation(${location.KinhDo}, ${location.VyDo}, '${location.BienSo.replace(/'/g, "\\'")}')">
                            <i class="fas fa-crosshairs"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-success ms-1" 
                                onclick="copyCoordinates(${location.KinhDo}, ${location.VyDo})">
                            <i class="fas fa-copy"></i>
                        </button>
                    </td>
                </tr>
            `;
            }).join(''); // QUAN TRỌNG: .join('') để nối tất cả thành chuỗi

            return `
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Thời gian</th>
                            <th>Biển số</th>
                            <th>Kinh độ</th>
                            <th>Vĩ độ</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${tableRows}
                    </tbody>
                </table>
            </div>
        `;
        }

        /**
         * Khởi tạo bản đồ chính - ĐÃ SỬA forEach
         */
        function initializeMainMap(locations) {
            const mapContainer = document.getElementById('mainMapContainer');

            if (locations.length === 0) {
                mapContainer.innerHTML = `
                <div class="d-flex justify-content-center align-items-center h-100 bg-light">
                    <div class="text-center text-muted">
                        <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                        <h5>Không có tọa độ</h5>
                        <p>Không có điểm nào có tọa độ để hiển thị trên bản đồ</p>
                    </div>
                </div>
            `;
                return;
            }

            try {
                // Tính bounds để fit tất cả markers
                const bounds = new google.maps.LatLngBounds();

                // Tạo map
                const map = new google.maps.Map(mapContainer, {
                    zoom: 12,
                    mapTypeControl: true,
                    streetViewControl: true,
                    fullscreenControl: true,
                    zoomControl: true,
                    styles: [
                        {
                            "featureType": "poi",
                            "stylers": [{ "visibility": "off" }]
                        }
                    ]
                });

                // SỬA LỖI: Sử dụng forEach đúng cách để tạo markers
                locations.forEach((location, index) => {
                    const position = {
                        lat: parseFloat(location.VyDo),
                        lng: parseFloat(location.KinhDo)
                    };

                    // Thêm vào bounds
                    bounds.extend(position);

                    // Tạo marker với chấm xanh
                    const marker = new google.maps.Marker({
                        position: position,
                        map: map,
                        title: `#${index + 1} - ${location.BienSo} - ${formatDateTime(location.ThoiGian)}`,
                        icon: {
                            path: google.maps.SymbolPath.CIRCLE,
                            scale: 6,
                            fillColor: '#4285F4',
                            fillOpacity: 0.9,
                            strokeColor: '#FFFFFF',
                            strokeWeight: 2
                        }
                    });

                    // Thêm info window
                    const infoWindow = new google.maps.InfoWindow({
                        content: `
                        <div style="padding: 12px; min-width: 200px;">
                            <h6 style="margin: 0 0 8px 0; color: #333; font-size: 14px;">
                                <i class="fas fa-map-marker-alt text-primary"></i> 
                                Điểm #${index + 1}
                            </h6>
                            <p style="margin: 4px 0; font-size: 12px;"><strong>Biển số:</strong> ${location.BienSo || 'N/A'}</p>
                            <p style="margin: 4px 0; font-size: 12px;"><strong>Thời gian:</strong> ${formatDateTime(location.ThoiGian)}</p>
                            <p style="margin: 4px 0; font-size: 12px;"><strong>Kinh độ:</strong> ${location.KinhDo}</p>
                            <p style="margin: 4px 0; font-size: 12px;"><strong>Vĩ độ:</strong> ${location.VyDo}</p>
                            <div style="margin-top: 8px; display: flex; gap: 4px;">
                                <button onclick="copyCoordinates(${location.KinhDo}, ${location.VyDo})" 
                                        style="padding: 4px 8px; background: #28a745; color: white; border: none; border-radius: 4px; font-size: 11px; cursor: pointer; flex: 1;">
                                    📋 Sao chép
                                </button>
                                <a href="https://www.google.com/maps?q=${location.VyDo},${location.KinhDo}" 
                                   target="_blank" 
                                   style="padding: 4px 8px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 11px; text-align: center; flex: 1;">
                                    🗺️ Mở Maps
                                </a>
                            </div>
                        </div>
                    `
                    });

                    // Click marker để mở info window
                    marker.addListener('click', () => {
                        infoWindow.open(map, marker);
                    });
                });

                // Fit map để hiển thị tất cả markers
                if (locations.length > 1) {
                    map.fitBounds(bounds);
                } else {
                    map.setCenter(bounds.getCenter());
                    map.setZoom(15);
                }

            } catch (error) {
                console.error('❌ Google Maps error:', error);
                mapContainer.innerHTML = `
                <div class="d-flex justify-content-center align-items-center h-100 bg-light">
                    <div class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <p>Lỗi tải bản đồ</p>
                        <p class="small">${error.message}</p>
                    </div>
                </div>
            `;
            }
        }

        /**
         * Focus vào một vị trí cụ thể trên bản đồ chính
         */
        function focusOnLocation(kinhDo, vyDo, bienSo) {
            const mapContainer = document.getElementById('mainMapContainer');

            // Lấy map instance từ biến global hoặc tìm cách khác
            if (window.mainMap && typeof window.mainMap.panTo === 'function') {
                const position = { lat: parseFloat(vyDo), lng: parseFloat(kinhDo) };
                window.mainMap.panTo(position);
                window.mainMap.setZoom(16);
                showToast('info', `Đã di chuyển đến vị trí: ${bienSo}`);
            } else {
                // Nếu không thể focus, mở modal mới
                showLocationDetailModal(kinhDo, vyDo, bienSo);
            }
        }

        /**
         * Hiển thị modal chi tiết vị trí
         */
        function showLocationDetailModal(kinhDo, vyDo, bienSo) {
            const modalHtml = `
            <div class="modal fade" id="locationDetailModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-crosshairs me-2"></i>
                                Vị trí: ${bienSo}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p><strong>Biển số:</strong> ${bienSo}</p>
                                    <p><strong>Kinh độ:</strong> ${kinhDo}</p>
                                    <p><strong>Vĩ độ:</strong> ${vyDo}</p>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-grid gap-2">
                                        <a href="https://www.google.com/maps?q=${vyDo},${kinhDo}" 
                                           target="_blank" 
                                           class="btn btn-outline-primary">
                                            <i class="fas fa-external-link-alt me-1"></i> Mở Google Maps
                                        </a>
                                        <button class="btn btn-outline-success" onclick="copyCoordinates(${kinhDo}, ${vyDo})">
                                            <i class="fas fa-copy me-1"></i> Sao chép tọa độ
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div id="detailMapContainer" style="height: 300px; width: 100%; border-radius: 8px; overflow: hidden;">
                                <div class="d-flex justify-content-center align-items-center h-100 bg-light">
                                    <div class="text-center">
                                        <div class="spinner-border text-primary mb-2" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p>Đang tải bản đồ...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i> Đóng
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

            // Xóa modal cũ nếu có
            const oldModal = document.getElementById('locationDetailModal');
            if (oldModal) {
                oldModal.remove();
            }

            // Thêm modal mới
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Hiển thị modal
            const modal = new bootstrap.Modal(document.getElementById('locationDetailModal'));
            modal.show();

            // Khởi tạo bản đồ chi tiết
            setTimeout(() => {
                initializeDetailMap(kinhDo, vyDo, bienSo);
            }, 500);
        }

        /**
         * Khởi tạo bản đồ chi tiết
         */
        function initializeDetailMap(kinhDo, vyDo, bienSo) {
            const mapContainer = document.getElementById('detailMapContainer');

            try {
                const map = new google.maps.Map(mapContainer, {
                    center: { lat: parseFloat(vyDo), lng: parseFloat(kinhDo) },
                    zoom: 16,
                    mapTypeControl: true,
                    streetViewControl: true,
                    fullscreenControl: true
                });

                const marker = new google.maps.Marker({
                    position: { lat: parseFloat(vyDo), lng: parseFloat(kinhDo) },
                    map: map,
                    title: bienSo,
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 8,
                        fillColor: '#dc3545',
                        fillOpacity: 0.9,
                        strokeColor: '#FFFFFF',
                        strokeWeight: 2
                    }
                });

            } catch (error) {
                console.error('❌ Detail map error:', error);
                mapContainer.innerHTML = `
                <div class="d-flex justify-content-center align-items-center h-100 bg-light">
                    <div class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <p>Lỗi tải bản đồ</p>
                    </div>
                </div>
            `;
            }
        }

        /**
         * Load Google Maps API
         */
        function loadGoogleMapsAPI() {
            if (isGoogleMapsLoaded) {
                return Promise.resolve();
            }

            if (document.querySelector('script[src*="maps.googleapis.com"]')) {
                return new Promise(resolve => {
                    googleMapsLoadCallbacks.push(resolve);
                });
            }

            return new Promise((resolve, reject) => {
                const script = document.createElement('script');
                // SỬ DỤNG API KEY ĐÚNG ĐỊNH DẠNG GOOGLE MAPS
                const apiKey = '931fe06e40deffd0f008a745020e8004bec76ae8aa414f0d63c1eb1d72a24912'; // API Key Google Maps

                script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&loading=async`;
                script.async = true;
                script.defer = true;

                script.onload = () => {
                    console.log('✅ Google Maps API loaded successfully');
                    isGoogleMapsLoaded = true;
                    googleMapsLoadCallbacks.forEach(callback => callback());
                    googleMapsLoadCallbacks = [];
                    resolve();
                };

                script.onerror = (error) => {
                    console.error('❌ Google Maps API load failed:', error);
                    reject(new Error('Không thể tải Google Maps API'));
                };

                document.head.appendChild(script);
            });
        }

        /**
         * Sao chép tọa độ vào clipboard
         */
        function copyCoordinates(kinhDo, vyDo) {
            const coordinates = `${vyDo}, ${kinhDo}`;

            navigator.clipboard.writeText(coordinates).then(() => {
                showToast('success', 'Đã sao chép tọa độ: ' + coordinates);
            }).catch(err => {
                console.error('❌ Copy error:', err);
                showToast('error', 'Lỗi sao chép tọa độ');
            });
        }

        /**
         * Hiển thị toast thông báo
         */
        function showToast(type, message) {
            const toastHtml = `
            <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
                <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'info' ? 'info' : 'danger'} border-0" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            </div>
        `;

            document.body.insertAdjacentHTML('beforeend', toastHtml);
            const toastElement = document.querySelector('.toast');
            const toast = new bootstrap.Toast(toastElement);
            toast.show();

            toastElement.addEventListener('hidden.bs.toast', () => {
                toastElement.remove();
            });
        }

        /**
         * Định dạng thời gian
         */
        function formatDateTime(dateTimeString) {
            try {
                const date = new Date(dateTimeString);
                return date.toLocaleString('vi-VN', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            } catch (e) {
                return dateTimeString;
            }
        }

        /**
         * Hàm hiển thị loading
         */
        function showLoading(message = 'Đang xử lý...') {
            let loadingEl = document.getElementById('loadingOverlay');
            if (!loadingEl) {
                loadingEl = document.createElement('div');
                loadingEl.id = 'loadingOverlay';
                loadingEl.className = 'loading-overlay';
                loadingEl.innerHTML = `
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-white">${message}</p>
                </div>
            `;
                document.body.appendChild(loadingEl);
            }
        }

        /**
         * Hàm ẩn loading
         */
        function hideLoading() {
            const loadingEl = document.getElementById('loadingOverlay');
            if (loadingEl) {
                loadingEl.remove();
            }
        }

        /**
         * Hàm hiển thị thông báo lỗi
         */
        function showError(message) {
            showToast('error', message);
        }

        // CSS cho loading và modal
        const style = document.createElement('style');
        style.textContent = `
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            color: white;
        }
        .loading-spinner {
            text-align: center;
        }
        .table th {
            border-top: none;
            font-size: 0.875rem;
        }
        .table td {
            font-size: 0.875rem;
            vertical-align: middle;
        }
    `;
        document.head.appendChild(style);
    </script>



    <style>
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
        }

        .loading-spinner {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }

        /* Đảm bảo modal hiển thị đẹp */
        .modal-xl {
            max-width: 90%;
        }
    </style>
</body>

</html>