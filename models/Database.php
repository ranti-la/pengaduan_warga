<?php
// Cek jika file config sudah di-include
$configPath = __DIR__ . '/../config/database.php';
if (!file_exists($configPath)) {
    die("File config/database.php tidak ditemukan. Pastikan file konfigurasi database ada.");
}

require_once $configPath;

class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", 
                $this->username, 
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
            
            return $this->conn;
            
        } catch(PDOException $exception) {
            $error_message = "Database connection error: " . $exception->getMessage();
            error_log($error_message);
            
            // Tampilkan error yang lebih informatif
            throw new Exception("Tidak dapat terhubung ke database. Periksa:<br>
                1. Apakah MySQL sedang berjalan?<br>
                2. Apakah database '" . DB_NAME . "' sudah dibuat?<br>
                3. Apakah username dan password database benar?");
        }
    }

    // Test connection method
    public function testConnection() {
        try {
            $conn = $this->getConnection();
            if ($conn) {
                // Test simple query
                $stmt = $conn->query("SELECT 1");
                return $stmt->fetch() ? true : false;
            }
            return false;
        } catch (Exception $e) {
            error_log("Test connection failed: " . $e->getMessage());
            return false;
        }
    }
}
?>