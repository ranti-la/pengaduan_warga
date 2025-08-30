<?php
// register.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inisialisasi variabel
$success = false;
$error = false;
$error_message = '';
$db_connected = false;
$pdo = null;

// Include file konfigurasi database
$database_path = 'config/database.php';
if (file_exists($database_path)) {
    require_once $database_path;
    
    // Coba buat koneksi database
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, 
            DB_USER, 
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        $db_connected = true;
    } catch (PDOException $e) {
        $error = true;
        $error_message = "Koneksi database gagal: " . $e->getMessage();
        error_log("Database connection error: " . $e->getMessage());
    }
} else {
    $error = true;
    $error_message = "File konfigurasi database tidak ditemukan!";
}

// Include AuthController jika database terhubung
if ($db_connected) {
    require_once 'controllers/AuthController.php';
    $authController = new AuthController();
    
    // Redirect jika sudah login
    if ($authController->isLoggedIn()) {
        if ($authController->isAdmin()) {
            header("Location: views/admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    }
}

// Proses form jika metode POST dan database terhubung
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    // Ambil data dari form
    $nik = $_POST['nik'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $address = $_POST['address'] ?? '';
    
    // Validasi data
    if (empty($nik) || empty($name) || empty($email) || empty($password) || empty($confirm_password) || empty($address)) {
        $error = true;
        $error_message = 'Semua field wajib diisi!';
    } elseif (strlen($nik) !== 16 || !is_numeric($nik)) {
        $error = true;
        $error_message = 'NIK harus 16 digit angka!';
    } elseif ($password !== $confirm_password) {
        $error = true;
        $error_message = 'Konfirmasi password tidak sesuai!';
    } elseif (strlen($password) < 6) {
        $error = true;
        $error_message = 'Password minimal 6 karakter!';
    } else {
        try {
            // Cek apakah NIK sudah terdaftar
            $check_nik = $pdo->prepare("SELECT id FROM users WHERE nik = ?");
            $check_nik->execute([$nik]);
            
            if ($check_nik->rowCount() > 0) {
                $error = true;
                $error_message = 'NIK sudah terdaftar!';
            } else {
                // Cek apakah email sudah terdaftar
                $check_email = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $check_email->execute([$email]);
                
                if ($check_email->rowCount() > 0) {
                    $error = true;
                    $error_message = 'Email sudah terdaftar!';
                } else {
                    // Hash password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Simpan ke database
                    $stmt = $pdo->prepare("INSERT INTO users (nik, name, email, phone, password, address, role) VALUES (?, ?, ?, ?, ?, ?, 'user')");
                    $stmt->execute([$nik, $name, $email, $phone, $hashed_password, $address]);
                    
                    $success = true;
                    
                    // Auto login setelah registrasi berhasil
                    if ($authController->login($email, $password)) {
                        header("Location: index.php");
                        exit;
                    }
                }
            }
        } catch (PDOException $e) {
            $error = true;
            $error_message = 'Terjadi kesalahan sistem: ' . $e->getMessage();
            error_log("Registration error: " . $e->getMessage());
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && !$db_connected) {
    $error = true;
    $error_message = "Tidak dapat memproses pendaftaran. Koneksi database tidak tersedia.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Pengaduan Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a56d4;
            --success-color: #28a745;
            --light-color: #f8f9fa;
            --dark-color: #2c3e50;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .register-wrapper {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
            flex-grow: 1;
        }
        
        .register-container {
            width: 100%;
            max-width: 800px;
            margin: auto;
        }
        
        .register-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .register-card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background: var(--success-color);
            color: white;
            text-align: center;
            padding: 25px 20px;
            border-bottom: none;
        }
        
        .card-header h4 {
            margin: 0;
            font-weight: 700;
        }
        
        .card-body {
            padding: 30px;
            background-color: white;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }
        
        .input-group-text {
            background-color: white;
            border: 2px solid #e9ecef;
            border-right: none;
            border-radius: 8px 0 0 8px;
        }
        
        .btn-register {
            background: var(--success-color);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-register:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
        }
        
        .btn-register:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: none;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background-color: #ffe6e6;
            color: #d9534f;
            border: none;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
        }
        
        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border: none;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
        }
        
        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .login-link a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }
        
        .app-name {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }
        
        .app-name h1 {
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .app-name p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .password-toggle {
            cursor: pointer;
            background: white;
            border: 2px solid #e9ecef;
            border-left: none;
            border-radius: 0 8px 8px 0;
            display: flex;
            align-items: center;
            padding: 0 15px;
        }
        
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        
        .db-status {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: bold;
            z-index: 1000;
        }
        
        .db-status.connected {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .db-status.disconnected {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .troubleshoot-section {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            border-left: 4px solid #ffc107;
        }
        
        .troubleshoot-section h5 {
            color: #856404;
            margin-bottom: 15px;
        }
        
        .troubleshoot-list {
            margin-bottom: 0;
        }
        
        .troubleshoot-list li {
            margin-bottom: 8px;
        }
        
        @media (max-width: 768px) {
            .register-container {
                max-width: 100%;
            }
            
            .card-body {
                padding: 20px;
            }
            
            .app-name h1 {
                font-size: 2rem;
            }
            
            .db-status {
                top: 10px;
                right: 10px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Status koneksi database -->
    <div class="db-status <?php echo $db_connected ? 'connected' : 'disconnected'; ?>">
        <i class="fas fa-database me-2"></i>
        Database: <?php echo $db_connected ? 'Terhubung' : 'Terputus'; ?>
    </div>

    <div class="register-wrapper">
        <div class="app-name">
            <h1><i class="fas fa-house-damage me-2"></i>Pengaduan Warga</h1>
            <p>Sistem pelaporan keluhan masyarakat</p>
        </div>
        
        <div class="register-container">
            <div class="register-card card">
                <div class="card-header">
                    <h4><i class="fas fa-user-plus me-2"></i>Daftar Akun Baru</h4>
                </div>
                <div class="card-body">
                    <?php if($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>Pendaftaran berhasil! Anda akan dialihkan ke halaman utama.
                        </div>
                    <?php endif; ?>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(!$db_connected): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>Koneksi database terputus. Form pendaftaran dinonaktifkan.
                        </div>
                        
                        <div class="troubleshoot-section">
                            <h5><i class="fas fa-tools me-2"></i>Panduan Pemecahan Masalah</h5>
                            <ol class="troubleshoot-list">
                                <li>Pastikan file <code>config/database.php</code> ada dan dapat diakses</li>
                                <li>Periksa kredensial database (username, password, host, dan nama database)</li>
                                <li>Pastikan server database (seperti MySQL) sedang berjalan</li>
                                <li>Periksa apakah ekstensi PDO diaktifkan di PHP</li>
                                <li>Hubungi administrator sistem jika masalah berlanjut</li>
                            </ol>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" onsubmit="return validateForm()">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nik" class="form-label required-field">NIK</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        <input type="text" class="form-control" id="nik" name="nik" required 
                                               value="<?php echo isset($_POST['nik']) ? htmlspecialchars($_POST['nik']) : ''; ?>"
                                               placeholder="Masukkan NIK" minlength="16" maxlength="16" pattern="[0-9]+"
                                               <?php echo !$db_connected ? 'disabled' : ''; ?>>
                                    </div>
                                    <div class="form-text">NIK harus 16 digit angka</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label required-field">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" id="name" name="name" required 
                                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                                               placeholder="Masukkan nama lengkap"
                                               <?php echo !$db_connected ? 'disabled' : ''; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label required-field">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" id="email" name="email" required 
                                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                               placeholder="Masukkan alamat email"
                                               <?php echo !$db_connected ? 'disabled' : ''; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">No. Telepon</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                                               placeholder="Masukkan nomor telepon" pattern="[0-9]+"
                                               <?php echo !$db_connected ? 'disabled' : ''; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label required-field">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="password" name="password" required
                                               placeholder="Masukkan password" minlength="6"
                                               <?php echo !$db_connected ? 'disabled' : ''; ?>>
                                        <span class="password-toggle" onclick="togglePassword('password')">
                                            <i class="fas fa-eye" id="eye-icon-password"></i>
                                        </span>
                                    </div>
                                    <div class="form-text">Minimal 6 karakter</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label required-field">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required
                                               placeholder="Konfirmasi password" minlength="6"
                                               <?php echo !$db_connected ? 'disabled' : ''; ?>>
                                        <span class="password-toggle" onclick="togglePassword('confirm_password')">
                                            <i class="fas fa-eye" id="eye-icon-confirm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label required-field">Alamat Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-home"></i></span>
                                <textarea class="form-control" id="address" name="address" rows="3" required
                                          placeholder="Masukkan alamat lengkap"
                                          <?php echo !$db_connected ? 'disabled' : ''; ?>><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-register" <?php echo !$db_connected ? 'disabled' : ''; ?>>
                            <i class="fas fa-user-plus me-2"></i>Daftar
                        </button>
                    </form>
                    
                    <div class="login-link">
                        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            if (passwordInput.disabled) return;
            
            const eyeIcon = document.getElementById(`eye-icon-${fieldId}`);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
        
        function validateForm() {
            <?php if (!$db_connected): ?>
                alert('Tidak dapat memproses pendaftaran. Koneksi database terputus.');
                return false;
            <?php endif; ?>
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                alert('Konfirmasi password tidak sesuai!');
                return false;
            }
            
            const nik = document.getElementById('nik').value;
            if (nik.length !== 16 || !/^\d+$/.test(nik)) {
                alert('NIK harus terdiri dari 16 digit angka!');
                return false;
            }
            
            return true;
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>