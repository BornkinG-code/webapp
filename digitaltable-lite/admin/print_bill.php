<?php
require_once __DIR__ . '/../includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$b = db()->prepare('SELECT b.*, o.customer_name,o.mobile,o.table_id,o.created_at order_time,t.table_name FROM bills b JOIN orders o ON o.id=b.order_id LEFT JOIN restaurant_tables t ON t.id=o.table_id WHERE b.id=:id');
$b->execute(['id'=>$id]);
$bill = $b->fetch();
$items = db()->prepare('SELECT oi.*, i.name FROM order_items oi JOIN items i ON i.id=oi.item_id WHERE oi.order_id=:id');
$items->execute(['id'=>$bill['order_id']]);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Bill</title><link href="<?= app_base('assets/css/print.css') ?>" rel="stylesheet"></head><body onload="window.print()"><div class="print-wrap"><h3><?= e(get_setting('restaurant_name','DigitalTable Lite')) ?></h3><p><?= nl2br(e(get_setting('address'))) ?><br><?= e(get_setting('phone')) ?></p><h4>Final Bill</h4><p>Bill: <?= e($bill['bill_no']) ?> | <?= e($bill['created_at']) ?></p><p>Table: <?= e($bill['table_name'] ?? (string)$bill['table_id']) ?> | <?= e($bill['customer_name']) ?></p><table><thead><tr><th>Item</th><th>Qty</th><th>Rate</th><th>Amt</th></tr></thead><tbody><?php foreach($items as $it): ?><tr><td><?= e($it['name']) ?></td><td><?= (int)$it['quantity'] ?></td><td><?= money((float)$it['unit_price']) ?></td><td><?= money((float)$it['quantity']*(float)$it['unit_price']) ?></td></tr><?php endforeach; ?></tbody></table><hr><p>Subtotal: <?= money((float)$bill['subtotal']) ?></p><p>GST (<?= e($bill['gst_percent']) ?>%): <?= money((float)$bill['gst_amount']) ?></p><p><strong>Grand Total: <?= money((float)$bill['grand_total']) ?></strong></p><p>Payment: <?= e(strtoupper($bill['payment_mode'])) ?> (<?= e($bill['payment_status']) ?>)</p><p><?= e(get_setting('footer_text','Thank you! Visit again.')) ?></p></div></body></html>
