<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/ProductController.php';

header('Content-Type: application/json');

$controller = new ProductController($pdo);

try {
    $products = $controller->index();
    echo json_encode($products);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Unable to retrieve products']);
}
