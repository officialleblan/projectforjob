<?php

use App\Middleware\AuthMiddleware;
use App\Service\BookService;

$userId = AuthMiddleware::authorize();
$data = json_decode(file_get_contents('php://input'), true);

$title = $data['title'] ?? null;
$content = $data['content'] ?? null;

if (!$title || !$content) {
    http_response_code(422);
    echo json_encode(['error' => 'Title and content required']);
    return;
}

$service = new BookService();
$service->create($userId, $title, $content);

echo json_encode(['message' => 'External book saved']);
?>