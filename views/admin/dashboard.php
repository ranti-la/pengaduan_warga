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
        .card-dashboard {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .card-dashboard:hover {
            transform: translateY(-5px);
        }
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
        }
        .chart-container {
            position: relative;
            height: 250px;
        }
        .quick-action-btn {
            width: 100%;
            margin-bottom: 10px;
        }
        .badge {
            font-size: 0.8rem;
            padding: 0.5em 0.8em;
        }
        .status-badge {
            cursor: pointer;
        }
        .refresh-btn {
            position: absolute;
            top: 15px;
            right: 15px;
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-5">
        <h2><i class="fas fa-tachometer-alt me-2"></i>Admin Balapor</h2>
        
        <!-- Tombol Refresh -->
        <button id="refreshBtn" class="btn btn-sm btn-outline-primary refresh-btn">
            <i class="fas fa-sync-alt"></i> Refresh Data
        </button>
        
        <!-- Bagian Statistik -->
        <div class="row mt-4">
            <div class="col-md-3 mb-3">
                <div class="card card-dashboard bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Total Pengaduan</h6>
                                <p class="stats-number"><?php echo $stats['total']; ?></p>
                            </div>
                            <i class="fas fa-clipboard-list fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-dashboard bg-warning text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Menunggu</h6>
                                <p class="stats-number"><?php echo $stats['menunggu']; ?></p>
                            </div>
                            <i class="fas fa-clock fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-dashboard bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Diproses</h6>
                                <p class="stats-number"><?php echo $stats['diproses']; ?></p>
                            </div>
                            <i class="fas fa-cogs fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-dashboard bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Selesai</h6>
                                <p class="stats-number"><?php echo $stats['selesai']; ?></p>
                            </div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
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
                                    while($count < 5 && $complaint = $recentComplaints->fetch(PDO::FETCH_OBJ)): 
                                        $count++;
                                        $status_class = '';
                                        switch($complaint->status) {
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
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo date('d M Y', strtotime($complaint->created_at)); ?></td>
                                        <td><?php echo htmlspecialchars($complaint->title); ?></td>
                                        <td><?php echo htmlspecialchars($complaint->user_name); ?></td>
                                        <td>
                                            <span class="badge <?php echo $status_class; ?> status-badge" 
                                                  data-complaint-id="<?php echo $complaint->id; ?>"
                                                  data-current-status="<?php echo $complaint->status; ?>">
                                                <?php echo $complaint->status; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="../admin/complaints.php?action=edit&id=<?php echo $complaint->id; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-edit me-1"></i>Kelola
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mt-3">
                            <a href="../admin/complaints.php" class="btn btn-primary">
                                <i class="fas fa-eye me-1"></i>Lihat Semua
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Grafik Statistik -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5><i class="fas fa-chart-pie me-2"></i>Statistik Pengaduan</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="complaintChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
                    </div>
                    <div class="card-body">
                        <a href="../admin/complaints.php?action=create" class="btn btn-primary quick-action-btn">
                            <i class="fas fa-plus me-2"></i>Tambah Pengaduan
                        </a>
                        <a href="../admin/users.php" class="btn btn-success quick-action-btn">
                            <i class="fas fa-users me-2"></i>Kelola Pengguna
                        </a>
                        <a href="../admin/categories.php" class="btn btn-warning quick-action-btn">
                            <i class="fas fa-tags me-2"></i>Kelola Kategori
                        </a>
                        <a href="../admin/reports.php" class="btn btn-danger quick-action-btn">
                            <i class="fas fa-file-pdf me-2"></i>Generate Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk mengubah status -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel">Ubah Status Pengaduan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Ubah status pengaduan:</p>
                    <select class="form-select" id="statusSelect">
                        <option value="Menunggu">Menunggu</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                    <input type="hidden" id="complaintId">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="saveStatusBtn">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data untuk chart
        const complaintData = {
            labels: ['Menunggu', 'Diproses', 'Selesai'],
            datasets: [{
                data: [<?php echo $stats['menunggu']; ?>, <?php echo $stats['diproses']; ?>, <?php echo $stats['selesai']; ?>],
                backgroundColor: ['#ffc107', '#0dcaf0', '#198754'],
                hoverOffset: 4
            }]
        };

        // Config untuk chart
        const config = {
            type: 'doughnut',
            data: complaintData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        };

        // Render chart
        window.onload = function() {
            const ctx = document.getElementById('complaintChart').getContext('2d');
            new Chart(ctx, config);
        };

        // Fungsi untuk refresh data
        document.getElementById('refreshBtn').addEventListener('click', function() {
            location.reload();
        });

        // Fungsi untuk mengubah status
        document.querySelectorAll('.status-badge').forEach(badge => {
            badge.addEventListener('click', function() {
                const complaintId = this.getAttribute('data-complaint-id');
                const currentStatus = this.getAttribute('data-current-status');
                
                document.getElementById('complaintId').value = complaintId;
                document.getElementById('statusSelect').value = currentStatus;
                
                const modal = new bootstrap.Modal(document.getElementById('statusModal'));
                modal.show();
            });
        });

        // Fungsi untuk menyimpan perubahan status
        document.getElementById('saveStatusBtn').addEventListener('click', function() {
            const complaintId = document.getElementById('complaintId').value;
            const newStatus = document.getElementById('statusSelect').value;
            
            // Kirim permintaan AJAX untuk mengubah status
            fetch('../../controllers/AdminController.php?action=updateStatus', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${complaintId}&status=${newStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Perbarui tampilan
                    const badge = document.querySelector(`.status-badge[data-complaint-id="${complaintId}"]`);
                    
                    // Hapus semua kelas status
                    badge.classList.remove('bg-warning', 'bg-info', 'bg-success', 'bg-secondary', 'text-dark', 'text-white');
                    
                    // Tambahkan kelas status yang sesuai
                    switch(newStatus) {
                        case 'Menunggu':
                            badge.classList.add('bg-warning', 'text-dark');
                            break;
                        case 'Diproses':
                            badge.classList.add('bg-info', 'text-white');
                            break;
                        case 'Selesai':
                            badge.classList.add('bg-success', 'text-white');
                            break;
                        default:
                            badge.classList.add('bg-secondary', 'text-white');
                    }
                    
                    // Perbarui teks status
                    badge.textContent = newStatus;
                    badge.setAttribute('data-current-status', newStatus);
                    
                    // Tutup modal
                    bootstrap.Modal.getInstance(document.getElementById('statusModal')).hide();
                    
                    // Refresh halaman untuk memperbarui statistik
                    location.reload();
                } else {
                    alert('Gagal mengubah status: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengubah status.');
            });
        });
    </script>
</body>
</html>

<?php include __DIR__ . '/../../views/shared/footer.php'; ?>