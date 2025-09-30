<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'vendor/autoload.php';

use Predis\Client;

$redis = new Client(['host' => 'redis', 'port' => 6379]);
session_start();
require_once 'csrf.php';
require_once 'models/UserModel.php';
$userModel = new UserModel();

if (!empty($_POST['submit'])) {
    // Verify CSRF token
    $token_ok = csrf_token_verify($_POST['csrf_token'] ?? '');
    if (!$token_ok) {
        error_log('CSRF token invalid on login from IP: ' . $_SERVER['REMOTE_ADDR']);
        http_response_code(403);
        echo "<script>localStorage.setItem('message', 'Request không hợp lệ (CSRF)'); window.location.href='login.php';</script>";
        exit;
    }

    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    if (empty($username) || empty($password)) {
        echo "<script>localStorage.setItem('message', 'Vui lòng nhập tên đăng nhập và mật khẩu'); window.location.href='login.php';</script>";
        exit;
    }

    $user = $userModel->auth($username, $password);

    if ($user && !empty($user[0]['id'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $user[0]['id'];
        $redis->set('user:' . session_id(), json_encode(['id' => $user[0]['id'], 'username' => htmlspecialchars($username, ENT_QUOTES, 'UTF-8')]));
        echo "<script>localStorage.setItem('message', 'Đăng nhập thành công'); window.location.href='list_users.php';</script>";
    } else {
        echo "<script>localStorage.setItem('message', 'Đăng nhập thất bại: Tên đăng nhập hoặc mật khẩu không đúng'); window.location.href='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Form đăng nhập</title>
    <?php include 'views/meta.php' ?>
    <script>
        window.onload = function() {
            let message = localStorage.getItem('message');
            if (message) {
                alert(message);
                localStorage.removeItem('message');
            }
        }
    </script>
</head>

<body>
    <?php include 'views/header.php' ?>
    <div class="container">
        <div id="loginbox" style="margin-top:50px;" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <div class="panel-title">Đăng nhập</div>
                    <div style="float:right; font-size: 80%; position: relative; top:-10px"><a href="#">Quên mật khẩu?</a></div>
                </div>
                <div style="padding-top:30px" class="panel-body">
                    <form method="post" class="form-horizontal" role="form">
                        <?php echo csrf_input(); ?>
                        <div class="margin-bottom-25 input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                            <input id="login-username" type="text" class="form-control" name="username" value="" placeholder="Tên người dùng hoặc email">
                        </div>
                        <div class="margin-bottom-25 input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                            <input id="login-password" type="password" class="form-control" name="password" placeholder="Mật khẩu">
                        </div>
                        <div class="margin-bottom-25">
                            <input type="checkbox" tabindex="3" class="" name="remember" id="remember">
                            <label for="remember"> Ghi nhớ đăng nhập</label>
                        </div>
                        <div class="margin-bottom-25 input-group">
                            <div class="col-sm-12 controls">
                                <button type="submit" name="submit" value="submit" class="btn btn-primary">Đăng nhập</button>
                                <a id="btn-fblogin" href="#" class="btn btn-primary">Đăng nhập bằng Facebook</a>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12 control">
                                Chưa có tài khoản?
                                <a href="register.php">Đăng ký tại đây</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>