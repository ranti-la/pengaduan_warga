<?php
require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$authController = new AuthController();
$authController->redirectIfNotAdmin();

$adminController = new AdminController();

// Handle status update
if(isset($_GET['action']) && $_GET['action'] == 'update_status' && isset($_GET['id']) && isset($_GET['status'])) {
    $adminController->updateComplaintStatus($_GET['id'], $_GET['status']);
    header("Location: complaints.php");
    exit;
}

// Filter by status
$status_filter = isset($_GET['status']) ? $_GET['status'] : null;
$complaints = $adminController->getComplaints($status_filter);

include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';
?>

<div class="container-fluid mt-5">
    <h2>Kelola Pengaduan</h2>
    
    <div class="card mt-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5>Daftar Pengaduan</h5>
            <div>
                <div class="btn-group">
                    <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        Filter Status
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="complaints.php">Semua</a></li>
                        <li><a class="dropdown-item" href="complaints.php?status=Menunggu">Menunggu</a></li>
                        <li><a class="dropdown-item" href="complaints.php?status=Diproses">Diproses</a></li>
                        <li><a class="dropdown-item" href="complaints.php?status=Selesai">Selesai</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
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
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $complaint['id']; ?>">
                                        Detail
                                    </button>
                                    
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                            Ubah Status
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="complaints.php?action=update_status&id=<?php echo $complaint['id']; ?>&status=Menunggu">Menunggu</a></li>
                                            <li><a class="dropdown-item" href="complaints.php?action=update_status&id=<?php echo $complaint['id']; ?>&status=Diproses">Diproses</a></li>
                                            <li><a class="dropdown-item" href="complaints.php?action=update_status&id=<?php echo $complaint['id']; ?>&status=Selesai">Selesai</a></li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <!-- Modal -->
                                <div class="modal fade" id="detailModal<?php echo $complaint['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Pengaduan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p><strong>Judul:</strong> <?php echo $complaint['title']; ?></p>
                                                        <p><strong>Pelapor:</strong> <?php echo $complaint['user_name']; ?></p>
                                                        <p><strong>Kategori:</strong> <?php echo $complaint['category_name']; ?></p>
                                                        <p><strong>Status:</strong> <span class="badge <?php echo $status_class; ?>"><?php echo $complaint['status']; ?></span></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Tanggal:</strong> <?php echo date('d M Y H:i', strtotime($complaint['created_at'])); ?></p>
                                                        <p><strong>Terakhir Diupdate:</strong> <?php echo date('d M Y H:i', strtotime($complaint['updated_at'])); ?></p>
                                                    </div>
                                                </div>
                                                <p><strong>Alamat:</strong> <?php echo $complaint['address']; ?></p>
                                                <p><strong>Deskripsi:</strong></p>
                                                <p><?php echo $complaint['description']; ?></p>
                                                
                                                <hr>
                                                <h5>Tanggapan</h5>
                                                <!-- Response form would go here -->
                                                <form method="POST" action="add_response.php">
                                                    <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                                    <div class="mb-3">
                                                        <textarea class="form-control" name="response" rows="3" placeholder="Tulis tanggapan..."></textarea>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Kirim Tanggapan</button>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
        </div>
    </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>