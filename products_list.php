<?php
require_once 'includes/auth.php';
require_login();
require_once 'includes/db.php';
$where = '';
$params = [];
if (!empty($_GET['search'])) {
    $where = "WHERE product_code LIKE ? OR product_name LIKE ? OR product_type LIKE ? OR primary_type LIKE ?";
    $q = "%".$_GET['search']."%";
    $params = [$q, $q, $q, $q];
}
$stmt = $pdo->prepare("SELECT * FROM products $where ORDER BY product_name");
$stmt->execute($params);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
