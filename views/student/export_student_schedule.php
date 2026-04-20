<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'student'){
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/Schedule.php';
require_once '../../models/User.php';

$scheduleModel = new Schedule();
$userModel = new User();

$mySchedules = $scheduleModel->getSchedules('student', $_SESSION['user']['id']);

// Include teacher names
foreach($mySchedules as &$s){
    $teacher = $userModel->getUserById($s['teacher_id']);
    $s['teacher_name'] = $teacher ? $teacher['name'] : 'N/A';
}

// JSON output
header('Content-Type: application/json');
header('Content-Disposition: attachment; filename="my_schedule.json"');
echo json_encode($mySchedules, JSON_PRETTY_PRINT);
exit;
?>
