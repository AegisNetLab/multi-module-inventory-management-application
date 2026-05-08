<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
  <meta charset="UTF-8">
  <title>Registration | Aegisnet application</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #e6ffe6; }
    .login-box { max-width: 400px; margin: 80px auto; background: #fff; border-radius: 2em; padding: 2em 2em 1em 2em; box-shadow: 0 0 24px #9de89d70; }
    .logo-img { max-width: 120px; margin-bottom: 1em; }
  </style>
</head>
<body>
<div class="login-box text-center">
  <img src="assets/logo_en.jpg" class="logo-img" alt="company_logo">
  <h3 class="mb-4 text-success fw-bold">Create a new user</h3>
  <form method="POST" action="register_action.php">
    <div class="mb-3">
      <input type="text" name="username" class="form-control" placeholder="user" required autofocus>
    </div>
    <div class="mb-3">
      <input type="password" name="password" class="form-control" placeholder="password" required>
    </div>
    <div class="mb-3">
      <input type="password" name="password2" class="form-control" placeholder="password again" required>
    </div>
    <button type="submit" class="btn btn-success w-100">Create</button>
  </form>
  <div class="mt-3">
    <a href="login.php">Back to login</a>
  </div>
  <?php if (!empty($_GET['err'])): ?>
    <div class="alert alert-danger mt-3"><?= htmlspecialchars($_GET['err']) ?></div>
  <?php endif; ?>
</div>
</body>
</html>
