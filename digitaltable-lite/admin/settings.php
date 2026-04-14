<?php
$pageTitle = 'Settings';
include __DIR__ . '/_top.php';
$keys = ['restaurant_name','logo','gst_percentage','phone','address','footer_text','currency_symbol'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($keys as $k) {
        update_setting($k, trim($_POST[$k] ?? ''));
    }
}
?>
<div class="card p-3" style="max-width:700px">
<h5>Restaurant Settings</h5>
<form method="post" class="row g-2">
<?php foreach($keys as $k): ?><div class="col-12"><label class="form-label text-capitalize"><?= e(str_replace('_',' ', $k)) ?></label><input class="form-control" name="<?= e($k) ?>" value="<?= e(get_setting($k)) ?>"></div><?php endforeach; ?>
<div class="col-12"><button class="btn btn-dark">Save Settings</button></div>
</form>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
