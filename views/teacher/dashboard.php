<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'teacher'){
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/Schedule.php';
require_once '../../models/Announcement.php';
require_once '../../models/User.php';

$scheduleModel = new Schedule();
$announcementModel = new Announcement();
$userModel = new User();

$mySchedules = $scheduleModel->getSchedules('teacher', $_SESSION['user']['id']);
$announcements = $announcementModel->getAll('teacher');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<?php include '../templates/header.php'; ?>

<h1>Welcome, <?= $_SESSION['user']['name'] ?></h1>

<h2>My Schedule Overview</h2>
<p>Total Classes: <?= count($mySchedules) ?></p>
<a href="my_schedule.php">View Detailed Schedule</a>

<h2>Announcements</h2>
<ul>
<?php foreach($announcements as $a): ?>
<li><strong><?= $a['title'] ?>:</strong> <?= $a['message'] ?></li>
<?php endforeach; ?>
</ul>

<?php include '../templates/footer.php'; ?>
</body>
</html>
