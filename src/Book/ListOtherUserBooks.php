<?php

use App\Middleware\AuthMiddleware;
use App\Service\BookService;
use App\Service\LibraryAccessService;

$currentUserId = AuthMiddleware::authorize();
$ownerId = (int)($_GET['user_id'] ?? 0);

if ($ownerId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid user id']);
    return;
}

$accessService = new LibraryAccessService();

if (!$accessService->hasAccess($ownerId, $currentUserId)) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    return;
}

$bookService = new BookService();
$books = $bookService->getBooksOfUser($ownerId);

echo json_encode([
    'owner_id' => $ownerId,
    'books' => $books
]);
?>