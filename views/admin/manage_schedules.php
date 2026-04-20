<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/Schedule.php';
require_once '../../models/User.php';

$scheduleModel = new Schedule();
$userModel = new User();

// Get teachers and students
$teachers = array_filter($userModel->getAllUsers(), fn($u) => $u['role']=='teacher');
$students = array_filter($userModel->getAllUsers(), fn($u) => $u['role']=='student');

// Handle add/update schedule
if(isset($_POST['save_schedule'])){
    $id = $_POST['id'] ?? null;
    $student_ids = implode(',', $_POST['student_ids'] ?? []);

    // Store times as HH:MM:SS
    $start_time = $_POST['start_time'] ? $_POST['start_time'].":00" : null;
    $end_time   = $_POST['end_time'] ? $_POST['end_time'].":00" : null;

    if($id){ // update
        $scheduleModel->update(
            $id,
            $_POST['class_name'],
            $_POST['section'],
            $_POST['subject'],
            $_POST['teacher_id'],
            $student_ids,
            $start_time,
            $end_time,
            $_POST['day']
        );
    } else { // create
        $scheduleModel->create(
            $_POST['class_name'],
            $_POST['section'],
            $_POST['subject'],
            $_POST['teacher_id'],
            $student_ids,
            $start_time,
            $end_time,
            $_POST['day']
        );
    }
    header("Location: manage_schedules.php");
    exit;
}

// Delete schedule
if(isset($_GET['delete_id'])){
    $scheduleModel->delete($_GET['delete_id']);
    header("Location: manage_schedules.php");
    exit;
}

// Edit schedule
$edit_schedule = null;
if(isset($_GET['edit_id'])){
    $edit_schedule = $scheduleModel->getById($_GET['edit_id']);
}

// Fetch all schedules
$schedules = $scheduleModel->getSchedules('admin', 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Schedules</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<style>
form input, form select { margin:5px; padding:5px; }
button { padding:5px 10px; margin-top:10px; }
table { border-collapse: collapse; width: 100%; margin-top: 20px; }
table, th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
th { background-color: #f2f2f2; }
</style>
<script>
function validateSchedule(){
    const f=document.forms["scheduleForm"];
    if(f.class_name.value=="" || f.subject.value=="" || f.teacher_id.value=="" || f.day.value==""){
        alert("Please fill all required fields!");
        return false;
    }
    return true;
}
</script>
</head>
<body>
<?php include '../templates/header.php'; ?>

<h2>Manage Schedules</h2>

<form name="scheduleForm" method="POST" onsubmit="return validateSchedule()">
    <input type="hidden" name="id" value="<?= $edit_schedule['id'] ?? '' ?>">

    <input type="text" name="class_name" placeholder="Room Number" value="<?= $edit_schedule['class_name'] ?? '' ?>" required>
    <input type="text" name="section" placeholder="Section" value="<?= $edit_schedule['section'] ?? '' ?>" required>
    <input type="text" name="subject" placeholder="Course Name" value="<?= $edit_schedule['subject'] ?? '' ?>" required>

    <select name="teacher_id" required>
        <option value="">Select Teacher</option>
        <?php foreach($teachers as $t): ?>
        <option value="<?= $t['id'] ?>" <?= (isset($edit_schedule) && $edit_schedule['teacher_id']==$t['id'])?'selected':'' ?>><?= $t['name'] ?></option>
        <?php endforeach; ?>
    </select>

    <select name="student_ids[]" multiple>
        <?php foreach($students as $s): ?>
        <option value="<?= $s['id'] ?>" <?= (isset($edit_schedule) && in_array($s['id'], explode(',', $edit_schedule['student_ids'] ?? '')))?'selected':'' ?>><?= $s['name'] ?></option>
        <?php endforeach; ?>
    </select>

    <!-- Fix: show proper HH:MM when editing -->
    <input type="time" name="start_time" value="<?= isset($edit_schedule['start_time']) ? date('H:i', strtotime($edit_schedule['start_time'])) : '' ?>" required>
    <input type="time" name="end_time" value="<?= isset($edit_schedule['end_time']) ? date('H:i', strtotime($edit_schedule['end_time'])) : '' ?>" required>

    <select name="day" required>
        <option value="">Select Day</option>
        <?php foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
        <option value="<?= $d ?>" <?= (isset($edit_schedule) && $edit_schedule['day']==$d)?'selected':'' ?>><?= $d ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit" name="save_schedule"><?= isset($edit_schedule)?'Update':'Add' ?> Schedule</button>
    <?php if(isset($edit_schedule)): ?>
        <a href="manage_schedules.php">Cancel</a>
    <?php endif; ?>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Room Number</th>
    <th>Section</th>
    <th>Course Name</th>
    <th>Teacher</th>
    <th>Students</th>
    <th>Start</th>
    <th>End</th>
    <th>Day</th>
    <th>Action</th>
</tr>

<?php foreach($schedules as $s): ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= $s['class_name'] ?></td>
    <td><?= $s['section'] ?></td>
    <td><?= $s['subject'] ?></td>
    <td><?= $userModel->getUserById($s['teacher_id'])['name'] ?? 'N/A' ?></td>
    <td>
        <?php 
        $student_ids = explode(',', $s['student_ids']);
        $names = array_map(fn($id)=>$userModel->getUserById($id)['name'] ?? 'N/A', $student_ids);
        echo implode(', ', $names);
        ?>
    </td>
    <!-- Fix: display HH:MM format -->
    <td><?= $s['start_time'] ? date("H:i", strtotime($s['start_time'])) : '' ?></td>
    <td><?= $s['end_time'] ? date("H:i", strtotime($s['end_time'])) : '' ?></td>
    <td><?= $s['day'] ?></td>
    <td>
        <a href="manage_schedules.php?edit_id=<?= $s['id'] ?>">Edit</a> | 
        <a href="manage_schedules.php?delete_id=<?= $s['id'] ?>" onclick="return confirm('Delete this schedule?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php include '../templates/footer.php'; ?>
</body>
</html>
