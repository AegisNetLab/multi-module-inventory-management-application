<?php
require_once 'includes/auth.php';
require_login();
require_once 'includes/db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=materials_export.csv');
$output = fopen('php://output', 'w');

fputcsv($output, [
    'product_code','product_name','description','stock','warehouse_location','unit','unit_value','qr_unit_pack','product_group'
]);
$stmt = $pdo->query("SELECT product_code, product_name, description, stock, warehouse_location, unit, unit_value, qr_unit_pack, product_group FROM materials");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fclose($output);
exit;
