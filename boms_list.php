<?php
require_once 'includes/auth.php';
require_login();
require_once 'includes/db.php';

$product_id = (int)($_GET['product_id'] ?? 0);
$version = $_GET['version'] ?? 'standard';

// Query BOM lines for active materials
$stmt = $pdo->prepare("
  SELECT b.id, b.quantity, b.unit, b.material_id,
         m.product_code, m.product_name, m.purchase_price, m.unit AS material_unit
  FROM boms b
  JOIN materials m ON m.id = b.material_id
  WHERE b.product_id = ? AND b.version = ? AND m.is_active = 1
  ORDER BY m.product_name
");
$stmt->execute([$product_id, $version]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
