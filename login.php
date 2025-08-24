<?php
require_once 'controllers/AuthController.php';

$authController = new AuthController();

// Redirect if already logged in
if($authController->isLoggedIn()) {
    if($authController->isAdmin()) {
        header("Location: views/admin/dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = false;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if($authController->login($email, $password)) {
        if($authController->isAdmin()) {
            header("Location: views/admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = true;
    }
}

include 'views/shared/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Login</h4>
                </div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger">Email atau password salah!</div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                    
                    <div class="mt-3">
                        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/shared/footer.php'; ?>