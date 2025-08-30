<?php
require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$authController = new AuthController();
$authController->redirectIfNotAdmin();

$adminController = new AdminController();

// Handle status update via GET
if(isset($_GET['action']) && $_GET['action'] == 'update_status' && isset($_GET['id']) && isset($_GET['status'])) {
    $adminController->updateComplaintStatus($_GET['id'], $_GET['status']);
    header("Location: complaints.php");
    exit;
}

// Handle create complaint form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_complaint'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $address = $_POST['address'];
    $category_id = $_POST['category_id'];
    $user_id = !empty($_POST['user_id']) ? $_POST['user_id'] : null;
    
    if ($adminController->createComplaint($title, $description, $address, $category_id, $user_id)) {
        $_SESSION['success_message'] = "Pengaduan berhasil dibuat";
        header("Location: complaints.php");
        exit();
    } else {
        $error = "Gagal membuat pengaduan";
    }
}

// Tangani action yang diminta
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

if ($action === 'edit' && $id > 0) {
    // Ambil data pengaduan berdasarkan ID
    $complaint = $adminController->getComplaintById($id);
    
    if (!$complaint) {
        // Redirect jika pengaduan tidak ditemukan
        $_SESSION['error_message'] = "Pengaduan tidak ditemukan";
        header("Location: complaints.php");
        exit();
    }
    
    // Proses form jika disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $status = $_POST['status'];
        $response = $_POST['response'];
        
        if ($adminController->updateComplaint($id, $status, $response)) {
            $_SESSION['success_message'] = "Pengaduan berhasil diperbarui";
            header("Location: complaints.php?action=edit&id=$id&success=updated");
            exit();
        } else {
            $error = "Gagal mengupdate pengaduan";
        }
    }
    
    // Tampilkan form edit
    include __DIR__ . '/complaint_edit.php';
    exit();
} elseif ($action === 'create') {
    // Tampilkan form create
    include __DIR__ . '/complaint_create.php';
    exit();
}

// Filter by status (for the list view)
$status_filter = isset($_GET['status']) ? $_GET['status'] : null;
$complaints = $adminController->getComplaints($status_filter);

include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';
?>

<div class="container-fluid mt-5">
    <h2>Kelola Pengaduan</h2>
    
    <?php if(isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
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
                        <?php 
                        if($complaints) {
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
                            <td><?php echo $complaint['title']; ?></td>
                            <td><?php echo $complaint['user_name']; ?></td>
                            <td><?php echo $complaint['category_name']; ?></td>
                            <td><span class="badge <?php echo $status_class; ?>"><?php echo $complaint['status']; ?></span></td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $complaint['id']; ?>">
                                        Detail
                                    </button>
                                    
                                    <a href="complaints.php?action=edit&id=<?php echo $complaint['id']; ?>" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>
                                    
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
                                                
                                                <?php if(!empty($complaint['response'])): ?>
                                                <hr>
                                                <h5>Tanggapan</h5>
                                                <p><?php echo $complaint['response']; ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        } else {
                            echo '<tr><td colspan="6" class="text-center">Tidak ada pengaduan</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>