<?php
require_once __DIR__ . '/../includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$o = db()->prepare('SELECT o.*, t.table_name FROM orders o LEFT JOIN restaurant_tables t ON t.id=o.table_id WHERE o.id=:id');
$o->execute(['id'=>$id]);
$order = $o->fetch();
$items = db()->prepare('SELECT oi.*, i.name FROM order_items oi JOIN items i ON i.id=oi.item_id WHERE oi.order_id=:id');
$items->execute(['id'=>$id]);
?>
<!doctype html><html><head><meta charset="utf-8"><title>KOT</title><link href="<?= app_base('assets/css/print.css') ?>" rel="stylesheet"></head><body onload="window.print()"><div class="print-wrap"><h3><?= e(get_setting('restaurant_name','DigitalTable Lite')) ?></h3><h4>KOT</h4><p>Order #<?= (int)$order['id'] ?> | <?= e($order['created_at']) ?></p><p>Table: <?= e($order['table_name'] ?? (string)$order['table_id']) ?></p><p>Customer: <?= e($order['customer_name']) ?></p><hr><?php foreach($items as $it): ?><div class="line"><span><?= e($it['name']) ?></span><strong>x<?= (int)$it['quantity'] ?></strong></div><?php endforeach; ?><hr><p>Note: <?= e($order['note'] ?? '-') ?></p></div></body></html>
