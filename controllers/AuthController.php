<?php
session_start();
require_once '../models/User.php';

$userModel = new User();

// LOGIN
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $user = $userModel->login($email, $password);
    if($user){
        $_SESSION['user'] = $user;
        switch($user['role']){
            case 'admin': header("Location: ../views/admin/dashboard.php"); break;
            case 'teacher': header("Location: ../views/teacher/dashboard.php"); break;
            case 'student': header("Location: ../views/student/dashboard.php"); break;
        }
    } else {
        $_SESSION['error'] = "Invalid credentials";
        header("Location: ../views/auth/login.php");
    }
}

// LOGOUT
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: ../views/auth/login.php");
}

// REGISTRATION
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $userModel->register($name,$email,$phone,$password,$role);
    $_SESSION['success'] = "Registration successful!";
    header("Location: ../views/auth/login.php");
}
?>
