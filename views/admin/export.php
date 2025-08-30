<?php
require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$authController = new AuthController();
$authController->redirectIfNotAdmin();

$adminController = new AdminController();
$stats = $adminController->getComplaintStats();
$complaints = $adminController->getComplaints();

// Data contoh jika database kosong
$sample_stats = [
    'total' => 15,
    'menunggu' => 5,
    'diproses' => 7,
    'selesai' => 3
];

$sample_complaints = [
    [
        'created_at' => '2023-05-10 14:30:00',
        'title' => 'Jalan Rusak di RT 05',
        'user_name' => 'Ahmad Sutisna',
        'category_name' => 'Infrastruktur',
        'status' => 'Menunggu'
    ],
    [
        'created_at' => '2023-05-12 09:15:00',
        'title' => 'Sampah Menumpuk di Gang 2',
        'user_name' => 'Siti Rahayu',
        'category_name' => 'Kebersihan',
        'status' => 'Diproses'
    ],
    [
        'created_at' => '2023-05-15 16:45:00',
        'title' => 'Penerangan Jalan Tidak Berfungsi',
        'user_name' => 'Budi Santoso',
        'category_name' => 'Infrastruktur',
        'status' => 'Selesai'
    ],
    [
        'created_at' => '2023-05-18 11:20:00',
        'title' => 'Banjir di Depan Masjid',
        'user_name' => 'Rina Wijaya',
        'category_name' => 'Lingkungan',
        'status' => 'Diproses'
    ],
    [
        'created_at' => '2023-05-20 13:10:00',
        'title' => 'Pos Ronda Rusak',
        'user_name' => 'Dedi Kurniawan',
        'category_name' => 'Fasilitas Umum',
        'status' => 'Menunggu'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan dan Rekap - Sistem Pengaduan Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .card-header {
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }
        .table th {
            background-color: #f1f5f9;
            font-weight: 600;
        }
        .badge {
            font-size: 0.85em;
            padding: 0.5em 0.75em;
        }
        h2 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .stat-card {
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .btn-export {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        .btn-export:hover {
            background-color: #5a6268;
            border-color: #545b62;
            color: white;
        }
        @media print {
            .no-print {
                display: none;
            }
            .card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>
<body>
<?php 
include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';
?>

<div class="container-fluid mt-5">
    <h2><i class="fas fa-chart-bar me-2"></i>Laporan dan Rekap</h2>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Rekap Pengaduan</h5>
                    <div class="no-print">
                        <button class="btn btn-light me-2" onclick="window.print()">
                            <i class="fas fa-print me-1"></i> Cetak
                        </button>
                        <a href="export.php?type=pdf" class="btn btn-export me-2">
                            <i class="fas fa-file-pdf me-1"></i> Export PDF
                        </a>
                        <a href="export.php?type=excel" class="btn btn-export">
                            <i class="fas fa-file-excel me-1"></i> Export Excel
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card stat-card bg-light text-center p-3">
                                <h5>Total Pengaduan</h5>
                                <h3><?php echo isset($stats['total']) ? $stats['total'] : $sample_stats['total']; ?></h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card bg-warning text-dark text-center p-3">
                                <h5>Menunggu</h5>
                                <h3><?php echo isset($stats['menunggu']) ? $stats['menunggu'] : $sample_stats['menunggu']; ?></h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card bg-info text-white text-center p-3">
                                <h5>Diproses</h5>
                                <h3><?php echo isset($stats['diproses']) ? $stats['diproses'] : $sample_stats['diproses']; ?></h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card bg-success text-white text-center p-3">
                                <h5>Selesai</h5>
                                <h3><?php echo isset($stats['selesai']) ? $stats['selesai'] : $sample_stats['selesai']; ?></h3>
                            </div>
                        </div>
                    </div>
                    
                    <h5><i class="fas fa-table me-2"></i>Data Pengaduan</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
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
                                <?php 
                                if ($complaints && $complaints->rowCount() > 0) {
                                    while($complaint = $complaints->fetch(PDO::FETCH_ASSOC)): 
                                        $status_class = '';
                                        switch($complaint['status']) {
                                            case 'Menunggu': $status_class = 'bg-warning'; break;
                                            case 'Diproses': $status_class = 'bg-info'; break;
                                            case 'Selesai': $status_class = 'bg-success'; break;
                                        }
                                ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['category_name']); ?></td>
                                    <td><span class="badge <?php echo $status_class; ?>"><?php echo $complaint['status']; ?></span></td>
                                </tr>
                                <?php endwhile; 
                                } else {
                                    // Tampilkan data contoh jika database kosong
                                    foreach($sample_complaints as $complaint): 
                                        $status_class = '';
                                        switch($complaint['status']) {
                                            case 'Menunggu': $status_class = 'bg-warning'; break;
                                            case 'Diproses': $status_class = 'bg-info'; break;
                                            case 'Selesai': $status_class = 'bg-success'; break;
                                        }
                                ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['category_name']); ?></td>
                                    <td><span class="badge <?php echo $status_class; ?>"><?php echo $complaint['status']; ?></span></td>
                                </tr>
                                <?php endforeach; 
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>