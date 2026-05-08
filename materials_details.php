<?php
require_once 'includes/auth.php';
require_login();
require_once 'includes/db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM materials WHERE id=?");
$stmt->execute([$id]);
$mat = $stmt->fetch();
echo json_encode($mat ? $mat : []);
