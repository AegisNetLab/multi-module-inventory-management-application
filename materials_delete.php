<?php
require_once 'includes/auth.php';
require_login();
require_csrf();
require_once 'includes/db.php';

$id = (int)$_POST['id'];
$stmt = $pdo->prepare("DELETE FROM materials WHERE id=?");
$res = $stmt->execute([$id]);
echo json_encode(['success'=>$res]);
