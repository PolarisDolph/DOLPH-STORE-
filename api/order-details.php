<?php

require_once __DIR__ . '/../config/database.php';

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please login first']);
    exit;
}

$orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId < 1) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid order ID']);
    exit;
}

try {
    $stmt = $pdo->prepare(
        "SELECT
            orders.id AS order_id,
            orders.status,
            orders.total_amount,
            orders.created_at,
            products.id AS product_id,
            products.name AS product_name,
            products.image,
            order_items.quantity,
            order_items.unit_price
         FROM orders
         JOIN order_items ON orders.id = order_items.order_id
         JOIN products ON order_items.product_id = products.id
         WHERE orders.id = :order_id
         AND orders.user_id = :user_id"
    );

    $stmt->execute([
        'order_id' => $orderId,
        'user_id' => $_SESSION['user']['id']
    ]);

    $items = $stmt->fetchAll();

    if (!$items) {
        http_response_code(404);
        echo json_encode(['error' => 'Order not found']);
        exit;
    }

    echo json_encode($items);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Unable to retrieve order details']);
}
