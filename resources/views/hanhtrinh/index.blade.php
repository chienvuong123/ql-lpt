<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Hành Trình</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-route me-2"></i>
                            Danh sách Hành Trình
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Form tìm kiếm -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <form method="GET" action="{{ url('/hanh-trinh') }}" class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Mã khóa học</label>
                                        <input type="text" class="form-control" name="makhoahoc" 
                                               value="{{ $params['makhoahoc'] ?? '' }}" placeholder="Mã khóa học">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Ngày bắt đầu</label>
                                        <input type="date" class="form-control" name="ngaybatdau" 
                                               value="{{ explode(' ', $params['ngaybatdau'] ?? '')[0] }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Ngày kết thúc</label>
                                        <input type="datetime-local" class="form-control" name="ngayketthuc" 
                                               value="{{ str_replace(' ', 'T', $params['ngayketthuc'] ?? '') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Số lượng/trang</label>
                                        <select class="form-select" name="limit">
                                            <option value="10" {{ ($params['limit'] ?? 20) == 10 ? 'selected' : '' }}>10</option>
                                            <option value="20" {{ ($params['limit'] ?? 20) == 20 ? 'selected' : '' }}>20</option>
                                            <option value="50" {{ ($params['limit'] ?? 20) == 50 ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ ($params['limit'] ?? 20) == 100 ? 'selected' : '' }}>100</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search me-1"></i> Tìm kiếm
                                        </button>
                                        <a href="{{ url('/hanh-trinh') }}" class="btn btn-secondary">
                                            <i class="fas fa-refresh me-1"></i> Reset
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Thông tin kết quả -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Tìm thấy <strong>{{ count($hanhtrinhs) }}</strong> hành trình
                                    @if(isset($pagination['totalRecords']))
                                        / Tổng số: <strong>{{ $pagination['totalRecords'] }}</strong>
                                    @endif
                                </div>
                            </div>
                        </div>

                            <!-- Bảng dữ liệu -->
                            @if(isset($hanhtrinhs) && count($hanhtrinhs) > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Mã Hành Trình</th>
                                                <th>Mã Khóa Học</th>
                                                <th>Ngày Bắt Đầu</th>
                                                <th>Ngày Kết Thúc</th>
                                                <th>Trạng Thái</th>
                                                <th>Ghi Chú</th>
                                                <!-- Thêm các cột khác tuỳ theo dữ liệu thực tế -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($hanhtrinhs as $index => $hanhtrinh)
                                                <tr>
                                                    <td>{{ (int)$index + 1  }}</td>
                                                    <td>
                                                        <span class="badge bg-primary">
                                                            {{ $hanhtrinh['MaHanhTrinh'] ?? $hanhtrinh['maHanhTrinh'] ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $hanhtrinh['MaKhoaHoc'] ?? $hanhtrinh['maKhoaHoc'] ?? 'N/A' }}</td>
                                                    <td>
                                                        @if(isset($hanhtrinh['NgayBatDau']))
                                                            {{ date('d/m/Y H:i', strtotime($hanhtrinh['NgayBatDau'])) }}
                                                        @elseif(isset($hanhtrinh['ngayBatDau']))
                                                            {{ date('d/m/Y H:i', strtotime($hanhtrinh['ngayBatDau'])) }}
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(isset($hanhtrinh['NgayKetThuc']))
                                                            {{ date('d/m/Y H:i', strtotime($hanhtrinh['NgayKetThuc'])) }}
                                                        @elseif(isset($hanhtrinh['ngayKetThuc']))
                                                            {{ date('d/m/Y H:i', strtotime($hanhtrinh['ngayKetThuc'])) }}
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $status = $hanhtrinh['TrangThai'] ?? $hanhtrinh['trangThai'] ?? '';
                                                            $badgeClass = 'secondary';
                                                            if(stripos($status, 'hoàn') !== false) $badgeClass = 'success';
                                                            elseif(stripos($status, 'đang') !== false) $badgeClass = 'warning';
                                                            elseif(stripos($status, 'hủy') !== false) $badgeClass = 'danger';
                                                        @endphp
                                                        <span class="badge bg-{{ $badgeClass }}">
                                                            {{ $status ?: 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $hanhtrinh['GhiChu'] ?? $hanhtrinh['ghiChu'] ?? '' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Phân trang -->
                                @if(isset($pagination) && count($pagination) > 0)
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <nav>
                                                <ul class="pagination justify-content-center">
                                                    @if(($pagination['currentPage'] ?? 1) > 1)
                                                        <li class="page-item">
                                                            <a class="page-link" 
                                                            href="{{ request()->fullUrlWithQuery(['page' => ($pagination['currentPage'] ?? 1) - 1]) }}">
                                                                &laquo; Trước
                                                            </a>
                                                        </li>
                                                    @endif

                                                    <li class="page-item disabled">
                                                        <span class="page-link">
                                                            Trang {{ $pagination['currentPage'] ?? 1 }} 
                                                            / {{ $pagination['totalPages'] ?? 1 }}
                                                        </span>
                                                    </li>

                                                    @if(($pagination['currentPage'] ?? 1) < ($pagination['totalPages'] ?? 1))
                                                        <li class="page-item">
                                                            <a class="page-link" 
                                                            href="{{ request()->fullUrlWithQuery(['page' => ($pagination['currentPage'] ?? 1) + 1]) }}">
                                                                Tiếp &raquo;
                                                            </a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                @endif

                            @else
                                <div class="alert alert-warning text-center">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Không tìm thấy dữ liệu hành trình nào
                                </div>
                            @endif
                        </div>
                    </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto refresh mỗi 5 phút
        setTimeout(function() {
            window.location.reload();
        }, 300000);

        // Xử lý datetime-local format
        document.addEventListener('DOMContentLoaded', function() {
            const ngayKetThucInput = document.querySelector('input[name="ngayketthuc"]');
            if (ngayKetThucInput && !ngayKetThucInput.value) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                ngayKetThucInput.value = now.toISOString().slice(0, 16);
            }
        });
    </script>
</body>
</html>