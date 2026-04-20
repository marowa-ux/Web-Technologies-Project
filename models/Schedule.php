<?php
require_once __DIR__ . '/../config/database.php';

class Schedule {
    private $conn;

    public function __construct(){
        $this->conn = (new Database())->getConnection();
    }

    // Create schedule
    public function create($class_name, $section, $subject, $teacher_id, $student_ids, $start_time, $end_time, $day){
        $stmt = $this->conn->prepare(
            "INSERT INTO schedules (class_name, section, subject, teacher_id, student_ids, start_time, end_time, day)
             VALUES (:class_name, :section, :subject, :teacher_id, :student_ids, :start_time, :end_time, :day)"
        );
        return $stmt->execute([
            ':class_name' => $class_name,
            ':section' => $section,
            ':subject' => $subject,
            ':teacher_id' => $teacher_id,
            ':student_ids' => $student_ids,
            ':start_time' => $start_time,
            ':end_time' => $end_time,
            ':day' => $day
        ]);
    }

    // Update schedule
    public function update($id, $class_name, $section, $subject, $teacher_id, $student_ids, $start_time, $end_time, $day){
        $stmt = $this->conn->prepare(
            "UPDATE schedules SET class_name=:class_name, section=:section, subject=:subject, teacher_id=:teacher_id, student_ids=:student_ids, start_time=:start_time, end_time=:end_time, day=:day WHERE id=:id"
        );
        return $stmt->execute([
            ':class_name' => $class_name,
            ':section' => $section,
            ':subject' => $subject,
            ':teacher_id' => $teacher_id,
            ':student_ids' => $student_ids,
            ':start_time' => $start_time,
            ':end_time' => $end_time,
            ':day' => $day,
            ':id' => $id
        ]);
    }

    // Other methods (delete, getSchedules, getById) remain unchanged
    public function delete($id){
        $stmt = $this->conn->prepare("DELETE FROM schedules WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }

    public function getSchedules($role, $user_id){
        if($role=='teacher'){
            $stmt = $this->conn->prepare("SELECT * FROM schedules WHERE teacher_id=:id");
            $stmt->execute([':id'=>$user_id]);
        } elseif($role=='student'){
            $stmt = $this->conn->prepare("SELECT * FROM schedules WHERE FIND_IN_SET(:id, student_ids)");
            $stmt->execute([':id'=>$user_id]);
        } else {
            $stmt = $this->conn->query("SELECT * FROM schedules");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){
        $stmt = $this->conn->prepare("SELECT * FROM schedules WHERE id=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
