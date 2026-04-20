<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/User.php';
require_once '../../models/Schedule.php';
require_once '../../models/Announcement.php';

$userModel = new User();
$scheduleModel = new Schedule();
$announcementModel = new Announcement();

$totalUsers = count($userModel->getAllUsers());
$totalSchedules = count($scheduleModel->getSchedules('admin', 0));
$totalAnnouncements = count($announcementModel->getAll());
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 0;
}
h1 {
    text-align: center;
    margin-top: 20px;
}
.dashboard-cards {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
    flex-wrap: wrap;
}
.card {
    background: #fff;
    border: 1px solid #ccc;
    padding: 20px;
    width: 250px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.card h3 {
    margin-bottom: 15px;
    color: #333;
}
.card p {
    font-size: 1.2em;
    margin-bottom: 15px;
}
.card a {
    display: inline-block;
    text-decoration: none;
    color: #fff;
    background: #d8e2eeff;
    padding: 8px 15px;
    border-radius: 5px;
    margin-bottom: 5px;
}
.card a:hover {
    background: #dfe5ecff;
}
.card a.export-btn {
    background: #b5d0bbff;
}
.card a.export-btn:hover {
    background: #97e2a8ff;
}
</style>
</head>
<body>

<?php include '../templates/header.php'; ?>

<h1>Admin Dashboard</h1>

<div class="dashboard-cards">
    <div class="card">
        <h3>Users</h3>
        <p>Total: <?= $totalUsers ?></p>
        <a href="manage_users.php">Manage Users</a><br>
        <a href="export_users.php" class="export-btn">Export Users (JSON)</a>
    </div>
    <div class="card">
        <h3>Schedules</h3>
        <p>Total: <?= $totalSchedules ?></p>
        <a href="manage_schedules.php">Manage Schedules</a>
    </div>
    <div class="card">
        <h3>Announcements</h3>
        <p>Total: <?= $totalAnnouncements ?></p>
        <a href="manage_announcements.php">Manage Announcements</a>
    </div>
</div>

<?php include '../templates/footer.php'; ?>

</body>
</html>
