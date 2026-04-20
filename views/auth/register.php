<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<script>
function validateRegister(){
    const name = document.forms["regForm"]["name"].value;
    const email = document.forms["regForm"]["email"].value;
    const password = document.forms["regForm"]["password"].value;
    const role = document.forms["regForm"]["role"].value;
    if(name === "" || email === "" || password === "" || role === ""){
        alert("All fields are required!");
        return false;
    }
    return true;
}
</script>
</head>
<body>
<div class="form-container">
<h2>Register</h2>
<?php if(isset($_SESSION['success'])) { echo "<p class='success'>".$_SESSION['success']."</p>"; unset($_SESSION['success']); } ?>
<form name="regForm" method="POST" action="../../controllers/AuthController.php" onsubmit="return validateRegister()">
    <input type="text" name="name" placeholder="Full Name">
    <input type="email" name="email" placeholder="Email">
    <input type="text" name="phone" placeholder="Phone">
    <input type="password" name="password" placeholder="Password">
    <select name="role">
        <option value="">Select Role</option>
        
        <option value="teacher">Teacher</option>
        <option value="student">Student</option>
    </select>
    <button type="submit" name="register">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
