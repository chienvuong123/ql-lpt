<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File Excel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Upload File Excel Thí Sinh</h1>
        
        <form id="uploadForm" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Chọn file Excel</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <button type="submit" 
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                Xử lý File
            </button>
        </form>

        <div id="result" class="mt-6 hidden">
            <div class="bg-green-50 border border-green-200 rounded-md p-4">
                <h3 class="text-lg font-semibold text-green-800 mb-2">Xử lý thành công!</h3>
                <div id="resultContent" class="space-y-2"></div>
                <a id="downloadLink" href="#" 
                   class="inline-block mt-3 bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition duration-200">
                   Tải file JSON
                </a>
            </div>
        </div>

        <div id="error" class="mt-6 hidden">
            <div class="bg-red-50 border border-red-200 rounded-md p-4">
                <h3 class="text-lg font-semibold text-red-800 mb-2">Lỗi xử lý</h3>
                <p id="errorMessage" class="text-red-600"></p>
            </div>
        </div>

        <div id="loading" class="mt-6 hidden text-center">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            <p class="mt-2 text-gray-600">Đang xử lý file...</p>
        </div>
    </div>

    <script>
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const resultDiv = document.getElementById('result');
            const errorDiv = document.getElementById('error');
            const loadingDiv = document.getElementById('loading');
            
            // Hiển thị loading
            loadingDiv.classList.remove('hidden');
            resultDiv.classList.add('hidden');
            errorDiv.classList.add('hidden');
            
            fetch('/upload', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                loadingDiv.classList.add('hidden');
                
                if (data.success) {
                    // Hiển thị kết quả
                    document.getElementById('resultContent').innerHTML = `
                        <p><strong>Tổng số thí sinh:</strong> ${data.data.thong_tin_ky_thi.tong_so}</p>
                        <p><strong>Số đạt:</strong> ${data.data.thong_tin_ky_thi.so_dat}</p>
                        <p><strong>Số trượt:</strong> ${data.data.thong_tin_ky_thi.so_truot}</p>
                        <p><strong>Không thi:</strong> ${data.data.thong_tin_ky_thi.khong_thi}</p>
                    `;
                    document.getElementById('downloadLink').href = data.download_link;
                    resultDiv.classList.remove('hidden');
                } else {
                    document.getElementById('errorMessage').textContent = data.message;
                    errorDiv.classList.remove('hidden');
                }
            })
            .catch(error => {
                loadingDiv.classList.add('hidden');
                document.getElementById('errorMessage').textContent = 'Lỗi kết nối: ' + error.message;
                errorDiv.classList.remove('hidden');
            });
        });
    </script>
</body>
</html>