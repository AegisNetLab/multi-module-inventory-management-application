<?php
require_once 'includes/auth.php';
require_login();
require_csrf();
require_once 'includes/db.php';
$product_code = trim($_POST['product_code'] ?? $_POST['article_number'] ?? '');
$stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE product_code = ?");
$stmt->execute([$product_code]);
json_response(['exists' => (int)$stmt->fetchColumn() > 0]);
