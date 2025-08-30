<?php
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Complaint.php';
require_once __DIR__ . '/../models/Category.php';

class UserController {
    private $db;
    private $complaint;
    private $category;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->complaint = new Complaint($this->db);
        $this->category = new Category($this->db);
    }

    public function getComplaints($user_id = null, $status = null) {
        try {
            $where_clause = "";
            $params = [];
            
            if ($user_id) {
                $where_clause = "WHERE c.user_id = :user_id";
                $params[':user_id'] = $user_id;
            }
            
            if ($status) {
                $where_clause = $where_clause ? $where_clause . " AND c.status = :status" : "WHERE c.status = :status";
                $params[':status'] = $status;
            }
            
            $query = "SELECT c.*, cat.name as category_name, u.name as user_name, r.response
                     FROM complaints c 
                     LEFT JOIN categories cat ON c.category_id = cat.id 
                     LEFT JOIN users u ON c.user_id = u.id
                     LEFT JOIN responses r ON c.id = r.complaint_id
                     {$where_clause} 
                     ORDER BY c.created_at DESC";
            
            $stmt = $this->db->prepare($query);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            if ($stmt->execute()) {
                return $stmt;
            }
            
            error_log("Error getting complaints: " . implode(", ", $stmt->errorInfo()));
            return false;
            
        } catch (Exception $e) {
            error_log("Error in getComplaints: " . $e->getMessage());
            return false;
        }
    }

    public function createComplaint($user_id, $title, $description, $category_id, $address) {
        try {
            $this->complaint->user_id = $user_id;
            $this->complaint->title = $title;
            $this->complaint->description = $description;
            $this->complaint->category_id = $category_id;
            $this->complaint->address = $address;
            
            return $this->complaint->create();
        } catch (Exception $e) {
            error_log("Error creating complaint: " . $e->getMessage());
            return false;
        }
    }

    public function getCategories() {
        try {
            return $this->category->readAll();
        } catch (Exception $e) {
            error_log("Error getting categories: " . $e->getMessage());
            return false;
        }
    }

    public function deleteComplaint($complaintId, $userId) {
        try {
            // Pastikan hanya pemilik yang bisa menghapus
            $query = "DELETE FROM complaints WHERE id = :id AND user_id = :user_id AND status = 'Menunggu'";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $complaintId);
            $stmt->bindParam(':user_id', $userId);
            
            if ($stmt->execute()) {
                return $stmt->rowCount() > 0;
            }
            
            error_log("Error deleting complaint: " . implode(", ", $stmt->errorInfo()));
            return false;
            
        } catch (Exception $e) {
            error_log("Error in deleteComplaint: " . $e->getMessage());
            return false;
        }
    }

    public function getComplaintById($complaintId, $userId) {
        try {
            $query = "SELECT c.*, cat.name as category_name 
                     FROM complaints c 
                     LEFT JOIN categories cat ON c.category_id = cat.id 
                     WHERE c.id = :id AND c.user_id = :user_id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $complaintId);
            $stmt->bindParam(':user_id', $userId);
            
            if ($stmt->execute() && $stmt->rowCount() > 0) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            return false;
            
        } catch (Exception $e) {
            error_log("Error in getComplaintById: " . $e->getMessage());
            return false;
        }
    }

    public function updateComplaint($complaintId, $title, $description, $category_id, $address) {
        try {
            $query = "UPDATE complaints 
                     SET title = :title, description = :description, 
                         category_id = :category_id, address = :address,
                         updated_at = NOW()
                     WHERE id = :id AND status = 'Menunggu'";
            
            $stmt = $this->db->prepare($query);
            
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':id', $complaintId);
            
            if ($stmt->execute()) {
                return $stmt->rowCount() > 0;
            }
            
            error_log("Error updating complaint: " . implode(", ", $stmt->errorInfo()));
            return false;
            
        } catch (Exception $e) {
            error_log("Error in updateComplaint: " . $e->getMessage());
            return false;
        }
    }

    public function getComplaintStats($user_id) {
        try {
            $query = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) as menunggu,
                        SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) as diproses,
                        SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) as selesai
                      FROM complaints 
                      WHERE user_id = :user_id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            
            if ($stmt->execute()) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            error_log("Error getting complaint stats: " . implode(", ", $stmt->errorInfo()));
            return false;
            
        } catch (Exception $e) {
            error_log("Error in getComplaintStats: " . $e->getMessage());
            return false;
        }
    }
}
?>