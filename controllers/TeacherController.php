<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'teacher'){
    header("Location: ../views/auth/login.php");
    exit;
}

require_once '../models/Schedule.php';
require_once '../models/Announcement.php';

$scheduleModel = new Schedule();
$announcementModel = new Announcement();

$mySchedules = $scheduleModel->getSchedules('teacher', $_SESSION['user']['id']);
$announcements = $announcementModel->getAll('teacher');

// Optional: Handle schedule change requests
if(isset($_POST['request_change'])){
    // Store requests in a separate table or send notification to admin
}
?>
