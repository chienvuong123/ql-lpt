{{-- resources/views/hocvien/partials/hanh-trinh-frame.blade.php --}}
@php
    // Đảm bảo tất cả biến đều có giá trị mặc định
    $hanhTrinhData = $hanhTrinhData ?? [];
    $maDK = $maDK ?? 'N/A';
    $originalMaDK = $originalMaDK ?? 'N/A';
    $totalCount = $totalCount ?? 0;

    // Đảm bảo $hanhTrinhData là mảng
    if (!is_array($hanhTrinhData)) {
        $hanhTrinhData = [];
    }
@endphp

<div class="hanh-trinh-frame" id="hanhTrinhFrame">
    <div class="card border-primary">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="fas fa-images me-2"></i>
                Ảnh Hành Trình
            </h5>
            <button type="button" class="btn btn-sm btn-light" onclick="closeHanhTrinhFrame()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="card-body">
            <!-- Thông tin header -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="alert alert-info mb-0">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Mã ĐK:</strong> {{ $maDK }}<br>
                                <strong>Mã gốc:</strong> {{ $originalMaDK }}
                            </div>
                            <div class="col-md-4">
                                <strong>Tổng số ảnh:</strong> {{ $totalCount }}<br>
                                <strong>Hiển thị:</strong> {{ count($hanhTrinhData) }}
                            </div>
                            <div class="col-md-4">
                                <strong>Thời gian:</strong> {{ now()->format('d/m/Y H:i:s') }}<br>
                                <span class="badge bg-success">Đã lưu session</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid ảnh -->
            @if(count($hanhTrinhData) > 0)
                <div class="row">
                    @foreach($hanhTrinhData as $index => $anh)
                        @php
                            // Xử lý từng item với null safety
                            $anh = is_array($anh) ? $anh : [];
                            $src = $anh['srcGV'] ?? $anh['srcHV'] ?? '/images/no-image.jpg';
                            $bienSo = $anh['BienSo'] ?? 'N/A';
                            $checkHV = $anh['CheckImgHV'] ?? false;
                            $checkGV = $anh['CheckImgGV'] ?? false;
                            $hoTen = $anh['HoTen'] ?? null;
                            $id = $anh['ID'] ?? 'N/A';
                        @endphp

                        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ $src }}" class="card-img-top" alt="Ảnh {{ $index + 1 }}"
                                        style="height: 180px; object-fit: cover;" onerror="this.src='/images/no-image.jpg'">
                                    <span class="position-absolute top-0 start-0 badge bg-primary m-2">
                                        #{{ $index + 1 }}
                                    </span>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">Ảnh {{ $index + 1 }}</h6>
                                    <div class="small">
                                        <div class="mb-1">
                                            <strong>Biển số:</strong>
                                            <span class="badge bg-dark">{{ $bienSo }}</span>
                                        </div>
                                        <div class="mb-1">
                                            <strong>HV:</strong>
                                            <span class="badge {{ $checkHV ? 'bg-success' : 'bg-danger' }}">
                                                {{ $checkHV ? '✅ Có ảnh' : '❌ Không' }}
                                            </span>
                                        </div>
                                        <div class="mb-1">
                                            <strong>GV:</strong>
                                            <span class="badge {{ $checkGV ? 'bg-success' : 'bg-danger' }}">
                                                {{ $checkGV ? '✅ Có ảnh' : '❌ Không' }}
                                            </span>
                                        </div>
                                        @if(!empty($hoTen))
                                            <div class="mb-0">
                                                <strong>Tên:</strong> {{ $hoTen }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent py-2">
                                    <small class="text-muted">ID: {{ $id }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-images fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Không có ảnh hành trình</h4>
                    <p class="text-muted">Học viên chưa có ảnh hành trình nào được ghi nhận</p>
                </div>
            @endif
        </div>
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="fas fa-database me-1"></i>
                    Dữ liệu từ: {{ now()->format('d/m/Y H:i:s') }}
                </small>
                <div>
                    <button class="btn btn-sm btn-outline-secondary" onclick="closeHanhTrinhFrame()">
                        <i class="fas fa-times me-1"></i> Đóng
                    </button>
                    <button class="btn btn-sm btn-outline-primary ms-2"
                        onclick="refreshHanhTrinhFrame('{{ $originalMaDK }}')">
                        <i class="fas fa-sync-alt me-1"></i> Tải lại
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hanh-trinh-frame {
        margin: 20px 0;
        border-radius: 10px;
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    function closeHanhTrinhFrame() {
        const frame = document.getElementById('hanhTrinhFrame');
        if (frame) {
            frame.style.animation = 'slideIn 0.3s ease-out reverse';
            setTimeout(() => frame.remove(), 300);
        }
    }

    function refreshHanhTrinhFrame(maDK) {
        if (!maDK) {
            alert('Không có mã ĐK để tải lại');
            return;
        }

        showLoading('Đang tải lại...');
        fetch(`/anh-hanh-trinh/${maDK}`)
            .then(response => response.text())
            .then(html => {
                hideLoading();
                const oldFrame = document.getElementById('hanhTrinhFrame');
                if (oldFrame) oldFrame.remove();
                document.querySelector('.container').insertAdjacentHTML('beforeend', html);
            })
            .catch(error => {
                hideLoading();
                console.error('Lỗi:', error);
                alert('Lỗi khi tải lại: ' + error.message);
            });
    }

    // Tự động cuộn đến frame
    document.addEventListener('DOMContentLoaded', function () {
        const frame = document.getElementById('hanhTrinhFrame');
        if (frame) {
            setTimeout(() => {
                frame.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
    });
</script>