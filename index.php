<?php
require_once 'includes/auth.php';
require_page_login();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
  <meta charset="UTF-8">
  <title>Aegisnet application</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-5">
    <div class="text-center mb-4">
      <img src="assets/logo_en.jpg" alt="company_logo" style="max-height:70px;">
    </div>
    <h2 class="text-success text-center mb-3">Welcome, <?= htmlspecialchars($_SESSION['user']['username']) ?>!</h2>
    <p class="text-center mb-4">
      <a href="products.php" class="btn btn-success me-2">Products</a>
      <a href="materials.php" class="btn btn-success me-2">Materials</a>
      <a href="orders.php" class="btn btn-success">Orders</a>
    </p>
    <div class="text-center">
      <a href="logout.php" class="btn btn-outline-danger">Logout</a>
    </div>
  </div>
</body>
</html>
