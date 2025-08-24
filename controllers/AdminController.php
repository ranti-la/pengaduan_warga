<?php
// Gunakan __DIR__ untuk mendapatkan path absolut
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
}
?>