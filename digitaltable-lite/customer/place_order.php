<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {http_response_code(405);echo json_encode(['ok'=>false]);exit;}
$payload = json_decode(file_get_contents('php://input'), true);
$name = trim($payload['customer_name'] ?? '');
$mobile = trim($payload['mobile'] ?? '');
$tableId = (int)($payload['table_id'] ?? 0);
$note = trim($payload['note'] ?? '');
$cart = $payload['cart'] ?? [];
if (!$name || !$mobile || !$tableId || empty($cart)) {echo json_encode(['ok'=>false,'message'=>'Missing fields']);exit;}
$db = db();
$db->beginTransaction();
try {
    $db->prepare('INSERT INTO orders(table_id,customer_name,mobile,note,status) VALUES(:t,:n,:m,:note,"pending")')->execute(['t'=>$tableId,'n'=>$name,'m'=>$mobile,'note'=>$note]);
    $orderId = (int)$db->lastInsertId();
    $ins = $db->prepare('INSERT INTO order_items(order_id,item_id,quantity,unit_price) VALUES(:o,:i,:q,:p)');
    foreach ($cart as $c) {
        $ins->execute(['o'=>$orderId,'i'=>(int)$c['id'],'q'=>(int)$c['qty'],'p'=>(float)$c['price']]);
    }
    $db->commit();
    echo json_encode(['ok'=>true,'order_id'=>$orderId]);
} catch (Throwable $e) {
    $db->rollBack();
    echo json_encode(['ok'=>false,'message'=>'Order failed']);
}
