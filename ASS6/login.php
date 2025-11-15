<?php
require_once 'db.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $errors[] = 'Provide username and password.';
    } else {
        $stmt = $mysqli->prepare('SELECT id, password FROM admins WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $stored);
            $stmt->fetch();
            // Demo compatibility: if stored looks like a hash, use password_verify, else compare plaintext
            if ((strlen($stored) >= 60 && (strpos($stored, '$2y$') === 0 || strpos($stored, '$2a$') === 0)) && password_verify($password, $stored)) {
                $_SESSION['admin_id'] = $id;
                header('Location: dashboard.php'); exit;
            } elseif ($password === $stored) {
                $_SESSION['admin_id'] = $id;
                header('Location: dashboard.php'); exit;
            } else {
                $errors[] = 'Invalid username or password.';
            }
        } else {
            $errors[] = 'Invalid username or password.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login</title>
  <style>
    body{font-family:Segoe UI,Arial,Helvetica,sans-serif;background:#f6f8fb;padding:40px}
    .box{max-width:360px;margin:0 auto;background:#fff;padding:18px;border-radius:6px;box-shadow:0 8px 24px rgba(20,30,50,.06)}
    label{display:block;margin-top:10px}
    input{width:100%;padding:8px;margin-top:6px}
    .actions{margin-top:14px}
    .btn{padding:8px 12px;background:#0078d4;color:#fff;border:none;border-radius:6px}
    .err{color:#c0392b}
  </style>
</head>
<body>
  <div class="box">
    <h2>Admin Login</h2>
    <?php if ($errors): ?>
      <div class="err"><?=htmlspecialchars(implode('<br>', $errors))?></div>
    <?php endif; ?>
    <form method="post" action="login.php">
      <label>Username
        <input type="text" name="username" required>
      </label>
      <label>Password
        <input type="password" name="password" required>
      </label>
      <div class="actions">
        <button class="btn" type="submit">Sign in</button>
      </div>
    </form>
  </div>
</body>
</html>