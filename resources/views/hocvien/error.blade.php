<!DOCTYPE html>
<html>
<head>
    <title>Lỗi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="alert alert-danger">
            <h4>Lỗi</h4>
            <p>{{ $error }}</p>
            @if(isset($loginData))
                <pre>{{ json_encode($loginData, JSON_PRETTY_PRINT) }}</pre>
            @endif
        </div>
    </div>
</body>
</html>