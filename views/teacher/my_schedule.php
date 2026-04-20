<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'teacher'){
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/Schedule.php';
require_once '../../models/User.php';

$scheduleModel = new Schedule();
$userModel = new User();

$mySchedules = $scheduleModel->getSchedules('teacher', $_SESSION['user']['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Schedule</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<style>
button {
    padding: 8px 12px;
    margin: 10px 5px 10px 0;
    border: none;
    background: #007BFF;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #0056b3;
}
table {
    border-collapse: collapse;
    width: 100%;
    margin-top: 10px;
}
table, th, td {
    border: 1px solid #ccc;
}
th, td {
    padding: 8px;
    text-align: center;
}
th {
    background: #f2f2f2;
}
</style>
<script>
function printSchedule(){
    window.print();
}

function exportJSON(){
    window.location.href = 'export_teacher_schedule.php';
}
</script>
</head>
<body>
<?php include '../templates/header.php'; ?>

<h2>My Schedule</h2>

<button onclick="printSchedule()">Print / Download</button>
<button onclick="exportJSON()">Export JSON</button>

<table>
<tr>
<th>Class</th>
<th>Subject</th>
<th>Students</th>
<th>Start Time</th>
<th>End Time</th>
<th>Day</th>
</tr>

<?php foreach($mySchedules as $s): ?>
<tr>
<td><?= htmlspecialchars($s['class_name']) ?></td>
<td><?= htmlspecialchars($s['subject']) ?></td>
<td>
<?php
$studentNames = [];
if(!empty($s['student_ids'])){
    foreach(explode(',', $s['student_ids']) as $id){
        $student = $userModel->getUserById($id);
        if($student) $studentNames[] = $student['name'];
    }
}
echo htmlspecialchars(implode(', ', $studentNames));
?>
</td>
<td><?= date('H:i', strtotime($s['start_time'])) ?></td>
<td><?= date('H:i', strtotime($s['end_time'])) ?></td>
<td><?= htmlspecialchars($s['day']) ?></td>
</tr>
<?php endforeach; ?>

</table>

<a href="dashboard.php">Back to Dashboard</a>

<?php include '../templates/footer.php'; ?>
</body>
</html>
