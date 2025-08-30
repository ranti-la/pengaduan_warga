<?php
// view_image.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include file konfigurasi database
require_once __DIR__ . '/config/database.php';

// Start session
session_start();

// Periksa apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.0 403 Forbidden');
    exit('Akses ditolak. Silakan login terlebih dahulu.');
}

if (isset($_GET['id'])) {
    $complaint_id = $_GET['id'];
    
    try {
        // Cek apakah user memiliki akses ke file ini
        $user_id = $_SESSION['user_id'];
        $is_admin = isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
        
        $query = "SELECT file_path, file_type, file_name FROM complaints WHERE id = :id";
        if (!$is_admin) {
            $query .= " AND user_id = :user_id";
        }
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $complaint_id);
        if (!$is_admin) {
            $stmt->bindParam(':user_id', $user_id);
        }
        
        $stmt->execute();
        $file = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($file && !empty($file['file_path']) && file_exists($file['file_path'])) {
            // Set header untuk download atau tampilkan
            if (isset($_GET['download'])) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . basename($file['file_name']) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($file['file_path']));
            } else {
                header('Content-Type: ' . $file['file_type']);
                header('Content-Length: ' . filesize($file['file_path']));
            }
            
            readfile($file['file_path']);
            exit;
        }
    } catch (PDOException $e) {
        error_log("Error viewing file: " . $e->getMessage());
    }
}

// Jika file tidak ditemukan, tampilkan placeholder
header('Content-Type: image/png');
// Buat gambar placeholder sederhana
$image = imagecreate(200, 200);
$bgColor = imagecolorallocate($image, 240, 240, 240);
$textColor = imagecolorallocate($image, 150, 150, 150);
imagefill($image, 0, 0, $bgColor);
imagestring($image, 5, 40, 90, 'File Tidak Ditemukan', $textColor);
imagepng($image);
imagedestroy($image);
exit;