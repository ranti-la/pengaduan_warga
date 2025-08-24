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

// Ambil data pengaduan pengguna dengan error handling
$complaints = $userController->getComplaints($userId);
$totalComplaints = 0;
$waitingCount = 0;
$processCount = 0;
$completedCount = 0;

if ($complaints !== false) {
    $totalComplaints = $complaints->rowCount();
    
    // Reset pointer untuk iterasi ulang
    $complaints->execute();
    while ($complaint = $complaints->fetch(PDO::FETCH_ASSOC)) {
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

// Ambil 5 pengaduan terbaru untuk ditampilkan dengan error handling
$recentComplaints = $userController->getComplaints($userId);
if ($recentComplaints !== false) {
    $recentComplaints->execute();
}

// Include header dengan path yang benar
include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';
?>

<div class="container mt-4">
    <!-- Header Dashboard -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard Warga</h2>
        <a href="complaint_form.php" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i> Ajukan Pengaduan Baru
        </a>
    </div>

    <!-- Statistik Ringkas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">Total Pengaduan</h5>
                            <h2 class="card-text"><?php echo $totalComplaints; ?></h2>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-clipboard-list fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">Menunggu</h5>
                            <h2 class="card-text"><?php echo $waitingCount; ?></h2>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-clock fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">Selesai</h5>
                            <h2 class="card-text"><?php echo $completedCount; ?></h2>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengaduan Terbaru -->
    <div class="card mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pengaduan Terbaru</h5>
            <a href="complaint_status.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <?php if ($recentComplaints !== false && $recentComplaints->rowCount() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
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
                            $count = 0;
                            // Reset pointer untuk iterasi
                            $recentComplaints->execute();
                            while ($complaint = $recentComplaints->fetch(PDO::FETCH_ASSOC) && $count < 5): 
                                $count++;
                                
                                // Validasi data sebelum digunakan
                                $status_class = '';
                                $created_at = isset($complaint['created_at']) ? $complaint['created_at'] : '';
                                $title = isset($complaint['title']) ? $complaint['title'] : '';
                                $category_name = isset($complaint['category_name']) ? $complaint['category_name'] : '';
                                $status = isset($complaint['status']) ? $complaint['status'] : '';
                                $complaint_id = isset($complaint['id']) ? $complaint['id'] : '';
                                $description = isset($complaint['description']) ? $complaint['description'] : '';
                                $address = isset($complaint['address']) ? $complaint['address'] : '';
                                $updated_at = isset($complaint['updated_at']) ? $complaint['updated_at'] : '';
                                
                                switch ($status) {
                                    case 'Menunggu': 
                                        $status_class = 'bg-warning text-dark'; 
                                        break;
                                    case 'Diproses': 
                                        $status_class = 'bg-info text-white'; 
                                        break;
                                    case 'Selesai': 
                                        $status_class = 'bg-success text-white'; 
                                        break;
                                    default:
                                        $status_class = 'bg-secondary text-white';
                                        break;
                                }
                            ?>
                            <tr>
                                <td>
                                    <?php if (!empty($created_at)): ?>
                                        <?php echo date('d M Y', strtotime($created_at)); ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo !empty($title) ? htmlspecialchars($title) : '<span class="text-muted">-</span>'; ?></td>
                                <td><?php echo !empty($category_name) ? htmlspecialchars($category_name) : '<span class="text-muted">-</span>'; ?></td>
                                <td>
                                    <span class="badge <?php echo $status_class; ?>">
                                        <?php echo !empty($status) ? $status : 'Tidak diketahui'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($complaint_id)): ?>
                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                                data-bs-target="#detailModal<?php echo $complaint_id; ?>">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </button>
                                        
                                        <!-- Modal Detail -->
                                        <div class="modal fade" id="detailModal<?php echo $complaint_id; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Detail Pengaduan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <p><strong>Judul:</strong> <?php echo !empty($title) ? htmlspecialchars($title) : '-'; ?></p>
                                                                <p><strong>Kategori:</strong> <?php echo !empty($category_name) ? htmlspecialchars($category_name) : '-'; ?></p>
                                                                <p><strong>Status:</strong> 
                                                                    <span class="badge <?php echo $status_class; ?>">
                                                                        <?php echo !empty($status) ? $status : 'Tidak diketahui'; ?>
                                                                    </span>
                                                                </p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p><strong>Tanggal Dibuat:</strong> 
                                                                    <?php if (!empty($created_at)): ?>
                                                                        <?php echo date('d M Y H:i', strtotime($created_at)); ?>
                                                                    <?php else: ?>
                                                                        <span class="text-muted">-</span>
                                                                    <?php endif; ?>
                                                                </p>
                                                                <p><strong>Terakhir Diupdate:</strong> 
                                                                    <?php if (!empty($updated_at)): ?>
                                                                        <?php echo date('d M Y H:i', strtotime($updated_at)); ?>
                                                                    <?php else: ?>
                                                                        <span class="text-muted">-</span>
                                                                    <?php endif; ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <p><strong>Alamat:</strong> <?php echo !empty($address) ? htmlspecialchars($address) : '-'; ?></p>
                                                        <p><strong>Deskripsi:</strong></p>
                                                        <div class="border p-3 bg-light rounded">
                                                            <?php echo !empty($description) ? nl2br(htmlspecialchars($description)) : '<span class="text-muted">Tidak ada deskripsi</span>'; ?>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada pengaduan yang diajukan.</p>
                    <a href="complaint_form.php" class="btn btn-primary">Ajukan Pengaduan Pertama Anda</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Informasi dan Panduan -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Cara Mengajukan Pengaduan</h5>
                </div>
                <div class="card-body">
                    <ol class="list-group list-group-numbered">
                        <li class="list-group-item border-0">Klik tombol "Ajukan Pengaduan Baru"</li>
                        <li class="list-group-item border-0">Isi form dengan data yang lengkap dan jelas</li>
                        <li class="list-group-item border-0">Pastikan alamat kejadian sesuai</li>
                        <li class="list-group-item border-0">Pilih kategori yang sesuai dengan pengaduan</li>
                        <li class="list-group-item border-0">Submit form dan tunggu konfirmasi</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Status Pengaduan</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-warning me-2">Menunggu</span>
                        <span>Pengaduan telah diterima dan menunggu ditindaklanjuti</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-info me-2">Diproses</span>
                        <span>Pengaduan sedang dalam proses penanganan</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-success me-2">Selesai</span>
                        <span>Pengaduan telah selesai ditangani</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    transition: transform 0.3s;
    border: none;
    border-radius: 10px;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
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
</style>

<?php include __DIR__ . '/../shared/footer.php'; ?>