<?php
// Mulai session jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek jika file sudah di-include untuk menghindari deklarasi kelas ganda
if (!class_exists('AuthController')) {

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        try {
            // Include file yang diperlukan dengan path absolut
            $databasePath = __DIR__ . '/../models/Database.php';
            $userPath = __DIR__ . '/../models/User.php';
            
            if (!file_exists($databasePath)) {
                throw new Exception("File Database.php tidak ditemukan di: " . $databasePath);
            }
            
            if (!file_exists($userPath)) {
                throw new Exception("File User.php tidak ditemukan di: " . $userPath);
            }
            
            require_once $databasePath;
            require_once $userPath;
            
            $database = new Database();
            $this->db = $database->getConnection();
            
            if (!$this->db) {
                throw new Exception("Koneksi database gagal. Periksa konfigurasi database.");
            }
            
            $this->user = new User($this->db);
            
        } catch (Exception $e) {
            error_log("AuthController construction error: " . $e->getMessage());
            throw new Exception("System error. Please try again later.");
        }
    }

    public function login($email, $password) {
        try {
            if (empty($email) || empty($password)) {
                return false;
            }
            
            $this->user->email = $email;
            
            if($this->user->emailExists()) {
                if(password_verify($password, $this->user->password)) {
                    $_SESSION['user_id'] = $this->user->id;
                    $_SESSION['user_name'] = $this->user->name;
                    $_SESSION['user_role'] = $this->user->role;
                    $_SESSION['user_address'] = $this->user->address;
                    $_SESSION['user_email'] = $this->user->email;
                    
                    // Update last login
                    $this->updateLastLogin($this->user->id);
                    
                    return true;
                }
            }
            
            return false;
            
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return false;
        }
    }

    private function updateLastLogin($user_id) {
        try {
            $query = "UPDATE users SET updated_at = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $user_id);
            $stmt->execute();
        } catch (Exception $e) {
            error_log("Update last login error: " . $e->getMessage());
        }
    }

    public function register($name, $email, $password, $address) {
        try {
            // Validasi input
            if (empty($name) || empty($email) || empty($password) || empty($address)) {
                return false;
            }
            
            // Cek jika email sudah terdaftar
            $this->user->email = $email;
            if ($this->user->emailExists()) {
                return false;
            }
            
            $this->user->name = $name;
            $this->user->email = $email;
            $this->user->password = $password;
            $this->user->address = $address;
            $this->user->role = 'user';
            
            if($this->user->create()) {
                return true;
            }
            return false;
            
        } catch (Exception $e) {
            error_log("Register error: " . $e->getMessage());
            return false;
        }
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
    }

    public function redirectIfNotLoggedIn($redirect_url = 'login.php') {
        if(!$this->isLoggedIn()) {
            header("Location: " . $redirect_url);
            exit;
        }
    }

    public function redirectIfNotAdmin($redirect_url = '../index.php') {
        $this->redirectIfNotLoggedIn();
        if(!$this->isAdmin()) {
            header("Location: " . $redirect_url);
            exit;
        }
    }

    public function logout() {
        try {
            // Hapus semua data session
            $_SESSION = array();
            
            // Hapus session cookie
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(), 
                    '', 
                    time() - 42000,
                    $params["path"], 
                    $params["domain"],
                    $params["secure"], 
                    $params["httponly"]
                );
            }
            
            // Hancurkan session
            session_destroy();
            
            return true;
            
        } catch (Exception $e) {
            error_log("Logout error: " . $e->getMessage());
            return false;
        }
    }

    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'email' => $_SESSION['user_email'] ?? '',
                'role' => $_SESSION['user_role'],
                'address' => $_SESSION['user_address']
            ];
        }
        return null;
    }

    public function getUserInfo() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'email' => $_SESSION['user_email'] ?? '',
                'role' => $_SESSION['user_role'],
                'address' => $_SESSION['user_address'],
                'is_admin' => $this->isAdmin()
            ];
        }
        return null;
    }
}

} // End of class_exists check
?>