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

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $complaintId = $_GET['id'];
    if ($userController->deleteComplaint($complaintId, $userId)) {
        $_SESSION['success_message'] = "Pengaduan berhasil dihapus!";
        header("Location: complaint_status.php");
        exit;
    } else {
        $_SESSION['error_message'] = "Gagal menghapus pengaduan. Hanya pengaduan dengan status 'Menunggu' yang dapat dihapus.";
        header("Location: complaint_status.php");
        exit;
    }
}

// Ambil parameter filter jika ada
$status_filter = isset($_GET['status']) ? $_GET['status'] : null;
$complaints = $userController->getComplaints($userId, $status_filter);

// Hitung statistik
$totalComplaints = 0;
$waitingCount = 0;
$processCount = 0;
$completedCount = 0;

if ($complaints) {
    // Clone result set untuk menghitung statistik
    $statsComplaints = $userController->getComplaints($userId);
    if ($statsComplaints) {
        $totalComplaints = $statsComplaints->rowCount();
        
        // Reset pointer dan hitung berdasarkan status
        $statsComplaints->execute();
        while ($complaint = $statsComplaints->fetch(PDO::FETCH_ASSOC)) {
            switch ($complaint['status']) {
                case 'Menunggu':
                    $waitingCount++;
                    break;
                case 'Diproses':
                    $processCount++;
                    break;
                case 'Selesai':
                    $completedCount++;
                    break;
            }
        }
    }
}

// Include header dengan path yang benar
include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';
?>

