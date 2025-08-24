<?php
require_once '../controllers/AuthController.php';
require_once '../controllers/AdminController.php';

$authController = new AuthController();
$authController->redirectIfNotAdmin();

$adminController = new AdminController();
$users = $adminController->getUsers();

include '../views/shared/header.php';
include '../views/shared/navbar.php';
?>

<div class="container-fluid mt-5">
    <h2>Data Warga</h2>
    
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5>Daftar Warga Terdaftar</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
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
                        <?php while($user = $users->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo $user['name']; ?></td>
                            <td><?php echo $user['email']; ?></td>
                            <td><?php echo $user['address']; ?></td>
                            <td><span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'primary'; ?>"><?php echo $user['role']; ?></span></td>
                            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td><span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'danger'; ?>"><?php echo $user['is_active'] ? 'Aktif' : 'Nonaktif'; ?></span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $user['id']; ?>">
                                    Detail
                                </button>
                                
                                <!-- Modal -->
                                <div class="modal fade" id="detailModal<?php echo $user['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Warga</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Nama:</strong> <?php echo $user['name']; ?></p>
                                                <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                                                <p><strong>Alamat:</strong> <?php echo $user['address']; ?></p>
                                                <p><strong>Role:</strong> <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'primary'; ?>"><?php echo $user['role']; ?></span></p>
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
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../views/shared/footer.php'; ?>