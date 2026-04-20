<?php
session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Class Schedule Viewer</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<script src="../../assets/js/main.js"></script>
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1>Class Schedule Viewer</h1>
        <?php if($user): ?>
        <nav>
            <ul>
                <?php if($user['role']=='admin'): ?>
                    <li><a href="../admin/dashboard.php">Dashboard</a></li>
                    <li><a href="../admin/manage_users.php">Users</a></li>
                    <li><a href="../admin/manage_schedules.php">Schedules</a></li>
                    <li><a href="../admin/reports.php">Reports</a></li>
                <?php elseif($user['role']=='teacher'): ?>
                    <li><a href="../teacher/dashboard.php">Dashboard</a></li>
                    <li><a href="../teacher/my_schedule.php">My Schedule</a></li>
                <?php elseif($user['role']=='student'): ?>
                    <li><a href="../student/dashboard.php">Dashboard</a></li>
                    <li><a href="../student/my_schedule.php">My Schedule</a></li>
                <?php endif; ?>
                <li><a href="../../controllers/AuthController.php?logout=1">Logout</a></li>
            </ul>
        </nav>
        <p class="welcome-msg">Hello, <?= htmlspecialchars($user['name']) ?> (<?= $user['role'] ?>)</p>
        <?php endif; ?>
    </div>
</header>
<main class="site-main">
