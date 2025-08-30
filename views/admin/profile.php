<?php
// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Gunakan path absolut untuk include file
$authControllerPath = __DIR__ . '/../../controllers/AuthController.php';

// Check jika file AuthController.php ada
if (!file_exists($authControllerPath)) {
    die("Error: AuthController.php not found at: " . $authControllerPath);
}

require_once $authControllerPath;

// Cek jika kelas AuthController ada
if (!class_exists('AuthController')) {
    die("Error: AuthController class not found");
}

// Buat instance AuthController dengan error handling
try {
    $authController = new AuthController();
    $authController->redirectIfNotLoggedIn();
    
    // Redirect admin ke dashboard admin
    if ($authController->isAdmin()) {
        header("Location: ../admin/dashboard.php");
        exit;
    }
} catch (Exception $e) {
    die("Error creating AuthController: " . $e->getMessage());
}

// Include header dengan path yang benar
$headerPath = __DIR__ . '/../shared/header.php';
$navbarPath = __DIR__ . '/../shared/navbar.php';

// Check jika file exists
if (!file_exists($headerPath) || !file_exists($navbarPath)) {
    die("Required files not found. Please check file paths.");
}

include $headerPath;
include $navbarPath;

// Database connection untuk mendapatkan data user
try {
    require_once __DIR__ . '/../../models/Database.php';
    require_once __DIR__ . '/../../models/User.php';
    
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);
    
    // Get current user data
    $user->email = $_SESSION['user_email'] ?? '';
    if (!$user->emailExists()) {
        die("Error: User data not found");
    }
    
    $success = false;
    $error = false;
    
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $user->id = $_SESSION['user_id'];
        $user->name = $_POST['name'];
        $user->email = $_POST['email'];
        $user->address = $_POST['address'];
        
        if (!empty($_POST['password'])) {
            $user->password = $_POST['password'];
        }
        
        if ($user->update()) {
            $_SESSION['user_name'] = $user->name;
            $_SESSION['user_email'] = $user->email;
            $_SESSION['user_address'] = $user->address;
            $success = true;
        } else {
            $error = true;
        }
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Profil Saya</h4>
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success">Profil berhasil diperbarui!</div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger">Terjadi kesalahan. Silakan coba lagi.</div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($user->name); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user->email); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea class="form-control" id="address" name="address" rows="3" 
                                      required><?php echo htmlspecialchars($user->address); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password (Kosongkan jika tidak ingin mengubah)</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Include footer dengan path yang benar
$footerPath = __DIR__ . '/../shared/footer.php';
if (file_exists($footerPath)) {
    include $footerPath;
} else {
    echo "<!-- Footer file not found -->";
    echo "</body></html>";
}
?>