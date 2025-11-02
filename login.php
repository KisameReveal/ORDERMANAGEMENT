<?php
session_start(); // ✅ must start session before using $_SESSION
require_once 'inc/db.php';
require_once 'inc/functions.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Make sure both fields are filled
    if ($username === '' || $password === '') {
        $err = 'Please enter both username and password.';
    } else {
        // ✅ Use prepared statements for security
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $u = $res->fetch_assoc();

            // ✅ Verify password (bcrypt or md5 fallback)
            $ok = false;
            if (password_verify($password, $u['password'])) {
                $ok = true;
            } elseif (md5($password) === $u['password']) {
                $ok = true;
            }

            if ($ok) {
                if ((int)$u['is_suspended'] === 1) {
                    $err = 'Account suspended. Please contact superadmin.';
                } else {
                    // ✅ Save user data in session and redirect
                    $_SESSION['user_id'] = $u['id'];
                    $_SESSION['username'] = $u['username'];
                    $_SESSION['role'] = $u['role'];

                    header('Location: index.php');
                    exit;
                }
            } else {
                $err = 'Incorrect password.';
            }
        } else {
            $err = 'User not found.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Login - OMS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container pt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow">
        <div class="card-body">
          <h4 class="text-center mb-3">Login</h4>
          <?php if($err): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
          <?php endif; ?>
          <form method="post" autocomplete="off">
            <div class="form-group">
              <label>Username</label>
              <input name="username" class="form-control" required autofocus>
            </div>
            <div class="form-group">
              <label>Password</label>
              <input name="password" type="password" class="form-control" required>
            </div>
            <button class="btn btn-primary btn-block">Login</button>
          </form>
        </div>
      </div>
      <p class="text-muted text-center mt-3">
        Superadmin creates Admin accounts.
      </p>
    </div>
  </div>
</div>
</body>
</html>
