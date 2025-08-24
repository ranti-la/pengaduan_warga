<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $nik;
    public $name;
    public $email;
    public $password;
    public $phone;
    public $address;
    public $role;
    public $is_active;
    public $profile_picture;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                SET nik=:nik, name=:name, email=:email, password=:password, 
                    phone=:phone, address=:address, role=:role";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $this->nik = htmlspecialchars(strip_tags($this->nik));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->address = htmlspecialchars(strip_tags($this->address));
        $this->role = htmlspecialchars(strip_tags($this->role));
        
        // Bind parameters
        $stmt->bindParam(":nik", $this->nik);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":role", $this->role);
        
        // Hash password
        $password_hash = password_hash($this->password, PASSWORD_BCRYPT);
        $stmt->bindParam(":password", $password_hash);
        
        if($stmt->execute()) {
            return true;
        }
        
        error_log("Error creating user: " . implode(", ", $stmt->errorInfo()));
        return false;
    }

    public function emailExists() {
        $query = "SELECT id, nik, name, password, role, address, phone, profile_picture
                FROM " . $this->table_name . " 
                WHERE email = ? AND is_active = 1
                LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $this->email = htmlspecialchars(strip_tags($this->email));
        $stmt->bindParam(1, $this->email);
        
        if (!$stmt->execute()) {
            error_log("Error checking email exists: " . implode(", ", $stmt->errorInfo()));
            return false;
        }
        
        $num = $stmt->rowCount();
        
        if($num > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->nik = $row['nik'];
            $this->name = $row['name'];
            $this->password = $row['password'];
            $this->role = $row['role'];
            $this->address = $row['address'];
            $this->phone = $row['phone'];
            $this->profile_picture = $row['profile_picture'];
            return true;
        }
        return false;
    }

    public function getAllUsers() {
        $query = "SELECT id, nik, name, email, phone, address, role, is_active, created_at 
                FROM " . $this->table_name . " 
                ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt->execute()) {
            error_log("Error getting all users: " . implode(", ", $stmt->errorInfo()));
            return false;
        }
        
        return $stmt;
    }

    public function update() {
        $password_set = !empty($this->password) ? ", password = :password" : "";
        
        $query = "UPDATE " . $this->table_name . " 
                SET name = :name, email = :email, phone = :phone, 
                    address = :address {$password_set} 
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->address = htmlspecialchars(strip_tags($this->address));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':id', $this->id);
        
        if(!empty($this->password)){
            $this->password = htmlspecialchars(strip_tags($this->password));
            $password_hash = password_hash($this->password, PASSWORD_BCRYPT);
            $stmt->bindParam(':password', $password_hash);
        }
        
        if($stmt->execute()) {
            return true;
        }
        
        error_log("Error updating user: " . implode(", ", $stmt->errorInfo()));
        return false;
    }

    public function getUserById($id) {
        $query = "SELECT id, nik, name, email, phone, address, role, profile_picture 
                FROM " . $this->table_name . " 
                WHERE id = ? AND is_active = 1
                LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $id = htmlspecialchars(strip_tags($id));
        $stmt->bindParam(1, $id);
        
        if (!$stmt->execute()) {
            error_log("Error getting user by ID: " . implode(", ", $stmt->errorInfo()));
            return false;
        }
        
        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function getTotalUsers() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt->execute()) {
            error_log("Error getting total users: " . implode(", ", $stmt->errorInfo()));
            return 0;
        }
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
?>