<?php
include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';

// Ambil daftar kategori untuk dropdown
require_once __DIR__ . '/../../controllers/AdminController.php';
$adminController = new AdminController();
$categories = $adminController->getCategories();

// Ambil daftar user untuk dropdown
$users = $adminController->getUsers();
?>

<div class="container-fluid mt-5">
    <h2><i class="fas fa-plus-circle me-2"></i>Tambah Pengaduan Baru</h2>
    
    <?php if(isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5><i class="fas fa-file-alt me-2"></i>Form Tambah Pengaduan</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="complaints.php">
                <input type="hidden" name="create_complaint" value="1">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Pengaduan</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php while($category = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi Lengkap</label>
                    <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="address" class="form-label">Alamat Kejadian</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="user_id" class="form-label">Atas Nama Pengguna (opsional)</label>
                    <select class="form-select" id="user_id" name="user_id">
                        <option value="">Pilih Pengguna (kosongkan jika untuk diri sendiri)</option>
                        <?php while($user = $users->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?php echo $user['id']; ?>"><?php echo $user['name']; ?> (<?php echo $user['email']; ?>)</option>
                        <?php endwhile; ?>
                    </select>
                    <div class="form-text">Biarkan kosong jika Anda membuat pengaduan untuk diri sendiri.</div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="complaints.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Pengaduan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>