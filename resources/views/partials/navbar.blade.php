<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <title>Navbar với Dropdown</title> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu {
            animation: fadeIn 0.2s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <nav class="bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="h-10 w-10 bg-blue-500 rounded-lg mr-3 shadow flex items-center justify-center">
                        <i class="fas fa-database text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-lg">LPT SYSTEM</h1>
                        <p class="text-blue-200 text-xs">Quản lý dữ liệu học viên</p>
                    </div>
                </div>

                <!-- Menu chính -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="https://lapphuongthanh.vn/"
                        class="px-4 py-2 text-white hover:bg-blue-700 rounded-lg transition duration-200 flex items-center text-sm font-medium"
                        target="_blank">
                        <i class="fas fa-home mr-2"></i>Trang chủ
                    </a>

                    <!-- Dropdown cho Dữ liệu DAT và Xem dữ liệu A1 -->
                    <div class="relative dropdown">
                        <button
                            class="px-4 py-2 text-white hover:bg-blue-700 rounded-lg transition duration-200 flex items-center text-sm font-medium">
                            <i class="fas fa-database mr-2"></i>Quản lý dữ liệu
                            <i class="fas fa-chevron-down ml-2 text-xs"></i>
                        </button>
                        <div
                            class="dropdown-menu absolute hidden mt-2 w-56 bg-white rounded-lg shadow-lg py-2 z-10 border border-blue-100">
                            <a href="{{ route('dat.upload') }}"
                                class="px-4 py-2 text-gray-700 hover:bg-blue-50 rounded-lg transition duration-200 flex items-center text-sm font-medium {{ request()->is('upload*') ? 'bg-blue-100 text-blue-700' : '' }}">
                                <i class="fas fa-upload mr-2 text-blue-500"></i>Dữ liệu DAT
                            </a>

                            <a href="{{ route('cabin.upload') }}"
                                class="px-4 py-2 text-gray-700 hover:bg-blue-50 rounded-lg transition duration-200 flex items-center text-sm font-medium {{ request()->is('view*') ? 'bg-blue-100 text-blue-700' : '' }}">
                                <i class="fas fa-table mr-2 text-blue-500"></i>Dữ liệu Cabin
                            </a>
                            <a href="{{ route('excel.upload.form') }}"
                                class="px-4 py-2 text-gray-700 hover:bg-blue-50 rounded-lg transition duration-200 flex items-center text-sm font-medium {{ request()->is('view*') ? 'bg-blue-100 text-blue-700' : '' }}">
                                <i class="fas fa-table mr-2 text-blue-500"></i>Dữ liệu A1
                            </a>

                        </div>
                    </div>

                    <a
                        class="px-4 py-2 text-white hover:bg-blue-700 rounded-lg transition duration-200 flex items-center text-sm font-medium {{ request()->is('reports*') ? 'bg-blue-700' : '' }}">
                        <i class="fas fa-chart-bar mr-2"></i>Báo cáo
                    </a>
                </div>

                <!-- User info -->
                <div class="flex items-center space-x-3">
                    <span class="text-white text-sm hidden sm:block">Đăng nhập /Đăng xuất</span>
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center shadow">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                </div>
            </div>
        </div>
    </nav>



    <script>
        // JavaScript để xử lý dropdown trên mobile (nếu cần)
        document.addEventListener('DOMContentLoaded', function () {
            const dropdowns = document.querySelectorAll('.dropdown');

            dropdowns.forEach(dropdown => {
                const button = dropdown.querySelector('button');
                const menu = dropdown.querySelector('.dropdown-menu');

                button.addEventListener('click', function (e) {
                    e.stopPropagation();
                    menu.classList.toggle('hidden');
                });
            });

            // Đóng dropdown khi click ra ngoài
            document.addEventListener('click', function () {
                dropdowns.forEach(dropdown => {
                    dropdown.querySelector('.dropdown-menu').classList.add('hidden');
                });
            });
        });
    </script>
</body>

</html>