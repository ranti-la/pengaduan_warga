<?php
class Complaint {
    private $conn;
    private $table_name = "complaints";

    public $id;
    public $user_id;
    public $title;
    public $description;
    public $category_id;
    public $address;
    public $status;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        // Set default status if not provided
        if ($this->status === null) {
            $this->status = 'Menunggu';
        }

        $query = "INSERT INTO " . $this->table_name . " 
                SET title=:title, description=:description, address=:address, 
                    category_id=:category_id, user_id=:user_id, status=:status, 
                    created_at=NOW(), updated_at=NOW()";

        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->address = htmlspecialchars(strip_tags($this->address));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->status = htmlspecialchars(strip_tags($this->status));
        
        // Bind parameters
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":status", $this->status);
        
        if($stmt->execute()) {
            return true;
        }
        
        error_log("Error creating complaint: " . implode(", ", $stmt->errorInfo()));
        return false;
    }

    public function readAll($user_id = null, $status = null) {
        try {
            $where_clause = "";
            $params = [];
            
            if($user_id) {
                $where_clause = "WHERE c.user_id = :user_id";
                $params[':user_id'] = $user_id;
            }
            
            if($status) {
                $where_clause = $where_clause ? $where_clause . " AND c.status = :status" : "WHERE c.status = :status";
                $params[':status'] = $status;
            }
            
            $query = "SELECT c.*, u.name as user_name, cat.name as category_name 
                    FROM " . $this->table_name . " c 
                    LEFT JOIN users u ON c.user_id = u.id 
                    LEFT JOIN categories cat ON c.category_id = cat.id 
                    " . $where_clause . " 
                    ORDER BY c.created_at DESC";
            
            $stmt = $this->conn->prepare($query);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            if ($stmt->execute()) {
                return $stmt;
            }
            
            error_log("Error reading complaints: " . implode(", ", $stmt->errorInfo()));
            return false;
            
        } catch (Exception $e) {
            error_log("Error in readAll: " . $e->getMessage());
            return false;
        }
    }

    public function updateStatus() {
        $query = "UPDATE " . $this->table_name . " 
                SET status=:status, updated_at=NOW() 
                WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        
        error_log("Error updating status: " . implode(", ", $stmt->errorInfo()));
        return false;
    }

    public function getStats() {
        try {
            $query = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) as menunggu,
                        SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) as diproses,
                        SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) as selesai
                    FROM " . $this->table_name;
            
            $stmt = $this->conn->prepare($query);
            
            if ($stmt->execute()) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            error_log("Error getting stats: " . implode(", ", $stmt->errorInfo()));
            return false;
            
        } catch (Exception $e) {
            error_log("Error in getStats: " . $e->getMessage());
            return false;
        }
    }

    public function getStatsByUser($user_id) {
        try {
            $query = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) as menunggu,
                        SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) as diproses,
                        SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) as selesai
                    FROM " . $this->table_name . " 
                    WHERE user_id = :user_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            
            if ($stmt->execute()) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            error_log("Error getting user stats: " . implode(", ", $stmt->errorInfo()));
            return false;
            
        } catch (Exception $e) {
            error_log("Error in getStatsByUser: " . $e->getMessage());
            return false;
        }
    }
}
?>