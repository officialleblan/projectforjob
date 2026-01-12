<?php

use App\Database\Connection;
use App\Middleware\AuthMiddleware;

$ownerId = AuthMiddleware::authorize();

$data = json_decode(file_get_contents('php://input'), true);
$guestId = $data['user_id'] ?? null;

if (!$guestId) {
    http_response_code(422);
    echo json_encode(['error' => 'user_id required']);
    return;
}

$pdo = Connection::get();

// Проверка существования пользователя
$stmt = $pdo->prepare('SELECT id FROM users WHERE id = :id');
$stmt->execute(['id' => $guestId]);

if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(['error' => 'User not found']);
    return;
}

// Запись доступа
$stmt = $pdo->prepare(
    'INSERT IGNORE INTO library_access (owner_id, guest_id)
     VALUES (:owner, :guest)'
);

$stmt->execute([
    'owner' => $ownerId,
    'guest' => $guestId
]);

echo json_encode(['message' => 'Access granted']);
?>