<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

// Test 1: Cek file config
echo "<h3>1. Checking Config File</h3>";
$configPath = __DIR__ . '/config/database.php';
if (file_exists($configPath)) {
    echo "✓ config/database.php found<br>";
    require_once $configPath;
    
    // Test constants
    if (defined('DB_HOST') && defined('DB_NAME') && defined('DB_USER')) {
        echo "✓ Database constants defined<br>";
        echo "DB_HOST: " . DB_HOST . "<br>";
        echo "DB_NAME: " . DB_NAME . "<br>";
        echo "DB_USER: " . DB_USER . "<br>";
    } else {
        echo "✗ Database constants not defined<br>";
    }
} else {
    echo "✗ config/database.php not found at: " . $configPath . "<br>";
}

// Test 2: Cek Database Connection
echo "<h3>2. Testing Database Connection</h3>";
$dbPath = __DIR__ . '/models/Database.php';
if (file_exists($dbPath)) {
    echo "✓ models/Database.php found<br>";
    require_once $dbPath;
    
    try {
        $database = new Database();
        $conn = $database->getConnection();
        
        if ($conn) {
            echo "✓ Database connection successful!<br>";
            
            // Test query
            try {
                $stmt = $conn->query("SHOW TABLES");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                echo "✓ Tables in database: " . (count($tables) > 0 ? implode(", ", $tables) : "No tables found") . "<br>";
            } catch (Exception $e) {
                echo "✗ Query failed: " . $e->getMessage() . "<br>";
            }
        } else {
            echo "✗ Database connection failed<br>";
        }
    } catch (Exception $e) {
        echo "✗ Database error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "✗ models/Database.php not found at: " . $dbPath . "<br>";
}

// Test 3: Cek File Structure
echo "<h3>3. Checking File Structure</h3>";
$requiredFiles = [
    'controllers/AuthController.php',
    'models/User.php',
    'models/Complaint.php',
    'models/Category.php'
];

foreach ($requiredFiles as $file) {
    $filePath = __DIR__ . '/' . $file;
    if (file_exists($filePath)) {
        echo "✓ " . $file . " found<br>";
    } else {
        echo "✗ " . $file . " NOT found at: " . $filePath . "<br>";
    }
}

echo "<h3>4. PHP Information</h3>";
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "PDO MySQL enabled: " . (extension_loaded('pdo_mysql') ? 'Yes' : 'No') . "<br>";

echo "<h3>5. Next Steps</h3>";
echo "Jika ada error database, pastikan:<br>";
echo "1. MySQL server sedang berjalan<br>";
echo "2. Database '" . DB_NAME . "' sudah dibuat<br>";
echo "3. User '" . DB_USER . "' memiliki akses ke database<br>";
echo "4. Password database benar<br><br>";

echo "Buka <a href='index.php'>index.php</a> untuk test aplikasi";
?>