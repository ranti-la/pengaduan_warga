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

// Ambil statistik pengaduan dengan error handling
$complaintStats = $userController->getComplaintStats($userId);
if ($complaintStats === false) {
    // Jika gagal mengambil statistik, set nilai default
    $totalComplaints = 0;
    $waitingCount = 0;
    $processCount = 0;
    $completedCount = 0;
} else {
    $totalComplaints = $complaintStats['total'] ?? 0;
    $waitingCount = $complaintStats['menunggu'] ?? 0;
    $processCount = $complaintStats['diproses'] ?? 0;
    $completedCount = $complaintStats['selesai'] ?? 0;
}

// Ambil 5 pengaduan terbaru untuk ditampilkan dengan error handling
$recentComplaints = $userController->getComplaints($userId);
$hasRecentComplaints = false;
$recentComplaintsData = [];

if ($recentComplaints !== false) {
    $recentComplaints->execute();
    $recentComplaintsData = $recentComplaints->fetchAll(PDO::FETCH_ASSOC);
    $hasRecentComplaints = count($recentComplaintsData) > 0;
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
        <div class="col-md-3">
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
        <div class="col-md-3">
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
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">Diproses</h5>
                            <h2 class="card-text"><?php echo $processCount; ?></h2>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-cogs fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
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
            <?php if ($hasRecentComplaints): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 0;
                            foreach ($recentComplaintsData as $complaint): 
                                if ($count >= 5) break;
                                $count++;
                                
                                $status_class = '';
                                $status_icon = '';
                                switch ($complaint['status'] ?? '') {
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
                                    default:
                                        $status_class = 'bg-secondary text-white';
                                        $status_icon = 'fas fa-question-circle';
                                        break;
                                }
                                
                                // Validasi dan format tanggal
                                $created_at = !empty($complaint['created_at']) ? $complaint['created_at'] : '';
                                $formatted_date = '';
                                $formatted_time = '';
                                
                                if (!empty($created_at)) {
                                    try {
                                        $date = new DateTime($created_at);
                                        $formatted_date = $date->format('d M Y');
                                        $formatted_time = $date->format('H:i');
                                    } catch (Exception $e) {
                                        $formatted_date = 'Tanggal invalid';
                                        $formatted_time = '';
                                    }
                                }
                            ?>
                            <tr>
                                <td>
                                    <?php if (!empty($formatted_date)): ?>
                                        <div class="small text-muted"><?php echo $formatted_date; ?></div>
                                        <div class="small"><?php echo $formatted_time; ?></div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo !empty($complaint['title']) ? htmlspecialchars($complaint['title']) : '<span class="text-muted">-</span>'; ?></div>
                                    <div class="small text-muted"><?php echo !empty($complaint['description']) ? substr(htmlspecialchars($complaint['description']), 0, 50) . '...' : ''; ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo !empty($complaint['category_name']) ? htmlspecialchars($complaint['category_name']) : '<span class="text-muted">-</span>'; ?></span>
                                </td>
                                <td>
                                    <span class="badge <?php echo $status_class; ?>">
                                        <i class="<?php echo $status_icon; ?> me-1"></i>
                                        <?php echo !empty($complaint['status']) ? $complaint['status'] : 'Tidak diketahui'; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada pengaduan</h5>
                    <p class="text-muted">Anda belum mengajukan pengaduan apapun.</p>
                    <a href="complaint_form.php" class="btn btn-primary mt-2">
                        <i class="fas fa-plus-circle me-2"></i>Ajukan Pengaduan Pertama
                    </a>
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

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}
</style>

<script>
// Auto close alert setelah 5 detik
setTimeout(function() {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        var bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>

<?php include __DIR__ . '/../shared/footer.php'; ?>