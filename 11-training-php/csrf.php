<?php
// csrf.php - include ở đầu trang (sau session_start())
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Thiết lập tham số cookie session một lần ở bootstrap của app.
 * Gọi hàm này 1 lần trước session_start() nếu bạn muốn set options, 
 * hoặc dùng như dưới khi session chưa bắt đầu.
 */
function secure_session_settings($secure = false) {
    // PHP 7.3+ hỗ trợ array options
    $params = [
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',        // set nếu cần: 'example.com'
        'secure' => $secure,   // true nếu có HTTPS (production)
        'httponly' => true,
        'samesite' => 'Lax'    // 'Lax' or 'Strict' or 'None' (với Secure)
    ];
    session_set_cookie_params($params);
}

// nếu bạn muốn thiết lập ở đây (chỉ khi session chưa start)
if (session_status() === PHP_SESSION_NONE) {
    // trong dev local, nếu không dùng HTTPS, set $secure=false
    // trong production, set $secure=true
    secure_session_settings(false);
    session_start();
}

// Tạo token nếu chưa có
function csrf_token_generate() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        // optional: set expiry timestamp
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

// Trả về input hidden HTML để chèn vào form
function csrf_input() {
    $token = csrf_token_generate();
    // escape token for safety
    $t = htmlspecialchars($token, ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="csrf_token" value="' . $t . '">';
}

// Verify token - return true/false
function csrf_token_verify($tokenFromRequest) {
    if (empty($tokenFromRequest)) return false;
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    // constant time comparison
    if (!is_string($sessionToken) || !is_string($tokenFromRequest)) return false;
    if (hash_equals($sessionToken, $tokenFromRequest)) {
        // Optional: rotate token after successful verify to reduce reuse
        // unset($_SESSION['csrf_token']);
        return true;
    }
    return false;
}

// Optional helper: check Origin/Referer for POST
function origin_check_allowed($allowed_hosts = ['localhost', '127.0.0.1', 'yourdomain.com']) {
    // Only applicable for HTTPS requests normally; referer may be empty
    $origin = $_SERVER['HTTP_ORIGIN'] ?? null;
    $referer = $_SERVER['HTTP_REFERER'] ?? null;

    if ($origin) {
        foreach ($allowed_hosts as $h) {
            if (stripos($origin, $h) !== false) return true;
        }
        return false;
    } elseif ($referer) {
        foreach ($allowed_hosts as $h) {
            if (stripos($referer, $h) !== false) return true;
        }
        return false;
    }
    // If neither present, you can choose deny (safer) or allow (compat). I suggest deny for production.
    return false;
}