<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Status Laporan Saya</h2>
        <a href="complaint_form.php" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Ajukan Pengaduan Baru
        </a>
    </div>

    <!-- Notifikasi -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success_message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error_message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <!-- Filter dan Statistik -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Filter Status</h5>
                </div>
                <div class="card-body">
                    <div class="btn-group" role="group">
                        <a href="complaint_status.php" class="btn btn-outline-primary <?php echo !$status_filter ? 'active' : ''; ?>">
                            Semua (<?php echo $totalComplaints; ?>)
                        </a>
                        <a href="complaint_status.php?status=Menunggu" class="btn btn-outline-warning <?php echo $status_filter == 'Menunggu' ? 'active' : ''; ?>">
                            Menunggu (<?php echo $waitingCount; ?>)
                        </a>
                        <a href="complaint_status.php?status=Diproses" class="btn btn-outline-info <?php echo $status_filter == 'Diproses' ? 'active' : ''; ?>">
                            Diproses (<?php echo $processCount; ?>)
                        </a>
                        <a href="complaint_status.php?status=Selesai" class="btn btn-outline-success <?php echo $status_filter == 'Selesai' ? 'active' : ''; ?>">
                            Selesai (<?php echo $completedCount; ?>)
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5>Total Pengaduan</h5>
                    <h2><?php echo $totalComplaints; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Pengaduan -->
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <?php 
                if ($status_filter) {
                    echo "Pengaduan dengan Status: " . $status_filter;
                } else {
                    echo "Semua Pengaduan";
                }
                ?>
            </h5>
            <span class="badge bg-primary"><?php echo $complaints ? $complaints->rowCount() : 0; ?> Data</span>
        </div>
        <div class="card-body">
            <?php if ($complaints && $complaints->rowCount() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $complaints->execute();
                            while ($complaint = $complaints->fetch(PDO::FETCH_ASSOC)): 
                                $status_class = '';
                                $status_icon = '';
                                switch ($complaint['status']) {
                                    case 'Menunggu': 
                                        $status_class = 'bg-warning text-dark'; 
                                        $status_icon = 'fas fa-clock';
                                        break;
                                    case 'Diproses': 
                                        $status_class = 'bg-info text-white'; 
                                        $status_icon = 'fas fa-cogs';
                                        break;
                                    case 'Selesai': 
                                        $status_class = 'bg-success text-white'; 
                                        $status_icon = 'fas fa-check-circle';
                                        break;
                                }
                            ?>
                            <tr>
                                <td>
                                    <div class="small text-muted"><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></div>
                                    <div class="small"><?php echo date('H:i', strtotime($complaint['created_at'])); ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($complaint['title']); ?></div>
                                    <div class="small text-muted"><?php echo substr(htmlspecialchars($complaint['description']), 0, 50); ?>...</div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo htmlspecialchars($complaint['category_name']); ?></span>
                                </td>
                                <td>
                                    <span class="badge <?php echo $status_class; ?>">
                                        <i class="<?php echo $status_icon; ?> me-1"></i>
                                        <?php echo $complaint['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column flex-md-row gap-1">
                                        <!-- Tombol Detail -->
                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                                data-bs-target="#detailModal<?php echo $complaint['id']; ?>"
                                                title="Lihat detail pengaduan">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </button>
                                        
                                        <?php if ($complaint['status'] == 'Menunggu'): ?>
                                            <!-- Tombol Edit -->
                                            <a href="complaint_edit.php?id=<?php echo $complaint['id']; ?>" 
                                               class="btn btn-sm btn-warning"
                                               title="Edit pengaduan">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>
                                            
                                            <!-- Tombol Hapus -->
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal<?php echo $complaint['id']; ?>"
                                                    title="Hapus pengaduan">
                                                <i class="fas fa-trash me-1"></i>Hapus
                                            </button>
                                        <?php else: ?>
                                            <span class="badge bg-secondary mt-1" title="Hanya pengaduan dengan status 'Menunggu' yang dapat diedit/dihapus">
                                                <i class="fas fa-lock me-1"></i>Terkunci
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Modal Detail -->
                                    <div class="modal fade" id="detailModal<?php echo $complaint['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Pengaduan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <p><strong>Judul:</strong> <?php echo htmlspecialchars($complaint['title']); ?></p>
                                                            <p><strong>Kategori:</strong> <?php echo htmlspecialchars($complaint['category_name']); ?></p>
                                                            <p><strong>Status:</strong> 
                                                                <span class="badge <?php echo $status_class; ?>">
                                                                    <i class="<?php echo $status_icon; ?> me-1"></i>
                                                                    <?php echo $complaint['status']; ?>
                                                                </span>
                                                            </p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong>Tanggal Dibuat:</strong> <?php echo date('d M Y H:i', strtotime($complaint['created_at'])); ?></p>
                                                            <p><strong>Terakhir Diupdate:</strong> <?php echo date('d M Y H:i', strtotime($complaint['updated_at'])); ?></p>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <strong>Alamat:</strong>
                                                        <p class="border p-2 rounded bg-light"><?php echo htmlspecialchars($complaint['address']); ?></p>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <strong>Deskripsi:</strong>
                                                        <div class="border p-3 bg-light rounded">
                                                            <?php echo nl2br(htmlspecialchars($complaint['description'])); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    <?php if ($complaint['status'] == 'Menunggu'): ?>
                                                        <a href="complaint_edit.php?id=<?php echo $complaint['id']; ?>" class="btn btn-warning">
                                                            <i class="fas fa-edit me-1"></i>Edit Pengaduan
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Modal Hapus -->
                                    <div class="modal fade" id="deleteModal<?php echo $complaint['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Konfirmasi Hapus Pengaduan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Apakah Anda yakin ingin menghapus pengaduan ini?</p>
                                                    <div class="alert alert-warning">
                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                        <strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan!
                                                    </div>
                                                    <p><strong>Judul:</strong> <?php echo htmlspecialchars($complaint['title']); ?></p>
                                                    <p><strong>Tanggal:</strong> <?php echo date('d M Y', strtotime($complaint['created_at'])); ?></p>
                                                    <p><strong>Status:</strong> <span class="badge <?php echo $status_class; ?>"><?php echo $complaint['status']; ?></span></p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="fas fa-times me-1"></i>Batal
                                                    </button>
                                                    <a href="complaint_status.php?action=delete&id=<?php echo $complaint['id']; ?>" class="btn btn-danger">
                                                        <i class="fas fa-trash me-1"></i>Ya, Hapus
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada pengaduan</h5>
                    <p class="text-muted">
                        <?php 
                        if ($status_filter) {
                            echo "Tidak ada pengaduan dengan status: " . $status_filter;
                        } else {
                            echo "Anda belum mengajukan pengaduan apapun.";
                        }
                        ?>
                    </p>
                    <a href="complaint_form.php" class="btn btn-primary mt-2">
                        <i class="fas fa-plus-circle me-2"></i>Ajukan Pengaduan Pertama
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
    font-weight: 600;
}

.table th {
    border-top: none;
    font-weight: 600;
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.85em;
    padding: 0.5em 0.8em;
}

.btn-group .btn {
    border-radius: 6px;
    margin-right: 5px;
}

.btn-group .btn.active {
    font-weight: 600;
}

.btn-sm {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

/* Tooltip styling */
[title] {
    position: relative;
}

[title]:hover::after {
    content: attr(title);
    position: absolute;
    bottom: -30px;
    left: 50%;
    transform: translateX(-50%);
    background-color: #333;
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
    white-space: nowrap;
    z-index: 1000;
}
</style>

<script>
// Konfirmasi hapus
function confirmDelete(complaintId, complaintTitle) {
    if (confirm('Apakah Anda yakin ingin menghapus pengaduan "' + complaintTitle + '"?')) {
        window.location.href = 'complaint_status.php?action=delete&id=' + complaintId;
    }
}

// Auto close alert setelah 5 detik
setTimeout(function() {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        var bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>

<?php 
// Include footer dengan path yang benar
include __DIR__ . '/../shared/footer.php'; 
?>