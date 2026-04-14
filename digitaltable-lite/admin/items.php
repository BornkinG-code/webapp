<?php
$pageTitle = 'Items';
include __DIR__ . '/_top.php';
$cats = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imagePath = $_POST['existing_image'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        ensure_folder(UPLOAD_DIR);
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $fileName = 'item_' . time() . '_' . rand(100,999) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $fileName);
        $imagePath = 'assets/uploads/' . $fileName;
    }
    $data = [
        'category_id' => (int)$_POST['category_id'],
        'name' => trim($_POST['name']),
        'description' => trim($_POST['description']),
        'price' => (float)$_POST['price'],
        'item_type' => $_POST['item_type'] === 'non-veg' ? 'non-veg' : 'veg',
        'in_stock' => isset($_POST['in_stock']) ? 1 : 0,
        'image_path' => $imagePath
    ];
    if (!empty($_POST['id'])) {
        $data['id'] = (int)$_POST['id'];
        $stmt = db()->prepare('UPDATE items SET category_id=:category_id,name=:name,description=:description,price=:price,item_type=:item_type,in_stock=:in_stock,image_path=:image_path WHERE id=:id');
    } else {
        $stmt = db()->prepare('INSERT INTO items(category_id,name,description,price,item_type,in_stock,image_path) VALUES(:category_id,:name,:description,:price,:item_type,:in_stock,:image_path)');
    }
    $stmt->execute($data);
}
if (isset($_GET['delete'])) {
    db()->prepare('DELETE FROM items WHERE id=:id')->execute(['id' => (int)$_GET['delete']]);
}
$edit = null;
if (isset($_GET['edit'])) {
    $st = db()->prepare('SELECT * FROM items WHERE id=:id');$st->execute(['id'=>(int)$_GET['edit']]);$edit = $st->fetch();
}
$items = db()->query('SELECT i.*, c.name category_name FROM items i JOIN categories c ON c.id=i.category_id ORDER BY i.id DESC')->fetchAll();
?>
<div class="row g-3">
<div class="col-lg-4"><div class="card p-3"><h5><?= $edit?'Edit':'Add' ?> Item</h5><form method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>"><input type="hidden" name="existing_image" value="<?= e($edit['image_path'] ?? '') ?>">
<select name="category_id" class="form-select mb-2" required><?php foreach($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= isset($edit['category_id']) && $edit['category_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
<input class="form-control mb-2" name="name" value="<?= e($edit['name'] ?? '') ?>" placeholder="Name" required>
<textarea class="form-control mb-2" name="description" placeholder="Description"><?= e($edit['description'] ?? '') ?></textarea>
<input class="form-control mb-2" type="number" step="0.01" min="0" name="price" value="<?= e((string)($edit['price'] ?? '')) ?>" placeholder="Price" required>
<select class="form-select mb-2" name="item_type"><option value="veg" <?= (($edit['item_type'] ?? '')==='veg')?'selected':'' ?>>Veg</option><option value="non-veg" <?= (($edit['item_type'] ?? '')==='non-veg')?'selected':'' ?>>Non-Veg</option></select>
<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="in_stock" <?= !isset($edit['in_stock']) || $edit['in_stock'] ? 'checked' : '' ?>><label class="form-check-label">In stock</label></div>
<input class="form-control mb-2" type="file" name="image" accept="image/*">
<button class="btn btn-dark w-100">Save Item</button>
</form></div></div>
<div class="col-lg-8"><div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Item</th><th>Price</th><th>Type</th><th>Stock</th><th></th></tr></thead><tbody><?php foreach($items as $it): ?><tr><td><strong><?= e($it['name']) ?></strong><br><small class="text-muted"><?= e($it['category_name']) ?></small></td><td><?= money((float)$it['price']) ?></td><td><?= e($it['item_type']) ?></td><td><?= $it['in_stock']?'In':'Out' ?></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="?edit=<?= (int)$it['id'] ?>">Edit</a> <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')" href="?delete=<?= (int)$it['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div></div></div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
