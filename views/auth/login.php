<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<script>
function validateLogin(){
    const email = document.forms["loginForm"]["email"].value;
    const password = document.forms["loginForm"]["password"].value;
    if(email === "" || password === ""){
        alert("Email and password are required!");
        return false;
    }
    return true;
}
</script>
</head>
<body>
<div class="form-container">
<h2>Login</h2>
<?php if(isset($_SESSION['error'])) { echo "<p class='error'>".$_SESSION['error']."</p>"; unset($_SESSION['error']); } ?>
<form name="loginForm" method="POST" action="../../controllers/AuthController.php" onsubmit="return validateLogin()">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <button type="submit" name="login">Login</button>
</form>
<p><a href="forgot_password.php">Forgot Password?</a></p>
<p>Don't have an account? <a href="register.php">Register</a></p>
</div>
</body>
</html>
