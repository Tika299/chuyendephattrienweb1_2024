<?php
require_once 'csrf.php';
require_once 'vendor/autoload.php';
use Predis\Client;

$redis = new Client(['host' => 'redis', 'port' => 6379]);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// verify csrf token
if (!csrf_token_verify($_POST['csrf_token'] ?? '')) {
    error_log('CSRF token invalid on logout from IP: ' . $_SERVER['REMOTE_ADDR']);
    http_response_code(403);
    echo "<script>localStorage.setItem('message', 'Yêu cầu không hợp lệ'); window.location.href='login.php';</script>";
    exit;
}

// Xóa redis -> regen session -> destroy
$redis->del('user:' . session_id());
session_regenerate_id(true);
session_destroy();
echo "<script>localStorage.removeItem('message'); window.location.href='login.php';</script>";
