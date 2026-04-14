<?php
require_once __DIR__ . '/../includes/functions.php';
$tableId = (int)($_GET['table'] ?? 0);
$categories = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$items = db()->query('SELECT * FROM items WHERE in_stock=1 ORDER BY category_id,name')->fetchAll();
$pageTitle = 'Menu';
include __DIR__ . '/../includes/header.php';
?>
<div class="container py-3">
<div class="d-flex justify-content-between align-items-center mb-2"><h4 class="mb-0">Menu</h4><a href="cart.php?table=<?= (int)$tableId ?>" class="btn btn-dark btn-sm">Cart <span id="cartCount">0</span></a></div>
<input id="searchInput" class="form-control mb-2" placeholder="Search items...">
<div class="cat-tabs mb-3" id="catTabs"><button class="cat-tab active" data-cat="all">All</button><?php foreach($categories as $c): ?><button class="cat-tab" data-cat="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></button><?php endforeach; ?></div>
<div id="menuList" class="row g-2">
<?php foreach($items as $it): ?><div class="col-12 menu-item" data-cat="<?= (int)$it['category_id'] ?>" data-name="<?= e(strtolower($it['name'])) ?>"><div class="card menu-card"><div class="card-body"><div class="d-flex justify-content-between"><div><h6><?= e($it['name']) ?></h6><small class="text-muted"><?= e($it['description']) ?></small><div class="fw-bold mt-1"><?= money((float)$it['price']) ?></div></div><button class="btn btn-sm btn-dark add-btn" data-id="<?= (int)$it['id'] ?>" data-name="<?= e($it['name']) ?>" data-price="<?= e((string)$it['price']) ?>">Add</button></div></div></div></div><?php endforeach; ?>
</div>
</div>
<div class="sticky-cart"><a href="cart.php?table=<?= (int)$tableId ?>" class="btn btn-dark btn-lg w-100">Go to Cart (<span id="stickyCartCount">0</span>)</a></div>
<script>window.DTL_MENU={table:<?= (int)$tableId ?>};</script>
<script src="<?= app_base('assets/js/customer.js') ?>"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
