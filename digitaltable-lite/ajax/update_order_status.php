<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!is_admin_logged_in()) {http_response_code(403);echo json_encode(['ok'=>false]);exit;}
$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
if (!in_array($status,['accepted','rejected'],true)) {echo json_encode(['ok'=>false]);exit;}
db()->prepare('UPDATE orders SET status=:s WHERE id=:id')->execute(['s'=>$status,'id'=>$id]);
echo json_encode(['ok'=>true]);
