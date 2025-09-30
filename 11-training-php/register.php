<?php
require_once 'csrf.php';
require_once 'models/UserModel.php';
$userModel = new UserModel();

if (!empty($_POST['submit'])) {
    // Verify CSRF token
    if (!csrf_token_verify($_POST['csrf_token'] ?? '')) {
        error_log('CSRF token invalid on register from IP: ' . $_SERVER['REMOTE_ADDR']);
        http_response_code(403);
        echo "<script>localStorage.setItem('message', 'Yêu cầu không hợp lệ (CSRF)'); window.location.href='register.php';</script>";
        exit;
    }

    // Validate input
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if (empty($username) || empty($password) || empty($confirm_password)) {
        echo "<script>localStorage.setItem('message', 'Vui lòng điền đầy đủ thông tin'); window.location.href='register.php';</script>";
        exit;
    }

    if ($password !== $confirm_password) {
        echo "<script>localStorage.setItem('message', 'Mật khẩu xác nhận không khớp'); window.location.href='register.php';</script>";
        exit;
    }

    // Insert new user
    $result = $userModel->insertUser([
        'name' => $username,
        'password' => $password
    ]);

    if ($result) {
        echo "<script>localStorage.setItem('message', 'Đăng ký thành công! Vui lòng đăng nhập'); window.location.href='login.php';</script>";
    } else {
        echo "<script>localStorage.setItem('message', 'Đăng ký thất bại. Tên người dùng có thể đã tồn tại'); window.location.href='register.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Đăng ký</title>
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
        <div id="registerbox" style="margin-top:50px;" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <div class="panel-title">Đăng ký tài khoản</div>
                </div>

                <div style="padding-top:30px" class="panel-body">
                    <form method="post" class="form-horizontal" role="form">
                        <?php echo csrf_input(); ?>
                        <div class="margin-bottom-25 input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                            <input id="register-username" type="text" class="form-control" name="username" value="" placeholder="Tên người dùng">
                        </div>

                        <div class="margin-bottom-25 input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                            <input id="register-password" type="password" class="form-control" name="password" placeholder="Mật khẩu">
                        </div>

                        <div class="margin-bottom-25 input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                            <input id="register-confirm-password" type="password" class="form-control" name="confirm_password" placeholder="Xác nhận mật khẩu">
                        </div>

                        <div class="margin-bottom-25 input-group">
                            <div class="col-sm-12 controls">
                                <button type="submit" name="submit" value="submit" class="btn btn-primary">Đăng ký</button>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-12 control">
                                Đã có tài khoản?
                                <a href="login.php">Đăng nhập tại đây</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>