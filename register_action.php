<?php
require_once 'includes/db.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';

if (!$username || !$password || !$password2) {
    header('Location: register.php?err=Fill+in+all+fields!');
    exit;
}
if ($password !== $password2) {
    header('Location: register.php?err=The+passwords+do+not+match!');
    exit;
}
if (strlen($password) < 6) {
    header('Location: register.php?err=The+password+is+too+short+%286+characters+minimum%29!');
    exit;
}

// Check uniqueness
$stmt = $pdo->prepare("SELECT id FROM users WHERE username=?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    header('Location: register.php?err=This+username+is+already+taken.');
    exit;
}

// Password hashing, saving
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
$stmt->execute([$username, $hash]);
header('Location: login.php?err=Successful+registration,+you+can+login+now!');
exit;
