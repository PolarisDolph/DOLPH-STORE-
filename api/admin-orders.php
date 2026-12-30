
<?php

require_once __DIR__ . '/../config/database.php';

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Admin access required']);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->query(
            "SELECT
                orders.id AS order_id,
                orders.total_amount,
                orders.status,
                orders.created_at,
                users.full_name AS customer_name,
                users.email AS customer_email,
                products.name AS product_name,
                order_items.quantity,
                order_items.unit_price
             FROM orders
             JOIN users ON orders.user_id = users.id
             JOIN order_items ON orders.id = order_items.order_id
             JOIN products ON order_items.product_id = products.id
             ORDER BY orders.created_at DESC"
        );

        echo json_encode($stmt->fetchAll());
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);

        $orderId = filter_var($data['order_id'] ?? null, FILTER_VALIDATE_INT);
        $status = $data['status'] ?? '';

        $allowedStatuses = ['pending', 'processing', 'completed', 'cancelled'];

        if (!$orderId || $orderId < 1 || !in_array($status, $allowedStatuses, true)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid order information']);
            exit;
        }

        $stmt = $pdo->prepare(
            "UPDATE orders SET status = :status WHERE id = :order_id"
        );

        $stmt->execute([
            'status' => $status,
            'order_id' => $orderId
        ]);

        echo json_encode(['message' => 'Order status updated successfully']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Order management failed']);
}
