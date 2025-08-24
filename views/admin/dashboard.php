<?php
require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$authController = new AuthController();
$authController->redirectIfNotAdmin();

$adminController = new AdminController();
$stats = $adminController->getComplaintStats();
$recentComplaints = $adminController->getComplaints();

include __DIR__ . '/../../views/shared/header.php';
include __DIR__ . '/../../views/shared/navbar.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ... (styles tetap sama) ... */
    </style>
</head>
<body>
    <div class="container-fluid mt-5">
        <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h2>
        
        <!-- ... (bagian statistik tetap sama) ... -->
        
        <div class="row mt-5">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="fas fa-list me-2"></i>Pengaduan Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Judul</th>
                                        <th>Pelapor</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $count = 0;
                                    // PERBAIKAN: Ganti PDO::FETCH_ASSOBJ dengan PDO::FETCH_OBJ
                                    while($count < 5 && $complaint = $recentComplaints->fetch(PDO::FETCH_OBJ)): 
                                        $count++;
                                        $status_class = '';
                                        switch($complaint->status) {
                                            case 'Menunggu': 
                                                $status_class = 'bg-warning'; 
                                                break;
                                            case 'Diproses': 
                                                $status_class = 'bg-info'; 
                                                break;
                                            case 'Selesai': 
                                                $status_class = 'bg-success'; 
                                                break;
                                            default:
                                                $status_class = 'bg-secondary';
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo date('d M Y', strtotime($complaint->created_at)); ?></td>
                                        <td><?php echo htmlspecialchars($complaint->title); ?></td>
                                        <td><?php echo htmlspecialchars($complaint->user_name); ?></td>
                                        <td><span class="badge <?php echo $status_class; ?>"><?php echo $complaint->status; ?></span></td>
                                        <td>
                                            <a href="complaints.php?action=edit&id=<?php echo $complaint->id; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-edit me-1"></i>Kelola
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mt-3">
                            <a href="complaints.php" class="btn btn-primary">
                                <i class="fas fa-eye me-1"></i>Lihat Semua
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- ... (bagian chart dan quick actions tetap sama) ... -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ... (script chart tetap sama) ...
    </script>
</body>
</html>

<?php include __DIR__ . '/../../views/shared/footer.php'; ?>