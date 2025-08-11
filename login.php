<?php
require_once __DIR__ . '/db.php';

$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $errorMsg = 'Please enter both username and password.';
    } else {
        $mysqli = db_get_connection();
        $stmt = $mysqli->prepare('SELECT id, password_hash FROM admins WHERE username = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->bind_result($uid, $hash);
            if ($stmt->fetch() && password_verify($password, $hash)) {
                $_SESSION['admin_id'] = $uid;
                $_SESSION['admin_username'] = $username;
                $_SESSION['last_activity'] = time();
                header('Location: admin.php');
                exit;
            } else {
                $errorMsg = 'Invalid credentials.';
            }
            $stmt->close();
        } else {
            $errorMsg = 'Failed to prepare statement.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container login-wrap">
    <div class="card">
      <h2>Admin Login</h2>
      <p class="muted">Enter your credentials to access the dashboard.</p>
      <?php if ($errorMsg): ?>
        <div class="alert error"><?= htmlspecialchars($errorMsg) ?></div>
      <?php endif; ?>
      <form method="post" novalidate>
        <div>
          <label class="label" for="username">Username</label>
          <input class="input" type="text" id="username" name="username" required>
        </div>
        <div style="margin-top:10px;">
          <label class="label" for="password">Password</label>
          <input class="input" type="password" id="password" name="password" required>
        </div>
        <div class="actions">
          <button type="submit" class="btn">Login</button>
          <a class="btn secondary" href="index.php">Back to Form</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
