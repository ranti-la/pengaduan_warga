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
$categories = $userController->getCategories();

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
        if($userController->createComplaint($_SESSION['user_id'], $title, $description, $category_id, $address)) {
            $success = true;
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
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Ajukan Pengaduan Baru</h4>
                </div>
                <div class="card-body">
                    <?php if($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>Pengaduan berhasil dikirim! 
                            <a href="complaint_status.php" class="alert-link">Lihat status pengaduan</a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Laporan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>"
                                   placeholder="Masukkan judul laporan yang jelas dan deskriptif">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Isi Laporan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="5" required
                                      placeholder="Jelaskan secara detail keluhan atau masalah yang Anda alami"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                            <div class="form-text">Minimal 15 karakter</div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select" id="category_id" name="category_id" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php 
                                        if ($categories) {
                                            while($category = $categories->fetch(PDO::FETCH_ASSOC)): 
                                        ?>
                                            <option value="<?php echo $category['id']; ?>" 
                                                <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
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
                                              placeholder="Alamat lengkap lokasi kejadian"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : htmlspecialchars($_SESSION['user_address']); ?></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Upload Bukti (Opsional)</label>
                            <input type="file" class="form-control" accept="image/*,.pdf,.doc,.docx">
                            <div class="form-text">Format yang didukung: JPG, PNG, PDF, DOC (Maks. 2MB)</div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="dashboard.php" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pengaduan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Tips Pengaduan Efektif</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Jelaskan dengan spesifik</strong> - Sertakan detail waktu, lokasi, dan kronologi kejadian
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Gunakan bahasa yang jelas</strong> - Hindari singkatan yang tidak umum
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Sertakan bukti pendukung</strong> - Foto atau dokumen dapat mempercepat penanganan
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Pilih kategori yang tepat</strong> - Memudahkan pengurus untuk menangani pengaduan
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Validasi client-side
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const description = document.getElementById('description');
    
    form.addEventListener('submit', function(e) {
        if (description.value.length < 20) {
            e.preventDefault();
            alert('Deskripsi pengaduan minimal 20 karakter. Silakan jelaskan lebih detail.');
            description.focus();
        }
    });
});
</script>

<style>
.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
    font-weight: 600;
}

.form-label {
    font-weight: 500;
}

.list-group-item {
    border: none;
    padding: 0.75rem 0;
}
</style>

<?php 
// Include footer dengan path yang benar
include __DIR__ . '/../shared/footer.php'; 
?>