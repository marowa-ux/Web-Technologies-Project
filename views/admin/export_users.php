<?php
session_start();

// Only admin can export
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

require_once '../../models/User.php';

header('Content-Type: application/json');
header('Content-Disposition: attachment; filename="users.json"');

$userModel = new User();
$users = $userModel->getAllUsers();

// Output JSON
echo json_encode($users, JSON_PRETTY_PRINT);
