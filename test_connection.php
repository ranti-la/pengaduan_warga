<?php
// File untuk testing koneksi dan struktur file
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fungsi untuk mengecek file
function checkFile($path, $name) {
    if (file_exists($path)) {
        return "<div class='text-success'>✓ $name ditemukan</div>";
    } else {
        return "<div class='text-danger'>✗ $name TIDAK ditemukan di: $path</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Connection - Sistem Pengaduan Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Testing System Connection</h2>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">1. Checking Config File</h5>
            </div>
            <div class="card-body">
                <?php
                $configPath = __DIR__ . '/config/database.php';
                echo checkFile($configPath, 'config/database.php');
                
                if (file_exists($configPath)) {
                    require_once $configPath;
                    
                    if (defined('DB_HOST') && defined('DB_NAME') && defined('DB_USER')) {
                        echo "<div class='text-success'>✓ Database constants defined</div>";
                        echo "<div>DB_HOST: " . DB_HOST . "</div>";
                        echo "<div>DB_NAME: " . DB_NAME . "</div>";
                        echo "<div>DB_USER: " . DB_USER . "</div>";
                    } else {
                        echo "<div class='text-danger'>✗ Database constants not defined</div>";
                    }
                }
                ?>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">2. Testing Database Connection</h5>
            </div>
            <div class="card-body">
                <?php
                $dbPath = __DIR__ . '/models/Database.php';
                echo checkFile($dbPath, 'models/Database.php');
                
                if (file_exists($dbPath)) {
                    require_once $dbPath;
                    
                    try {
                        $database = new Database();
                        $conn = $database->getConnection();
                        
                        if ($conn) {
                            echo "<div class='text-success'>✓ Database connection successful!</div>";
                            
                            // Test query
                            $stmt = $conn->query("SHOW TABLES");
                            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                            
                            echo "<div class='text-success'>✓ Tables in database: " . (count($tables) > 0 ? implode(", ", $tables) : "No tables found") . "</div>";
                        } else {
                            echo "<div class='text-danger'>✗ Database connection failed</div>";
                        }
                    } catch (Exception $e) {
                        echo "<div class='text-danger'>✗ Database error: " . $e->getMessage() . "</div>";
                    }
                }
                ?>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class='mb-0'>3. Checking File Structure</h5>
            </div>
            <div class="card-body">
                <?php
                $requiredFiles = [
                    'index.php' => __DIR__ . '/index.php',
                    'controllers/AuthController.php' => __DIR__ . '/controllers/AuthController.php',
                    'models/User.php' => __DIR__ . '/models/User.php',
                    'models/Complaint.php' => __DIR__ . '/models/Complaint.php',
                    'models/Category.php' => __DIR__ . '/models/Category.php',
                    'views/shared/header.php' => __DIR__ . '/views/shared/header.php',
                    'views/shared/navbar.php' => __DIR__ . '/views/shared/navbar.php',
                    'views/shared/footer.php' => __DIR__ . '/views/shared/footer.php',
                    '.htaccess' => __DIR__ . '/.htaccess'
                ];

                foreach ($requiredFiles as $name => $path) {
                    echo checkFile($path, $name);
                }
                ?>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class='mb-0'>4. PHP Information</h5>
            </div>
            <div class="card-body">
                <div>PHP Version: <?php echo PHP_VERSION; ?></div>
                <div>PDO MySQL enabled: <?php echo extension_loaded('pdo_mysql') ? 'Yes' : 'No'; ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class='mb-0'>5. Next Steps</h5>
            </div>
            <div class="card-body">
                <p>Jika semua test pass, coba buka <a href="index.php" class="btn btn-sm btn-success">index.php</a></p>
                <p>Jika ada error, periksa file error.log di root directory</p>
                <p>Pastikan URL yang benar: <code>http://localhost/pengaduan_warga/</code></p>
            </div>
        </div>
    </div>
</body>
</html>