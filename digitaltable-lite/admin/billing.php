<?php
$pageTitle = 'Billing';
include __DIR__ . '/_top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)$_POST['order_id'];
    $paymentMode = in_array($_POST['payment_mode'], ['cash','upi','card'], true) ? $_POST['payment_mode'] : 'cash';
    $paymentStatus = $_POST['payment_status'] === 'paid' ? 'paid' : 'unpaid';
    $order = db()->prepare('SELECT * FROM orders WHERE id=:id AND status="accepted"');
    $order->execute(['id'=>$orderId]);
    $o = $order->fetch();
    if ($o) {
        $sum = db()->prepare('SELECT SUM(quantity*unit_price) t FROM order_items WHERE order_id=:id');
        $sum->execute(['id'=>$orderId]);
        $subtotal = (float)($sum->fetch()['t'] ?? 0);
        $gstPer = (float)get_setting('gst_percentage', '5');
        $gstAmt = $subtotal * $gstPer / 100;
        $grand = $subtotal + $gstAmt;
        db()->prepare('INSERT INTO bills(order_id,bill_no,subtotal,gst_percent,gst_amount,grand_total,payment_mode,payment_status) VALUES(:oid,:bill,:sub,:gp,:ga,:gt,:pm,:ps)')
            ->execute(['oid'=>$orderId,'bill'=>'BILL'.time(),'sub'=>$subtotal,'gp'=>$gstPer,'ga'=>$gstAmt,'gt'=>$grand,'pm'=>$paymentMode,'ps'=>$paymentStatus]);
        db()->prepare('UPDATE orders SET status="billed" WHERE id=:id')->execute(['id'=>$orderId]);
    }
}
$orders = db()->query('SELECT o.*, t.table_name FROM orders o LEFT JOIN restaurant_tables t ON t.id=o.table_id WHERE o.status="accepted" ORDER BY o.id DESC')->fetchAll();
$bills = db()->query('SELECT b.*, o.customer_name, t.table_name FROM bills b JOIN orders o ON o.id=b.order_id LEFT JOIN restaurant_tables t ON t.id=o.table_id ORDER BY b.id DESC LIMIT 20')->fetchAll();
?>
<div class="row g-3">
<div class="col-lg-6"><div class="card p-3"><h5>Create Bill</h5>
<form method="post" class="row g-2">
<div class="col-12"><select class="form-select" name="order_id" required><option value="">Select accepted order</option><?php foreach($orders as $o): ?><option value="<?= (int)$o['id'] ?>">#<?= (int)$o['id'] ?> - <?= e($o['customer_name']) ?> (<?= e($o['table_name'] ?? 'Table') ?>)</option><?php endforeach; ?></select></div>
<div class="col-6"><select class="form-select" name="payment_mode"><option>cash</option><option>upi</option><option>card</option></select></div>
<div class="col-6"><select class="form-select" name="payment_status"><option value="paid">paid</option><option value="unpaid">unpaid</option></select></div>
<div class="col-12"><button class="btn btn-dark w-100">Generate Bill</button></div>
</form></div></div>
<div class="col-lg-6"><div class="card"><div class="card-header bg-white">Recent Bills</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>No</th><th>Customer</th><th>Total</th><th></th></tr></thead><tbody><?php foreach($bills as $b): ?><tr><td><?= e($b['bill_no']) ?></td><td><?= e($b['customer_name']) ?></td><td><?= money((float)$b['grand_total']) ?></td><td><a class="btn btn-sm btn-outline-secondary" target="_blank" href="print_bill.php?id=<?= (int)$b['id'] ?>">Print</a></td></tr><?php endforeach; ?></tbody></table></div></div></div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
