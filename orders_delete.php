<?php
require_once 'includes/auth.php';
require_login();
require_csrf();
require_once 'includes/db.php';
$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare("DELETE FROM orders WHERE id=?");
$stmt->execute([$id]);
echo json_encode(['success'=>true]);
