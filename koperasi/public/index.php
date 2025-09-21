<?php
session_start();
$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../lib/Database.php';
require __DIR__ . '/../lib/Auth.php';
$db = new Database($config);
$auth = new Auth($db);


if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $u = $auth->login($user, $pass);
    if ($u) {
        // regenerate session
        session_regenerate_id(true);
        $_SESSION['user'] = $u;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Login failed. Username/password salah.';
    }
}
?>
<!doctype html>
<html>

<head>
    <title>Login - Koperasi POS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Login</h5>
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="mb-2">
                                <label>Username</label>
                                <input name="username" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button name="login" class="btn btn-primary">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>