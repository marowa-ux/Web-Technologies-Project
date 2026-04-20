<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/User.php';
$userModel = new User();

// Add user
if(isset($_POST['add_user'])){
    $userModel->register($_POST['name'],$_POST['email'],$_POST['phone'],$_POST['password'],$_POST['role']);
    header("Location: manage_users.php");
}

// Delete user
if(isset($_GET['delete_id'])){
    $userModel->deleteUser($_GET['delete_id']);
    header("Location: manage_users.php");
}

$users = $userModel->getAllUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<script>
function validateAddUser(){
    const form = document.forms["addUserForm"];
    if(form.name.value=="" || form.email.value=="" || form.password.value=="" || form.role.value==""){
        alert("All fields are required!");
        return false;
    }
    return true;
}
</script>
</head>
<body>
<?php include '../templates/header.php'; ?>

<h2>Manage Users</h2>

<!-- Add User Form -->
<form name="addUserForm" method="POST" onsubmit="return validateAddUser()">
<input type="text" name="name" placeholder="Full Name">
<input type="email" name="email" placeholder="Email">
<input type="text" name="phone" placeholder="Phone">
<input type="password" name="password" placeholder="Password">
<select name="role">
<option value="">Select Role</option>
<option value="admin">Admin</option>
<option value="teacher">Teacher</option>
<option value="student">Student</option>
</select>
<button type="submit" name="add_user">Add User</button>
</form>

<!-- Users Table -->
<table border="1" cellpadding="10">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr>
<?php foreach($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
<td><a href="manage_users.php?delete_id=<?= $u['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a></td>
</tr>
<?php endforeach; ?>
</table>

<?php include '../templates/footer.php'; ?>
</body>
</html>
