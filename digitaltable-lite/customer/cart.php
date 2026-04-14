<?php
require_once __DIR__ . '/../includes/functions.php';
$tableId = (int)($_GET['table'] ?? 0);
$pageTitle='Cart'; include __DIR__ . '/../includes/header.php';
?>
<div class="container py-3">
<h4>Your Cart</h4>
<div id="cartItems" class="mb-3"></div>
<form id="placeOrderForm" class="card p-3">
  <input type="hidden" name="table_id" value="<?= (int)$tableId ?>">
  <div class="mb-2"><input class="form-control" name="customer_name" required placeholder="Your Name"></div>
  <div class="mb-2"><input class="form-control" name="mobile" required placeholder="Mobile Number" pattern="[0-9]{10,15}"></div>
  <div class="mb-2"><textarea class="form-control" name="note" placeholder="Optional note"></textarea></div>
  <button class="btn btn-dark">Place Order</button>
</form>
<div id="orderResult" class="mt-2"></div>
</div>
<script>window.DTL_CART={placeUrl:'<?= app_base('customer/place_order.php') ?>'};</script>
<script src="<?= app_base('assets/js/customer.js') ?>"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
