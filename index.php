<?php
// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

// Cek session status sebelum memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek jika user sudah login
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
        header("Location: views/admin/dashboard.php");
        exit;
    } else {
        header("Location: views/user/dashboard.php");
        exit;
    }
}

// Include header dengan path yang benar
$headerPath = __DIR__ . '/views/shared/header.php';
$navbarPath = __DIR__ . '/views/shared/navbar.php';

// Check jika file exists
if (!file_exists($headerPath)) {
    die("File header.php tidak ditemukan di: " . $headerPath);
}

if (!file_exists($navbarPath)) {
    die("File navbar.php tidak ditemukan di: " . $navbarPath);
}

include $headerPath;
include $navbarPath;
?>

<div class="container mt-5">
    <div class="jumbotron bg-light p-5 rounded">
        <h1 class="display-4">Selamat Datang di Sistem Pengaduan Warga</h1>
        <p class="lead">Sistem ini memudahkan warga untuk menyampaikan pengaduan dan keluhan kepada pengurus RT/RW.</p>
        <hr class="my-4">
        <p>Ajukan pengaduan Anda dengan mudah dan pantau statusnya secara transparan.</p>
        <div class="d-flex gap-2">
            <a class="btn btn-primary btn-lg" href="register.php" role="button">Daftar Sekarang</a>
            <a class="btn btn-outline-primary btn-lg" href="login.php" role="button">Login</a>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-clipboard-list fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Ajukan Pengaduan</h5>
                    <p class="card-text">Sampaikan keluhan atau masalah yang Anda alami di lingkungan sekitar dengan mudah.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Pantau Status</h5>
                    <p class="card-text">Pantau perkembangan pengaduan Anda secara real-time dari proses hingga selesai.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-bullhorn fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Informasi Terkini</h5>
                    <p class="card-text">Dapatkan informasi terbaru dari pengurus RT/RW mengenai kegiatan dan pengumuman.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Include footer dengan path yang benar
$footerPath = __DIR__ . '/views/shared/footer.php';
if (file_exists($footerPath)) {
    include $footerPath;
} else {
    echo "<!-- Footer file not found -->";
    echo "</body></html>";
}
?>