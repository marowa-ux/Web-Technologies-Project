<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<script>
function validateForgot(){
    const email = document.forms["forgotForm"]["email"].value;
    if(email === ""){
        alert("Email is required!");
        return false;
    }
    return true;
}
</script>
</head>
<body>
<div class="form-container">
<h2>Forgot Password</h2>
<?php if(isset($_SESSION['message'])) { echo "<p class='success'>".$_SESSION['message']."</p>"; unset($_SESSION['message']); } ?>
<form name="forgotForm" method="POST" action="../../controllers/ForgotPasswordController.php" onsubmit="return validateForgot()">
    <input type="email" name="email" placeholder="Enter your registered email">
    <button type="submit" name="send_reset">Send Reset Link</button>
</form>
<p><a href="login.php">Back to Login</a></p>
</div>
</body>
</html>
