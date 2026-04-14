<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/_top.php';

$today = date('Y-m-d');
$stats = [
    'orders' => db()->query("SELECT COUNT(*) c FROM orders WHERE DATE(created_at) = '$today'")->fetch()['c'] ?? 0,
    'pending' => db()->query("SELECT COUNT(*) c FROM orders WHERE status='pending'")->fetch()['c'] ?? 0,
    'accepted' => db()->query("SELECT COUNT(*) c FROM orders WHERE status='accepted'")->fetch()['c'] ?? 0,
    'bills' => db()->query("SELECT COUNT(*) c FROM bills WHERE DATE(created_at) = '$today'")->fetch()['c'] ?? 0,
];
$sales = db()->query("SELECT COALESCE(SUM(grand_total),0) s FROM bills WHERE DATE(created_at) = '$today'")->fetch()['s'] ?? 0;
$top = db()->query("SELECT i.name, COALESCE(SUM(oi.quantity),0) qty FROM order_items oi JOIN items i ON i.id=oi.item_id JOIN orders o ON o.id=oi.order_id WHERE DATE(o.created_at)='$today' GROUP BY i.id ORDER BY qty DESC LIMIT 1")->fetch();
$recent = db()->query("SELECT id, table_id, customer_name, status, created_at FROM orders ORDER BY id DESC LIMIT 8")->fetchAll();
?>
<h4 class="mb-3">Today Overview</h4>
<div class="row g-3 mb-4">
  <?php foreach ([['Today Orders',$stats['orders']],['Today Sales',money((float)$sales)],['Pending',$stats['pending']],['Accepted',$stats['accepted']],['Completed Bills',$stats['bills']],['Top Item',$top['name'] ?? 'N/A']] as $card): ?>
    <div class="col-6 col-md-4"><div class="glass-card p-3 h-100"><small class="text-muted"><?= e($card[0]) ?></small><h5 class="mb-0"><?= e((string)$card[1]) ?></h5></div></div>
  <?php endforeach; ?>
</div>
<div class="card shadow-sm">
  <div class="card-header bg-white"><strong>Recent Orders</strong></div>
  <div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Table</th><th>Name</th><th>Status</th><th>Time</th></tr></thead><tbody>
  <?php foreach ($recent as $r): ?><tr><td>#<?= (int)$r['id'] ?></td><td>T<?= (int)$r['table_id'] ?></td><td><?= e($r['customer_name']) ?></td><td><?= order_status_badge($r['status']) ?></td><td><?= e($r['created_at']) ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
