<?php
// Start the session
session_start();

// Hủy session trong Redis
session_destroy();

// Xóa thông báo trong LocalStorage
echo "<script>localStorage.removeItem('message'); window.location.href='login.php';</script>";
?>