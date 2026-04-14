<?php
$pageTitle = 'Live Orders';
include __DIR__ . '/_top.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Live Orders</h4>
  <small class="text-muted">Auto refresh every 8s + sound on new order</small>
</div>
<div id="orderList" class="row g-3"></div>
<script>
window.DTL = { fetchUrl: '<?= app_base('ajax/fetch_orders.php') ?>', statusUrl: '<?= app_base('ajax/update_order_status.php') ?>' };
</script>
<script src="<?= app_base('assets/js/orders.js') ?>"></script>
<?php include __DIR__ . '/_bottom.php'; ?>
