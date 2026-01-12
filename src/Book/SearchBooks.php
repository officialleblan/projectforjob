<?php

use App\Middleware\AuthMiddleware;
use App\Service\ExternalBookSearchService;

AuthMiddleware::authorize();

$query = $_GET['q'] ?? null;

if (!$query) {
    http_response_code(422);
    echo json_encode(['error' => 'Search query required']);
    return;
}

$service = new ExternalBookSearchService();

echo json_encode([
    'google' => $service->searchGoogle($query),
    'mif' => $service->searchMif($query)
]);
?>