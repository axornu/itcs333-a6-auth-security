<?php
declare(strict_types=1);
// ITCS333 A6 starter — login page. See README rubric.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

$error = '';
$statusCode = 200;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_reject();

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $user = ($username !== '') ? user_find($username) : null;

    if ($user !== null && password_verify($password, (string)$user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = (string)$user['username'];

        header('Location: dashboard.php', true, 302);
        exit();
    }

    $statusCode = 401;
    $error = 'Invalid username or password.';
}

http_response_code($statusCode);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>
  <?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>
  <form method="post" action="login.php">
    <?= csrf_field() ?>
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
  </form>
</body></html>