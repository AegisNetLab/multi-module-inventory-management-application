<?php
require_once 'includes/auth.php';
require_login();
require_once 'includes/db.php';

$product_id = (int)($_GET['product_id'] ?? 0);
$stmt = $pdo->prepare("SELECT DISTINCT version FROM boms WHERE product_id=? ORDER BY version");
$stmt->execute([$product_id]);
$versions = $stmt->fetchAll(PDO::FETCH_COLUMN);
if (!$versions) $versions = ['standard'];
echo json_encode($versions);
