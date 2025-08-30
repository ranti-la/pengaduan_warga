<?php
// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Gunakan path absolut untuk include file
$authControllerPath = __DIR__ . '/../../controllers/AuthController.php';

// Check jika file AuthController.php ada
if (!file_exists($authControllerPath)) {
    // Jika file tidak ditemukan, tampilkan navbar tanpa autentikasi
    echo "<!-- AuthController not found, showing basic navigation -->";
    ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/pengaduan_warga/index.php">Balapor</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan_warga/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan_warga/register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php
    return;
}

// Include file AuthController
require_once $authControllerPath;

// Cek jika kelas AuthController ada
if (!class_exists('AuthController')) {
    echo "<!-- AuthController class not found, showing basic navigation -->";
    ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/pengaduan_warga/index.php">Balapor</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan_warga/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan_warga/register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php
    return;
}

// Buat instance AuthController dengan error handling
try {
    $authController = new AuthController();
} catch (Exception $e) {
    error_log("Error creating AuthController in navbar: " . $e->getMessage());
    echo "<!-- Error creating AuthController, showing basic navigation -->";
    ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/pengaduan_warga/index.php">Balapor</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan_warga/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan_warga/register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php
    return;
}

// Cek session status
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $authController->isLoggedIn() ? 
            ($authController->isAdmin() ? '/pengaduan_warga/views/admin/dashboard.php' : '/pengaduan_warga/views/user/dashboard.php') : 
            '/pengaduan_warga/index.php'; ?>">
            Balapor
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if($authController->isLoggedIn()): ?>
                    <?php if($authController->isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/pengaduan_warga/views/admin/complaints.php">Kelola Pengaduan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/pengaduan_warga/views/admin/categories.php">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/pengaduan_warga/views/admin/residents.php">Data Warga</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/pengaduan_warga/views/admin/reports.php">Laporan</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/pengaduan_warga/views/user/complaint_form.php">Ajukan Pengaduan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/pengaduan_warga/views/user/complaint_status.php">Status Laporan</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if($authController->isLoggedIn()): ?>
                    <!-- PROFIL diarahkan sesuai role -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $authController->isAdmin() 
                            ? '/pengaduan_warga/views/admin/profile.php' 
                            : '/pengaduan_warga/views/user/profile.php'; ?>">
                            <i class="fas fa-user me-1"></i>Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan_warga/logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan_warga/login.php">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan_warga/register.php">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
