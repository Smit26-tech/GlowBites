<?php
require_once 'php/helpers.php';
require_once 'php/db.php';

require_auth();
require_post();

header('Content-Type: application/json');

$data = input_json();
$cart = $data['cart'] ?? [];
$total = $data['total'] ?? 0;
$address = trim($data['address'] ?? '');

if (!is_array($cart) || empty($cart) || !$address) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Cart or address missing']);
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('INSERT INTO orders (user_id, total, address, created_at) VALUES (:uid, :total, :addr, NOW())');
    $stmt->execute([
        'uid' => $_SESSION['user_id'],
        'total' => $total,
        'addr' => $address
    ]);
    $orderId = $pdo->lastInsertId();

    $stmtItem = $pdo->prepare('INSERT INTO order_items (order_id, item_name, qty, price) VALUES (:oid, :name, :qty, :price)');
    foreach ($cart as $it) {
        if (!isset($it['name'], $it['qty'], $it['price'])) {
            throw new Exception('Invalid cart item');
        }
        $stmtItem->execute([
            'oid' => $orderId,
            'name' => $it['name'],
            'qty' => $it['qty'],
            'price' => $it['price']
        ]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Order placed', 'order_id' => $orderId]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not place order']);
});

// JS example for placing order
fetch('php/order.php', {
  method: 'POST',
  headers: {'Content-Type': 'application/json'},
  body: JSON.stringify({
    cart: [{name: 'Pizza', qty: 2, price: 200}],
    total: 400,
    address: '123 Main St'
  })
})
.then(res => res.json())
.then(data => {
  if(data.success) alert('Order placed!');
  else alert(data.message);
});
