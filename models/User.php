<?php
// Use correct relative path to database.php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;

    public function __construct() {
        // Get PDO connection
        $this->conn = (new Database())->getConnection();
    }

    /**
     * Register a new user
     * Returns true on success, false if email exists
     */
    public function register($name, $email, $phone, $password, $role){
        // 1. Check if email already exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if($stmt->fetch()){
            // Email exists
            return false;
        }

        // 2. Insert new user
        $stmt = $this->conn->prepare("
            INSERT INTO users (name, email, phone, password, role) 
            VALUES (:name, :email, :phone, :password, :role)
        ");
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':role' => $role
        ]);
    }

    /**
     * Login user
     * Returns user array on success, false on failure
     */
    public function login($email, $password){
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){
            return $user;
        }

        return false; // Invalid credentials
    }

    /**
     * Get user by ID
     */
    public function getUserById($id){
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get all users
     */
    public function getAllUsers(){
        $stmt = $this->conn->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update user profile
     */
    public function updateProfile($id, $name, $email, $phone){
        // Optional: check if new email is already used by another user
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email=:email AND id!=:id");
        $stmt->execute([':email'=>$email, ':id'=>$id]);
        if($stmt->fetch()){
            return false; // Email taken
        }

        $stmt = $this->conn->prepare("
            UPDATE users 
            SET name=:name, email=:email, phone=:phone 
            WHERE id=:id
        ");
        return $stmt->execute([':name'=>$name, ':email'=>$email, ':phone'=>$phone, ':id'=>$id]);
    }

    /**
     * Delete user
     */
    public function deleteUser($id){
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
?>
