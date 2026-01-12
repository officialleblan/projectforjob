<?php

use App\Database\Connection;
use App\Auth\TokenGenerator;

$data = json_decode(file_get_contents('php://input'), true);

$login = $data['login'] ?? null;
$password = $data['password'] ?? null;

if (!$login || !$password) {
    http_response_code(422);
    echo json_encode(['error' => 'Login and password required']);
    return;
}

$pdo = Connection::get();

$stmt = $pdo->prepare(
    'SELECT id, password_hash FROM users WHERE login = :login'
);
$stmt->execute(['login' => $login]);

$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid credentials']);
    return;
}

$token = TokenGenerator::generate();
$expiresAt = date('Y-m-d H:i:s', time() + 86400); // 24 часа

$stmt = $pdo->prepare(
    'INSERT INTO auth_tokens (user_id, token, expires_at)
     VALUES (:user_id, :token, :expires_at)'
);

$stmt->execute([
    'user_id' => $user['id'],
    'token' => $token,
    'expires_at' => $expiresAt
]);

echo json_encode([
    'token' => $token,
    'expires_at' => $expiresAt
]);
?>