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
    <title>Halaman Tidak Ditemukan - Sistem Pengaduan Warga</title>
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
        <div class="text-center">
            <h1 class="display-1 text-primary">404</h1>
            <h2 class="mb-4">Halaman Tidak Ditemukan</h2>
            <p class="lead mb-4">Maaf, halaman yang Anda cari tidak ditemukan.</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
                <button onclick="history.back()" class="btn btn-outline-secondary">Kembali ke Halaman Sebelumnya</button>
            </div>
        </div>
    </div>
</body>
</html>