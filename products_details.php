<?php
require_once 'includes/auth.php';
require_login();
require_once 'includes/db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { echo '{}'; exit; }
// Specifications if separate table/JSON field
$product['specifications'] = []; // Expandable here
echo json_encode($product);
