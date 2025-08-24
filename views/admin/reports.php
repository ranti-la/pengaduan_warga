<?php
require_once '../controllers/AuthController.php';
require_once '../controllers/AdminController.php';

$authController = new AuthController();
$authController->redirectIfNotAdmin();

$adminController = new AdminController();
$stats = $adminController->getComplaintStats();
$complaints = $adminController->getComplaints();

include '../views/shared/header.php';
include '../views/shared/navbar.php';
?>

<div class="container-fluid mt-5">
    <h2>Laporan dan Rekap</h2>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5>Rekap Pengaduan</h5>
                    <div>
                        <button class="btn btn-light me-2" onclick="window.print()">Cetak</button>
                        <a href="export.php?type=pdf" class="btn btn-light me-2">Export PDF</a>
                        <a href="export.php?type=excel" class="btn btn-light">Export Excel</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-light text-center p-3">
                                <h5>Total Pengaduan</h5>
                                <h3><?php echo $stats['total']; ?></h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-dark text-center p-3">
                                <h5>Menunggu</h5>
                                <h3><?php echo $stats['menunggu']; ?></h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white text-center p-3">
                                <h5>Diproses</h5>
                                <h3><?php echo $stats['diproses']; ?></h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white text-center p-3">
                                <h5>Selesai</h5>
                                <h3><?php echo $stats['selesai']; ?></h3>
                            </div>
                        </div>
                    </div>
                    
                    <h5>Data Pengaduan</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Judul</th>
                                    <th>Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($complaint = $complaints->fetch(PDO::FETCH_ASSOC)): 
                                    $status_class = '';
                                    switch($complaint['status']) {
                                        case 'Menunggu': $status_class = 'bg-warning'; break;
                                        case 'Diproses': $status_class = 'bg-info'; break;
                                        case 'Selesai': $status_class = 'bg-success'; break;
                                    }
                                ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></td>
                                    <td><?php echo $complaint['title']; ?></td>
                                    <td><?php echo $complaint['user_name']; ?></td>
                                    <td><?php echo $complaint['category_name']; ?></td>
                                    <td><span class="badge <?php echo $status_class; ?>"><?php echo $complaint['status']; ?></span></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../views/shared/footer.php'; ?>