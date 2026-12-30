<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/CartController.php';

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please login first']);
    exit;
}

$userId = $_SESSION['user']['id'];
$controller = new CartController($pdo);

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        echo json_encode($controller->index($userId));
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);

        $action = $data['action'] ?? '';
        $productId = filter_var($data['product_id'] ?? null, FILTER_VALIDATE_INT);

        if (!$productId || $productId < 1) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid product']);
            exit;
        }

        if ($action === 'add') {
            $quantity = filter_var($data['quantity'] ?? 1, FILTER_VALIDATE_INT);

            if (!$quantity || $quantity < 1) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid quantity']);
                exit;
            }

            $controller->add($userId, $productId, $quantity);
            echo json_encode(['message' => 'Product added to cart']);
            exit;
        }

        if ($action === 'remove') {
            $controller->remove($userId, $productId);
            echo json_encode(['message' => 'Product removed from cart']);
            exit;
        }
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Cart operation failed']);
}
