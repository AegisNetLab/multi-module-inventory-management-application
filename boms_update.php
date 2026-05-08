<?php
require_once 'includes/auth.php';
require_login();
require_csrf();
require_once 'includes/db.php';

$id = (int)$_POST['id'];
$quantity = (float)$_POST['quantity'];
$unit = $_POST['unit'] ?? null;

$stmt = $pdo->prepare("UPDATE boms SET quantity=?, unit=? WHERE id=?");
$res = $stmt->execute([$quantity, $unit, $id]);
echo json_encode(['success'=>$res]);
