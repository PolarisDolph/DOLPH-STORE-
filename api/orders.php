<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/OrderController.php';

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please login first']);
    exit;
}

$controller = new OrderController($pdo);
$userId = $_SESSION['user']['id'];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        echo json_encode($controller->index($userId));
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $order = $controller->create($userId);
        echo json_encode([
            'message' => 'Order created successfully',
            'order' => $order
        ]);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
