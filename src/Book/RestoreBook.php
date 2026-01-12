<?php

use App\Middleware\AuthMiddleware;
use App\Service\BookService;

$userId = AuthMiddleware::authorize();
$bookId = (int)($_GET['id'] ?? 0);

$service = new BookService();

if (!$service->restore($userId, $bookId)) {
    http_response_code(404);
    echo json_encode(['error' => 'Book not found']);
    return;
}

echo json_encode(['message' => 'Book restored']);
?>