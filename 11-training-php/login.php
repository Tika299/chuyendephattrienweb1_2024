<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'vendor/autoload.php';
use Predis\Client;

// if (!extension_loaded('mysqli')) {
//     die("Extension mysqli chưa được cài đặt");
// }

$redis = new Client(['host' => 'redis', 'port' => 6379]);
session_start();

require_once 'models/UserModel.php';
$userModel = new UserModel();

if (!empty($_POST['submit'])) {
    $users = [
        'username' => $_POST['username'],
        'password' => $_POST['password']
    ];
    $user = NULL;
    if ($user = $userModel->auth($users['username'], $users['password'])) {
        $_SESSION['id'] = $user[0]['id'];
        // Lưu thêm thông tin vào Redis qua Predis
        $redis->set('user:' . session_id(), json_encode(['id' => $user[0]['id'], 'username' => $users['username']]));
        echo "<script>localStorage.setItem('message', 'Đăng nhập thành công'); window.location.href='list_users.php';</script>";
    } else {
        echo "<script>localStorage.setItem('message', 'Đăng nhập thất bại'); window.location.href='login.php';</script>";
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
<?php include 'views/header.php'?>

    <div class="container">
        <div id="loginbox" style="margin-top:50px;" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">
            <div class="panel panel-info" >
                <div class="panel-heading">
                    <div class="panel-title">Đăng nhập</div>
                    <div style="float:right; font-size: 80%; position: relative; top:-10px"><a href="#">Quên mật khẩu?</a></div>
                </div>

                <div style="padding-top:30px" class="panel-body" >
                    <form method="post" class="form-horizontal" role="form">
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
                                <a href="form_user.php">Đăng ký tại đây</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>