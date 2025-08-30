<?php
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Complaint.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/User.php';

class AdminController {
    private $db;
    private $complaint;
    private $category;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->complaint = new Complaint($this->db);
        $this->category = new Category($this->db);
        $this->user = new User($this->db);
    }

    public function getComplaints($status = null) {
        return $this->complaint->readAll(null, $status);
    }

    public function updateComplaintStatus($id, $status) {
        $this->complaint->id = $id;
        $this->complaint->status = $status;
        
        return $this->complaint->updateStatus();
    }

    public function getComplaintStats() {
        return $this->complaint->getStats();
    }

    public function getCategories() {
        return $this->category->readAll();
    }

    public function createCategory($name, $description) {
        $this->category->name = $name;
        $this->category->description = $description;
        
        return $this->category->create();
    }

    public function updateCategory($id, $name, $description) {
        $this->category->id = $id;
        $this->category->name = $name;
        $this->category->description = $description;
        
        return $this->category->update();
    }

    public function deleteCategory($id) {
        $this->category->id = $id;
        return $this->category->delete();
    }

    public function getUsers() {
        return $this->user->getAllUsers();
    }

    // Method untuk menghapus pengguna
    public function deleteUser($id) {
        try {
            // Pastikan user yang sedang login tidak menghapus dirinya sendiri
            if ($_SESSION['user_id'] == $id) {
                return false;
            }
            
            // Hindari menghapus akun admin
            $sql = "SELECT role FROM users WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && $user['role'] == 'admin') {
                return false;
            }
            
            // Hapus user dari database
            $sql = "DELETE FROM users WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error deleting user: " . $e->getMessage());
            return false;
        }
    }

    // Method tambahan untuk mendapatkan pengaduan by ID
    public function getComplaintById($id) {
        try {
            $query = "SELECT c.*, u.name as user_name, cat.name as category_name 
                      FROM complaints c 
                      JOIN users u ON c.user_id = u.id 
                      JOIN categories cat ON c.category_id = cat.id 
                      WHERE c.id = :id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting complaint by ID: " . $e->getMessage());
            return false;
        }
    }

    // Method tambahan untuk update pengaduan
    public function updateComplaint($complaint_id, $status, $response) {
        try {
            // Mulai transaction
            $this->db->beginTransaction();
            
            // Update status complaint
            $query = "UPDATE complaints SET status = :status, updated_at = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':id', $complaint_id);
            $stmt->execute();
            
            // Simpan atau update response
            if (!empty($response)) {
                // Cek apakah sudah ada response
                $checkResponse = $this->db->prepare("SELECT id FROM responses WHERE complaint_id = :complaint_id");
                $checkResponse->bindParam(':complaint_id', $complaint_id);
                $checkResponse->execute();
                
                if ($checkResponse->rowCount() > 0) {
                    // Update response yang sudah ada
                    $updateResponse = $this->db->prepare("UPDATE responses SET response = :response, admin_id = :admin_id, created_at = NOW() WHERE complaint_id = :complaint_id");
                    $updateResponse->bindParam(':response', $response);
                    $updateResponse->bindParam(':admin_id', $_SESSION['user_id']);
                    $updateResponse->bindParam(':complaint_id', $complaint_id);
                    $updateResponse->execute();
                } else {
                    // Buat response baru
                    $insertResponse = $this->db->prepare("INSERT INTO responses (complaint_id, admin_id, response) VALUES (:complaint_id, :admin_id, :response)");
                    $insertResponse->bindParam(':complaint_id', $complaint_id);
                    $insertResponse->bindParam(':admin_id', $_SESSION['user_id']);
                    $insertResponse->bindParam(':response', $response);
                    $insertResponse->execute();
                }
            }
            
            // Commit transaction
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            // Rollback transaction jika error
            $this->db->rollBack();
            error_log("Error updating complaint: " . $e->getMessage());
            return false;
        }
    }

    // Method untuk membuat pengaduan baru (oleh admin)
    public function createComplaint($title, $description, $address, $category_id, $user_id = null) {
        try {
            // Jika user_id tidak diberikan, gunakan ID admin yang sedang login
            if ($user_id === null) {
                $user_id = $_SESSION['user_id'];
            }
            
            $query = "INSERT INTO complaints (title, description, address, category_id, user_id, status, created_at, updated_at) 
                      VALUES (:title, :description, :address, :category_id, :user_id, 'Menunggu', NOW(), NOW())";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error creating complaint: " . $e->getMessage());
            return false;
        }
    }
}
?>