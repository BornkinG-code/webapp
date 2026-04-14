<?php
$pageTitle = 'Tables';
include __DIR__ . '/_top.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['id'])) {
        db()->prepare('UPDATE restaurant_tables SET table_name=:n WHERE id=:id')->execute(['n'=>trim($_POST['table_name']),'id'=>(int)$_POST['id']]);
    } else {
        db()->prepare('INSERT INTO restaurant_tables(table_name) VALUES(:n)')->execute(['n'=>trim($_POST['table_name'])]);
        $id = (int)db()->lastInsertId();
        $qr = generate_table_qr($id);
        db()->prepare('UPDATE restaurant_tables SET qr_path=:q WHERE id=:id')->execute(['q'=>$qr,'id'=>$id]);
    }
}
if (isset($_GET['regen'])) {
    $id = (int)$_GET['regen'];
    $qr = generate_table_qr($id);
    db()->prepare('UPDATE restaurant_tables SET qr_path=:q WHERE id=:id')->execute(['q'=>$qr,'id'=>$id]);
}
if (isset($_GET['delete'])) {
    db()->prepare('DELETE FROM restaurant_tables WHERE id=:id')->execute(['id'=>(int)$_GET['delete']]);
}
$rows = db()->query('SELECT * FROM restaurant_tables ORDER BY id')->fetchAll();
?>
<div class="row g-3">
<div class="col-md-4"><div class="card p-3"><h5>Add Table</h5><form method="post"><input class="form-control mb-2" name="table_name" placeholder="Table 1" required><button class="btn btn-dark w-100">Save</button></form></div></div>
<div class="col-md-8"><div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Table</th><th>QR</th><th></th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['table_name']) ?></td><td><?php if($r['qr_path']): ?><a target="_blank" href="../<?= e($r['qr_path']) ?>">View QR</a><?php endif; ?></td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="?regen=<?= (int)$r['id'] ?>">Regenerate</a> <a class="btn btn-sm btn-outline-danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td></tr><?php endforeach; ?></tbody></table></div></div></div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
