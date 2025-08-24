<?php
require_once '../controllers/AuthController.php';
require_once '../controllers/AdminController.php';

$authController = new AuthController();
$authController->redirectIfNotAdmin();

$adminController = new AdminController();
$categories = $adminController->getCategories();

$success = false;
$error = false;

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['add_category'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        
        if($adminController->createCategory($name, $description)) {
            $success = "Kategori berhasil ditambahkan!";
            header("Location: categories.php");
            exit;
        } else {
            $error = "Terjadi kesalahan. Silakan coba lagi.";
        }
    }
    
    if(isset($_POST['edit_category'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        
        if($adminController->updateCategory($id, $name, $description)) {
            $success = "Kategori berhasil diperbarui!";
            header("Location: categories.php");
            exit;
        } else {
            $error = "Terjadi kesalahan. Silakan coba lagi.";
        }
    }
}

// Handle delete
if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    if($adminController->deleteCategory($_GET['id'])) {
        $success = "Kategori berhasil dihapus!";
        header("Location: categories.php");
        exit;
    } else {
        $error = "Terjadi kesalahan. Silakan coba lagi.";
    }
}

include '../views/shared/header.php';
include '../views/shared/navbar.php';
?>

<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Tambah Kategori Baru</h5>
                </div>
                <div class="card-body">
                    <?php if($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if($error): ?>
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
                        
                        <button type="submit" class="btn btn-primary">Tambah Kategori</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Daftar Kategori</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($category = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo $category['name']; ?></td>
                                    <td><?php echo $category['description']; ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $category['id']; ?>">
                                            Edit
                                        </button>
                                        <a href="categories.php?action=delete&id=<?php echo $category['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                                        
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
                                                                <input type="text" class="form-control" id="name<?php echo $category['id']; ?>" name="name" value="<?php echo $category['name']; ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="description<?php echo $category['id']; ?>" class="form-label">Deskripsi</label>
                                                                <textarea class="form-control" id="description<?php echo $category['id']; ?>" name="description" rows="3"><?php echo $category['description']; ?></textarea>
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