<?php
// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_NAME', 'pengaduan_warga');
define('DB_USER', 'root');
define('DB_PASS', '');

// Enable error reporting untuk development
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__DIR__) . '/error.log');

// Check jika database constants sudah terdefinisi
if (!defined('DB_HOST') || !defined('DB_NAME') || !defined('DB_USER')) {
    die("Database configuration incomplete. Please check config/database.php");
}

// Test koneksi database
function testDatabaseConnection() {
    try {
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, 
            DB_USER, 
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return true;
    } catch (PDOException $e) {
        error_log("Database connection test failed: " . $e->getMessage());
        return false;
    }
}
?>