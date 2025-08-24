<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - Sistem Pengaduan Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .error-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="alert alert-danger text-center">
            <h4 class="alert-heading">Terjadi Kesalahan Sistem</h4>
            <p>Maaf, terjadi kesalahan sistem. Silakan coba lagi nanti.</p>
            <hr>
            <p class="mb-0">Jika masalah berlanjut, hubungi administrator.</p>
            <div class="mt-3">
                <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>