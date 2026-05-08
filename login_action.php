<?php
session_start();
require_once 'includes/db.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    header('Location: login.php?err=Incorrect+data.');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'role' => $user['role']
    ];
    header('Location: index.php');
    exit;
} else {
    header('Location: login.php?err=Incorrect+username+or+password.');
    exit;
}
