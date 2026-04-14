<?php
$pageTitle = 'Categories';
include __DIR__ . '/_top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['id'])) {
        $stmt = db()->prepare('UPDATE categories SET name=:n WHERE id=:id');
        $stmt->execute(['n' => trim($_POST['name']), 'id' => (int)$_POST['id']]);
    } else {
        $stmt = db()->prepare('INSERT INTO categories(name) VALUES(:n)');
        $stmt->execute(['n' => trim($_POST['name'])]);
    }
}
if (isset($_GET['delete'])) {
    $stmt = db()->prepare('DELETE FROM categories WHERE id=:id');
    $stmt->execute(['id' => (int)$_GET['delete']]);
}
$rows = db()->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll();
?>
<div class="row g-3">
<div class="col-md-4"><div class="card p-3"><h5>Add Category</h5><form method="post"><input class="form-control mb-2" name="name" required placeholder="Category name"><button class="btn btn-dark w-100">Save</button></form></div></div>
<div class="col-md-8"><div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Name</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td class="text-end"><a class="btn btn-sm btn-outline-danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
