<?php
// Menggunakan path absolut untuk require_once
require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$authController = new AuthController();
$authController->redirectIfNotAdmin();

$adminController = new AdminController();
$categories = $adminController->getCategories();

$success = false;
$error = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_category'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        
        if ($adminController->createCategory($name, $description)) {
            $success = "Kategori berhasil ditambahkan!";
            header("Location: categories.php");
            exit;
        } else {
            $error = "Terjadi kesalahan. Silakan coba lagi.";
        }
    }
    
    if (isset($_POST['edit_category'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        
        if ($adminController->updateCategory($id, $name, $description)) {
            $success = "Kategori berhasil diperbarui!";
            header("Location: categories.php");
            exit;
        } else {
            $error = "Terjadi kesalahan. Silakan coba lagi.";
        }
    }
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    if ($adminController->deleteCategory($_GET['id'])) {
        $success = "Kategori berhasil dihapus!";
        header("Location: categories.php");
        exit;
    } else {
        $error = "Terjadi kesalahan. Silakan coba lagi.";
    }
}

// Menggunakan path absolut untuk include
include __DIR__ . '/../shared/header.php';
include __DIR__ . '/../shared/navbar.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border: none;
            border-radius: 10px;
        }
        .card-header {
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #4361ee;
            border-color: #4361ee;
        }
        .btn-primary:hover {
            background-color: #3a56d4;
            border-color: #3a56d4;
        }
        .btn-warning {
            background-color: #f9a826;
            border-color: #f9a826;
        }
        .btn-danger {
            background-color: #e5383b;
            border-color: #e5383b;
        }
        .table th {
            background-color: #f1f5f9;
            font-weight: 600;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .container-fluid {
            padding: 20px;
        }
        h5 {
            font-weight: 700;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-plus-circle me-2"></i>Tambah Kategori Baru</h5>
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="add_category" value="1">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Tambah Kategori
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5><i class="fas fa-list me-2"></i>Daftar Kategori</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Contoh data statis untuk demonstrasi
                                // Dalam aplikasi nyata, data ini akan berasal dari database
                                $sample_categories = [
                                    ['id' => 1, 'name' => 'Infrastruktur', 'description' => 'Keluhan tentang jalan, jembatan, dan fasilitas umum'],
                                    ['id' => 2, 'name' => 'Kebersihan', 'description' => 'Permasalahan sampah dan kebersihan lingkungan'],
                                    ['id' => 3, 'name' => 'Keamanan', 'description' => 'Laporan tentang keamanan lingkungan']
                                ];
                                
                                // Jika $categories kosong, gunakan sample data
                                if ($categories && $categories->rowCount() > 0) {
                                    while ($category = $categories->fetch(PDO::FETCH_ASSOC)): 
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($category['name']); ?></td>
                                    <td><?php echo htmlspecialchars($category['description']); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $category['id']; ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="categories.php?action=delete&id=<?php echo $category['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                        
                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal<?php echo $category['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Kategori</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="edit_category" value="1">
                                                            <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                                            <div class="mb-3">
                                                                <label for="name<?php echo $category['id']; ?>" class="form-label">Nama Kategori</label>
                                                                <input type="text" class="form-control" id="name<?php echo $category['id']; ?>" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="description<?php echo $category['id']; ?>" class="form-label">Deskripsi</label>
                                                                <textarea class="form-control" id="description<?php echo $category['id']; ?>" name="description" rows="3"><?php echo htmlspecialchars($category['description']); ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; 
                                } else {
                                    // Tampilkan data sampel jika tidak ada data dari database
                                    foreach ($sample_categories as $category): 
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($category['name']); ?></td>
                                    <td><?php echo htmlspecialchars($category['description']); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $category['id']; ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="categories.php?action=delete&id=<?php echo $category['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                        
                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal<?php echo $category['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Kategori</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="edit_category" value="1">
                                                            <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                                            <div class="mb-3">
                                                                <label for="name<?php echo $category['id']; ?>" class="form-label">Nama Kategori</label>
                                                                <input type="text" class="form-control" id="name<?php echo $category['id']; ?>" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="description<?php echo $category['id']; ?>" class="form-label">Deskripsi</label>
                                                                <textarea class="form-control" id="description<?php echo $category['id']; ?>" name="description" rows="3"><?php echo htmlspecialchars($category['description']); ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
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
    </div>
</div>

<!-- Bootstrap & jQuery JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>