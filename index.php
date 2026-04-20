<?php
session_start();
if(isset($_SESSION['user'])){
    switch($_SESSION['user']['role']){
        case 'admin':
            header("Location: views/admin/dashboard.php"); break;
        case 'teacher':
            header("Location: views/teacher/dashboard.php"); break;
        case 'student':
            header("Location: views/student/dashboard.php"); break;
    }
} else {
    header("Location: views/auth/login.php");
}
?>
