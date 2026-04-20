<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/Announcement.php';

$announcementModel = new Announcement();
$announcements = $announcementModel->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Announcements</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<?php include '../templates/header.php'; ?>

<h2>Announcements</h2>

<?php if(empty($announcements)): ?>
    <p>No announcements yet.</p>
<?php else: ?>
    <ul>
        <?php foreach($announcements as $a): ?>
            <li>
                <strong><?= htmlspecialchars($a['title']) ?></strong> 
                (by <?= htmlspecialchars($a['creator_name']) ?> at <?= $a['created_at'] ?>)
                <p><?= htmlspecialchars($a['message']) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php include '../templates/footer.php'; ?>
</body>
</html>
