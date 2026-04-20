<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'student'){
    header("Location: ../views/auth/login.php");
    exit;
}

require_once '../models/Schedule.php';
require_once '../models/Announcement.php';
require_once '../models/User.php';

$scheduleModel = new Schedule();
$announcementModel = new Announcement();
$userModel = new User();

$mySchedules = $scheduleModel->getSchedules('student', $_SESSION['user']['id']);
$announcements = $announcementModel->getAll('student');

// Example: Display teacher names for student schedules
foreach($mySchedules as &$sched){
    $teacher = $userModel->getUserById($sched['teacher_id']);
    $sched['teacher_name'] = $teacher['name'];
}
?>
