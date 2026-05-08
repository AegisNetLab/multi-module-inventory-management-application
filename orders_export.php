<?php
require_once 'includes/auth.php';
require_login();
require_once 'includes/db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=orders_export.csv');
$output = fopen('php://output', 'w');

fputcsv($output, [
  'beleg','pos','artikel','bezeichnung_artikel','menge','liefermenge','versendet','verpackt',
  'in_produktion','offen','liefertermin','verwendung','kommentar'
]);

$stmt = $pdo->query("SELECT beleg,pos,artikel,bezeichnung_artikel,menge,liefermenge,versendet,verpackt,
in_produktion,offen,liefertermin,verwendung,kommentar FROM orders");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  fputcsv($output, $row);
}
fclose($output);
exit;
