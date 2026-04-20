<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/User.php';
require_once '../../models/Schedule.php';

$userModel = new User();
$scheduleModel = new Schedule();

$totalUsers = count($userModel->getAllUsers());
$totalSchedules = count($scheduleModel->getSchedules('admin',0));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reports</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h2 { color: #333; }
button { padding: 8px 15px; margin: 10px 5px; cursor: pointer; border: none; background: #007BFF; color: white; border-radius: 5px; }
button:hover { background: #0056b3; }

table { border-collapse: collapse; width: 100%; margin-top: 20px; }
table, th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
th { background-color: #f2f2f2; }

@media print {
    button { display: none; }
    a { display: none; }
}
</style>
<script>
function printReport(){
    window.print();
}
</script>
</head>
<body>
<?php include '../templates/header.php'; ?>

<h2>Admin Reports</h2>

<p>Total Users: <strong><?= $totalUsers ?></strong></p>
<p>Total Schedules: <strong><?= $totalSchedules ?></strong></p>

<button onclick="printReport()">Print PDF</button>

<table>
<tr>
    <th>#</th>
    <th>Category</th>
    <th>Count</th>
</tr>
<tr>
    <td>1</td>
    <td>Users</td>
    <td><?= $totalUsers ?></td>
</tr>
<tr>
    <td>2</td>
    <td>Schedules</td>
    <td><?= $totalSchedules ?></td>
</tr>
</table>

<?php include '../templates/footer.php'; ?>
</body>
</html>
