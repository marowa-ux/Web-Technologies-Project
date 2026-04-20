<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../views/auth/login.php");
    exit;
}

require_once '../models/User.php';
require_once '../models/Schedule.php';
require_once '../models/Announcement.php';

$userModel = new User();
$scheduleModel = new Schedule();
$announcementModel = new Announcement();

// Example: Add user
if(isset($_POST['add_user'])){
    $userModel->register($_POST['name'],$_POST['email'],$_POST['phone'],$_POST['password'],$_POST['role']);
    header("Location: ../views/admin/manage_users.php");
}

// Example: Add schedule
if(isset($_POST['add_schedule'])){
    $student_ids = implode(',', $_POST['student_ids'] ?? []);
    $scheduleModel->create(
        $_POST['class_name'],
        $_POST['subject'],
        $_POST['teacher_id'],
        $student_ids,
        $_POST['start_time'],
        $_POST['end_time'],
        $_POST['day']
    );
    header("Location: ../views/admin/manage_schedules.php");
}

// Example: Add announcement
if(isset($_POST['add_announcement'])){
    $announcementModel->create($_POST['title'],$_POST['message'],$_SESSION['user']['id'],$_POST['target_role']);
    header("Location: ../views/admin/manage_announcements.php");
}
?>
