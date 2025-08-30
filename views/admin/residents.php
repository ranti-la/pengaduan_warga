<?php
require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$authController = new AuthController();
$authController->redirectIfNotAdmin();

$adminController = new AdminController();
$users = $adminController->getUsers();

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $adminController->deleteUser($id);
    
    if ($result) {
        echo "<script>
            alert('Data warga berhasil dihapus!');
            window.location.href = 'residents.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Gagal menghapus data warga. Pastikan data tidak memiliki relasi dengan data lain atau Anda tidak menghapus akun admin.');
            window.location.href = 'residents.php';
        </script>";
        exit;
    }
}

// Data contoh jika database kosong
$sample_users = [
    [
        'id' => 1,
        'name' => 'Ahmad Sutisna',
        'email' => 'ahmad@example.com',
        'address' => 'Jl. Merdeka No. 123',
        'role' => 'warga',
        'created_at' => '2023-01-15 10:30:00',
        'is_active' => true
    ],
    [
        'id' => 2,
        'name' => 'Siti Rahayu',
        'email' => 'siti@example.com',
        'address' => 'Jl. Sudirman No. 45',
        'role' => 'warga',
        'created_at' => '2023-02-20 14:25:00',
        'is_active' => true
    ],
    [
        'id' => 3,
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'address' => 'Jl. Gatot Subroto No. 78',
        'role' => 'admin',
        'created_at' => '2023-03-10 09:15:00',
        'is_active' => true
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Warga - Sistem Pengaduan Warga</title>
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
        .btn-info {
            background-color: #17a2b8;
            border-color: #17a2b8;
        }
        .btn-info:hover {
            background-color: #138496;
            border-color: #138496;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #bb2d3b;
            border-color: #bb2d3b;
        }
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .admin-user {
            background-color: #fff3cd;
        }
    </style>
</head>
<body>
<?php 
include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';
?>

<div class="container-fluid mt-5">
    <h2><i class="fas fa-users me-2"></i>Data Warga</h2>
    
    <div class="card mt-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Warga Terdaftar</h5>
            <a href="residents.php" class="btn btn-light btn-sm">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Role</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $hasData = false;
                        if ($users && $users->rowCount() > 0) {
                            $hasData = true;
                            while($user = $users->fetch(PDO::FETCH_ASSOC)): 
                                $isAdmin = $user['role'] == 'admin';
                                $isCurrentUser = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id'];
                        ?>
                        <tr class="<?php echo $isAdmin ? 'admin-user' : ''; ?>">
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['address']); ?></td>
                            <td><span class="badge bg-<?php echo $isAdmin ? 'danger' : 'primary'; ?>"><?php echo $user['role']; ?></span></td>
                            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td><span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'danger'; ?>"><?php echo $user['is_active'] ? 'Aktif' : 'Nonaktif'; ?></span></td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $user['id']; ?>">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </button>
                                    
                                    <?php if (!$isAdmin && !$isCurrentUser): ?>
                                    <a href="residents.php?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data warga <?php echo htmlspecialchars($user['name']); ?>? Tindakan ini tidak dapat dibatalkan.')">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-secondary" disabled title="<?php echo $isAdmin ? 'Tidak dapat menghapus akun admin' : 'Tidak dapat menghapus akun sendiri'; ?>">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Modal -->
                                <div class="modal fade" id="detailModal<?php echo $user['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Warga</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Nama:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                                                <p><strong>Alamat:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                                                <p><strong>Role:</strong> <span class="badge bg-<?php echo $isAdmin ? 'danger' : 'primary'; ?>"><?php echo $user['role']; ?></span></p>
                                                <p><strong>Status:</strong> <span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'danger'; ?>"><?php echo $user['is_active'] ? 'Aktif' : 'Nonaktif'; ?></span></p>
                                                <p><strong>Tanggal Daftar:</strong> <?php echo date('d M Y H:i', strtotime($user['created_at'])); ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; 
                        } 
                        
                        if (!$hasData) {
                            // Tampilkan data contoh jika database kosong
                            foreach($sample_users as $user):
                                $isAdmin = $user['role'] == 'admin';
                                $isCurrentUser = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id'];
                        ?>
                        <tr class="<?php echo $isAdmin ? 'admin-user' : ''; ?>">
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['address']); ?></td>
                            <td><span class="badge bg-<?php echo $isAdmin ? 'danger' : 'primary'; ?>"><?php echo $user['role']; ?></span></td>
                            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td><span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'danger'; ?>"><?php echo $user['is_active'] ? 'Aktif' : 'Nonaktif'; ?></span></td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $user['id']; ?>">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </button>
                                    
                                    <?php if (!$isAdmin && !$isCurrentUser): ?>
                                    <a href="residents.php?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data warga <?php echo htmlspecialchars($user['name']); ?>? Tindakan ini tidak dapat dibatalkan.')">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-secondary" disabled title="<?php echo $isAdmin ? 'Tidak dapat menghapus akun admin' : 'Tidak dapat menghapus akun sendiri'; ?>">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Modal -->
                                <div class="modal fade" id="detailModal<?php echo $user['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Warga</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Nama:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                                                <p><strong>Alamat:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                                                <p><strong>Role:</strong> <span class="badge bg-<?php echo $isAdmin ? 'danger' : 'primary'; ?>"><?php echo $user['role']; ?></span></p>
                                                <p><strong>Status:</strong> <span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'danger'; ?>"><?php echo $user['is_active'] ? 'Aktif' : 'Nonaktif'; ?></span></p>
                                                <p><strong>Tanggal Daftar:</strong> <?php echo date('d M Y H:i', strtotime($user['created_at'])); ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; 
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Enable tooltips
    $(function () {
        $('[title]').tooltip();
    });
</script>
</body>
</html>