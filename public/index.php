<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../vendor/autoload.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$uri = rtrim($uri, '/');

if ($uri === '' || $uri === '/public') {
    echo json_encode(['status' => 'ok']);
    exit;
}

if ($method === 'POST' && $uri === '/auth/register') {
    require __DIR__ . '/../src/Auth/Register.php';
    exit;
}

if ($method === 'POST' && $uri === '/auth/login') {
    require __DIR__ . '/../src/Auth/Login.php';
    exit;
}

if ($method === 'GET' && $uri === '/users') {
    require __DIR__ . '/../src/User/ListUsers.php';
    exit;
}

if ($method === 'POST' && $uri === '/library/access') {
    require __DIR__ . '/../src/Library/GrantAccess.php';
    exit;
}

if ($method === 'GET' && $uri === '/books') {
    require __DIR__ . '/../src/Book/ListBooks.php';
    exit;
}

if ($method === 'POST' && $uri === '/books') {
    require __DIR__ . '/../src/Book/CreateBook.php';
    exit;
}

if ($method === 'GET' && preg_match('#^/books/(\d+)$#', $uri, $m)) {
    $_GET['id'] = (int)$m[1];
    require __DIR__ . '/../src/Book/OpenBook.php';
    exit;
}

if ($method === 'PUT' && preg_match('#^/books/(\d+)$#', $uri, $m)) {
    $_GET['id'] = (int)$m[1];
    require __DIR__ . '/../src/Book/UpdateBook.php';
    exit;
}

if ($method === 'DELETE' && preg_match('#^/books/(\d+)$#', $uri, $m)) {
    $_GET['id'] = (int)$m[1];
    require __DIR__ . '/../src/Book/DeleteBook.php';
    exit;
}

if ($method === 'POST' && preg_match('#^/books/(\d+)/restore$#', $uri, $m)) {
    $_GET['id'] = (int)$m[1];
    require __DIR__ . '/../src/Book/RestoreBook.php';
    exit;
}

if ($method === 'GET' && preg_match('#^/users/(\d+)/books$#', $uri, $m)) {
    $_GET['user_id'] = (int)$m[1];
    require __DIR__ . '/../src/Book/ListOtherUserBooks.php';
    exit;
}

if ($method === 'GET' && $uri === '/books/search') {
    require __DIR__ . '/../src/Book/SearchBooks.php';
    exit;
}

if ($method === 'POST' && $uri === '/books/save-external') {
    require __DIR__ . '/../src/Book/SaveExternalBook.php';
    exit;
}

http_response_code(404);
echo json_encode([
    'error' => 'Route not found',
    'uri' => $uri
]);
?>