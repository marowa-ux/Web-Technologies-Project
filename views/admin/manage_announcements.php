<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/Announcement.php';

$announcementModel = new Announcement();

// Add or update announcement
if(isset($_POST['save_announcement'])){
    $id = $_POST['id'] ?? null;

    if($id){
        $announcementModel->update($id, $_POST['title'], $_POST['message']);
    } else {
        $announcementModel->create($_POST['title'], $_POST['message'], $_SESSION['user']['id']);
    }

    header("Location: manage_announcements.php");
    exit;
}

// Delete announcement
if(isset($_GET['delete_id'])){
    $announcementModel->delete($_GET['delete_id']);
    header("Location: manage_announcements.php");
    exit;
}

// Edit announcement
$edit_announcement = null;
if(isset($_GET['edit_id'])){
    $edit_announcement = $announcementModel->getById($_GET['edit_id']);
}

// Fetch all announcements
$announcements = $announcementModel->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Announcements</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<?php include '../templates/header.php'; ?>

<h2>Manage Announcements</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $edit_announcement['id'] ?? '' ?>">
    <input type="text" name="title" placeholder="Title" value="<?= $edit_announcement['title'] ?? '' ?>" required>
    <textarea name="message" placeholder="Message" required><?= $edit_announcement['message'] ?? '' ?></textarea>
    <button type="submit" name="save_announcement"><?= isset($edit_announcement) ? 'Update' : 'Add' ?> Announcement</button>
    <?php if(isset($edit_announcement)): ?>
        <a href="manage_announcements.php">Cancel</a>
    <?php endif; ?>
</form>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Message</th>
    <th>Created By</th>
    <th>Created At</th>
    <th>Action</th>
</tr>
<?php foreach($announcements as $a): ?>
<tr>
    <td><?= $a['id'] ?></td>
    <td><?= htmlspecialchars($a['title']) ?></td>
    <td><?= htmlspecialchars($a['message']) ?></td>
    <td><?= htmlspecialchars($a['creator_name']) ?></td>
    <td><?= $a['created_at'] ?></td>
    <td>
        <a href="manage_announcements.php?edit_id=<?= $a['id'] ?>">Edit</a> | 
        <a href="manage_announcements.php?delete_id=<?= $a['id'] ?>" onclick="return confirm('Delete this announcement?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php include '../templates/footer.php'; ?>
</body>
</html>
