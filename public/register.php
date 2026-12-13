<?php
declare(strict_types=1);
// ITCS333 A6 starter — registration page. See README rubric.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

$error = '';
$statusCode = 200;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_reject();

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $statusCode = 400;
        $error = 'Username and password are required.';
    } elseif (strlen($username) > 50) {
        $statusCode = 400;
        $error = 'Username must be at most 50 characters.';
    } elseif (user_create($username, $password)) {
        header('Location: login.php', true, 302);
        exit();
    } else {
        $statusCode = 409;
        $error = 'Username already exists.';
    }
}

http_response_code($statusCode);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
  <?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>
  <form method="post" action="register.php">
    <?= csrf_field() ?>
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
</body></html>