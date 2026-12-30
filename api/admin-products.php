<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/AdminController.php';

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Admin access required']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request data']);
    exit;
}

$controller = new AdminController($pdo);

try {
    $action = $data['action'] ?? '';

    if ($action === 'add' || $action === 'update') {
        $product = $data['product'] ?? [];

        if (
            empty($product['name']) ||
            !isset($product['price'], $product['stock']) ||
            !is_numeric($product['price']) ||
            !is_numeric($product['stock']) ||
            $product['price'] < 0 ||
            $product['stock'] < 0
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid product information']);
            exit;
        }

        if ($action === 'add') {
            $controller->addProduct($product);
            echo json_encode(['message' => 'Product added successfully']);
            exit;
        }

        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid product ID']);
            exit;
        }

        $controller->updateProduct($id, $product);
        echo json_encode(['message' => 'Product updated successfully']);
        exit;
    }

    if ($action === 'delete') {
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid product ID']);
            exit;
        }

        $controller->deleteProduct($id);
        echo json_encode(['message' => 'Product deleted successfully']);
        exit;
    }

    http_response_code(400);
    echo json_encode(['error' => 'Unknown action']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Admin operation failed']);
}
