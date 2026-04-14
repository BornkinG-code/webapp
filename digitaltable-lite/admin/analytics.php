<?php
$pageTitle = 'Analytics';
include __DIR__ . '/_top.php';
$range = $_GET['range'] ?? 'today';
$from = date('Y-m-d');$to = date('Y-m-d');
if ($range === 'week') {$from = date('Y-m-d', strtotime('-6 days'));}
if ($range === 'month') {$from = date('Y-m-01');}
if ($range === 'custom') {$from = $_GET['from'] ?? $from; $to = $_GET['to'] ?? $to;}
$stmt = db()->prepare('SELECT COUNT(*) total_orders, SUM(status="accepted") accepted, SUM(status="rejected") rejected FROM orders WHERE DATE(created_at) BETWEEN :f AND :t');
$stmt->execute(['f'=>$from,'t'=>$to]);
$o = $stmt->fetch();
$sales = db()->prepare('SELECT COALESCE(SUM(grand_total),0) s, COALESCE(SUM(gst_amount),0) g, COUNT(*) b FROM bills WHERE DATE(created_at) BETWEEN :f AND :t');
$sales->execute(['f'=>$from,'t'=>$to]);
$b = $sales->fetch();
$topItems = db()->prepare('SELECT i.name, SUM(oi.quantity) qty FROM order_items oi JOIN items i ON i.id=oi.item_id JOIN orders o ON o.id=oi.order_id WHERE DATE(o.created_at) BETWEEN :f AND :t GROUP BY i.id ORDER BY qty DESC LIMIT 5');
$topItems->execute(['f'=>$from,'t'=>$to]);
$payment = db()->prepare('SELECT payment_mode, COUNT(*) c FROM bills WHERE DATE(created_at) BETWEEN :f AND :t GROUP BY payment_mode');
$payment->execute(['f'=>$from,'t'=>$to]);
?>
<form class="row g-2 mb-3"><div class="col-auto"><select name="range" class="form-select" onchange="this.form.submit()"><option value="today" <?= $range==='today'?'selected':'' ?>>Today</option><option value="week" <?= $range==='week'?'selected':'' ?>>Week</option><option value="month" <?= $range==='month'?'selected':'' ?>>Month</option><option value="custom" <?= $range==='custom'?'selected':'' ?>>Custom</option></select></div><div class="col"><input type="date" name="from" class="form-control" value="<?= e($from) ?>"></div><div class="col"><input type="date" name="to" class="form-control" value="<?= e($to) ?>"></div><div class="col-auto"><button class="btn btn-dark">Apply</button></div></form>
<div class="row g-3 mb-3"><?php foreach ([['Sales',money((float)$b['s'])],['Total Orders',(int)$o['total_orders']],['Accepted',(int)$o['accepted']],['Rejected',(int)$o['rejected']],['Completed Bills',(int)$b['b']],['Avg Order Value', money($o['total_orders']?((float)$b['s']/(int)$o['total_orders']):0)],['GST Collected',money((float)$b['g'])]] as $c): ?><div class="col-6 col-md-3"><div class="glass-card p-3"><small><?= e($c[0]) ?></small><h5><?= e((string)$c[1]) ?></h5></div></div><?php endforeach; ?></div>
<div class="row g-3"><div class="col-md-6"><div class="card p-3"><h6>Top Selling Items</h6><?php foreach($topItems as $it): ?><div class="progress-row"><span><?= e($it['name']) ?></span><div class="progress"><div class="progress-bar" style="width:<?= min(100,(int)$it['qty']*10) ?>%"></div></div><small><?= (int)$it['qty'] ?></small></div><?php endforeach; ?></div></div><div class="col-md-6"><div class="card p-3"><h6>Payment Summary</h6><?php foreach($payment as $p): ?><div class="d-flex justify-content-between border-bottom py-2"><span><?= e(strtoupper($p['payment_mode'])) ?></span><strong><?= (int)$p['c'] ?></strong></div><?php endforeach; ?></div></div></div>
<?php include __DIR__ . '/_bottom.php'; ?>
