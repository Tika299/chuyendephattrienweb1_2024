<?php
require_once 'csrf.php';
require_once 'models/UserModel.php';
$userModel = new UserModel();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "<script>localStorage.setItem('message', 'Method not allowed'); window.location.href='list_users.php';</script>";
    exit;
}

if (!csrf_token_verify($_POST['csrf_token'] ?? '')) {
    error_log('CSRF token invalid on delete_user from IP: ' . $_SERVER['REMOTE_ADDR']);
    http_response_code(403);
    echo "<script>localStorage.setItem('message', 'Yêu cầu không hợp lệ (CSRF)'); window.location.href='list_users.php';</script>";
    exit;
}

$user = NULL; //Add new user
$id = NULL;

if (!empty($_POST['id'])) {
    $id = $_POST['id'];
    $userModel->deleteUserById($id);//Delete existing user
}
header('location: list_users.php');
?>