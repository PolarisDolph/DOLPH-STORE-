<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/CategoryController.php';

header('Content-Type: application/json');

$controller = new CategoryController($pdo);

try {
    echo json_encode($controller->index());
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Unable to retrieve categories']);
}
