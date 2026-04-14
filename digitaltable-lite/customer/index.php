<?php
require_once __DIR__ . '/../includes/functions.php';
$tableId = (int)($_GET['table'] ?? 0);
$table = null;
if ($tableId) {
    $stmt = db()->prepare('SELECT * FROM restaurant_tables WHERE id=:id');
    $stmt->execute(['id'=>$tableId]);
    $table = $stmt->fetch();
}
$pageTitle = 'Welcome';
include __DIR__ . '/../includes/header.php';
?>
<div class="customer-shell">
  <div class="hero-card">
    <h2><?= e(get_setting('restaurant_name', 'DigitalTable Lite')) ?></h2>
    <p class="text-muted">Welcome<?= $table ? ', ' . e($table['table_name']) : '' ?>. Fresh food, fast service.</p>
    <a class="btn btn-dark btn-lg w-100" href="menu.php?table=<?= (int)$tableId ?>">Browse Menu</a>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
