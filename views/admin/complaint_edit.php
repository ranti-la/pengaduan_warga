<?php
include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';

// Pastikan ada data complaint
if (!isset($complaint) || !$complaint) {
    header("Location: complaints.php");
    exit();
}
?>

<div class="container-fluid mt-5">
    <h2>Edit Pengaduan</h2>
    
    <?php if(isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if(isset($_GET['success']) && $_GET['success'] == 'updated'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Pengaduan berhasil diperbarui!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5>Form Edit Pengaduan</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="complaints.php?action=edit&id=<?php echo $complaint['id']; ?>">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($complaint['title']); ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Pelapor</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($complaint['user_name']); ?>" disabled>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($complaint['category_name']); ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="Menunggu" <?php echo $complaint['status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                <option value="Diproses" <?php echo $complaint['status'] == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                <option value="Selesai" <?php echo $complaint['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" disabled><?php echo htmlspecialchars($complaint['address']); ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" disabled><?php echo htmlspecialchars($complaint['description']); ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="response" class="form-label">Tanggapan</label>
                    <textarea class="form-control" name="response" id="response" rows="5" placeholder="Tulis tanggapan Anda di sini..."><?php echo isset($complaint['response']) ? htmlspecialchars($complaint['response']) : ''; ?></textarea>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="complaints.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>