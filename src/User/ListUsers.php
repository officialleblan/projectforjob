<?php

use App\Database\Connection;
use App\Middleware\AuthMiddleware;

$userId = AuthMiddleware::authorize();

$pdo = Connection::get();

$stmt = $pdo->query('SELECT id, login FROM users ORDER BY id');

$users = $stmt->fetchAll();

echo json_encode([
    'current_user_id' => $userId,
    'users' => $users
]);
?>