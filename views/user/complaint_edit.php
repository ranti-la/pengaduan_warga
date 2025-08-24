<?php
// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Gunakan path absolut untuk include file
require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/UserController.php';

$authController = new AuthController();
$authController->redirectIfNotLoggedIn();

// Redirect admin ke dashboard admin
if ($authController->isAdmin()) {
    header("Location: ../admin/dashboard.php");
    exit;
}

$userController = new UserController();
$userId = $_SESSION['user_id'];
$categories = $userController->getCategories();

// Get complaint data
$complaintId = $_GET['id'] ?? 0;
$complaint = $userController->getComplaintById($complaintId, $userId);

// Cek apakah pengaduan ditemukan dan milik user
if (!$complaint || $complaint['user_id'] != $userId) {
    header("Location: complaint_status.php");
    exit;
}

// Cek apakah status masih "Menunggu"
if ($complaint['status'] != 'Menunggu') {
    $_SESSION['error_message'] = "Pengaduan sudah diproses dan tidak dapat diubah.";
    header("Location: complaint_status.php");
    exit;
}

$success = false;
$error = false;
$error_message = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $address = $_POST['address'] ?? '';
    
    // Validasi input
    if (empty($title) || empty($description) || empty($category_id) || empty($address)) {
        $error = true;
        $error_message = "Semua field wajib diisi!";
    } else {
        if($userController->updateComplaint($complaintId, $title, $description, $category_id, $address)) {
            $success = true;
            $_SESSION['success_message'] = "Pengaduan berhasil diperbarui!";
            header("Location: complaint_status.php");
            exit;
        } else {
            $error = true;
            $error_message = "Terjadi kesalahan. Silakan coba lagi.";
        }
    }
}

// Include header dengan path yang benar
include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Pengaduan</h4>
                </div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Laporan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : htmlspecialchars($complaint['title']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Isi Laporan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="5" required
                                      placeholder="Jelaskan secara detail keluhan atau masalah yang Anda alami"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($complaint['description']); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select" id="category_id" name="category_id" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php 
                                        if ($categories) {
                                            $categories->execute();
                                            while($category = $categories->fetch(PDO::FETCH_ASSOC)): 
                                        ?>
                                            <option value="<?php echo $category['id']; ?>" 
                                                <?php echo ((isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) || $complaint['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($category['name']); ?>
                                            </option>
                                        <?php 
                                            endwhile; 
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="address" class="form-label">Alamat Kejadian <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required
                                              placeholder="Alamat lengkap lokasi kejadian"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : htmlspecialchars($complaint['address']); ?></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="complaint_status.php" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Include footer dengan path yang benar
include __DIR__ . '/../shared/footer.php'; 
?>