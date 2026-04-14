<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
$lastId = (int)($_GET['last_id'] ?? 0);
$sql = 'SELECT o.*, t.table_name FROM orders o LEFT JOIN restaurant_tables t ON t.id=o.table_id ORDER BY o.id DESC LIMIT 30';
$orders = db()->query($sql)->fetchAll();
$itemStmt = db()->prepare('SELECT oi.quantity, i.name FROM order_items oi JOIN items i ON i.id=oi.item_id WHERE oi.order_id=:id');
foreach ($orders as &$o) {
    $itemStmt->execute(['id'=>$o['id']]);
    $o['items'] = $itemStmt->fetchAll();
}
unset($o);
$maxId = 0;
foreach ($orders as $o) { $maxId = max($maxId, (int)$o['id']); }
echo json_encode(['orders'=>$orders,'max_id'=>$maxId,'has_new'=>$maxId > $lastId]);
