<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Убираем возможный слеш в конце
$uri = rtrim($uri, '/');

if ($uri === '') {
    echo json_encode(['status' => 'ok']);
    exit;
}

/**
 * РОУТИНГ
 */
if ($method === 'POST' && $uri === '/auth/register') {
    require __DIR__ . '/../src/Auth/Register.php';
    exit;
}

http_response_code(404);
echo json_encode([
    'error' => 'Route not found',
    'uri' => $uri
]);
?>