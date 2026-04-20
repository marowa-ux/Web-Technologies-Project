<?php
require_once __DIR__ . '/../config/database.php';

class Announcement {
    private $conn;

    public function __construct(){
        $this->conn = (new Database())->getConnection();
    }

    // Create announcement
    public function create($title, $message, $created_by){
        $stmt = $this->conn->prepare(
            "INSERT INTO announcements (title, message, created_by) VALUES (:title, :message, :created_by)"
        );
        return $stmt->execute([
            ':title' => $title,
            ':message' => $message,
            ':created_by' => $created_by
        ]);
    }

    // Get all announcements
    public function getAll(){
        $stmt = $this->conn->query("SELECT a.*, u.name as creator_name FROM announcements a LEFT JOIN users u ON a.created_by=u.id ORDER BY a.created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get announcement by ID
    public function getById($id){
        $stmt = $this->conn->prepare("SELECT * FROM announcements WHERE id=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update announcement
    public function update($id, $title, $message){
        $stmt = $this->conn->prepare("UPDATE announcements SET title=:title, message=:message WHERE id=:id");
        return $stmt->execute([
            ':title' => $title,
            ':message' => $message,
            ':id' => $id
        ]);
    }

    // Delete announcement
    public function delete($id){
        $stmt = $this->conn->prepare("DELETE FROM announcements WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
?>
