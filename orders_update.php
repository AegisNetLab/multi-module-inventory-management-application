<?php
require_once 'includes/auth.php';
require_login();
require_csrf();
require_once 'includes/db.php';

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare("UPDATE orders SET
beleg=?, pos=?, artikel=?, bezeichnung_artikel=?, menge=?, liefermenge=?, versendet=?, verpackt=?,
in_produktion=?, offen=?, liefertermin=?, verwendung=?, kommentar=?
WHERE id=?");
$stmt->execute([
  $_POST['beleg'], $_POST['pos'], $_POST['artikel'], $_POST['bezeichnung_artikel'], $_POST['menge'], $_POST['liefermenge'],
  $_POST['versendet'], $_POST['verpackt'], $_POST['in_produktion'], $_POST['offen'], $_POST['liefertermin'], $_POST['verwendung'], $_POST['kommentar'], $id
]);
echo json_encode(['success'=>true]);
