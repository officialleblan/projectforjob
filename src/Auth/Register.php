<?php

use App\Database\Connection;

$data = json_decode(file_get_contents('php://input'), true);

$login = $data['login'] ?? null;
$password = $data['password'] ?? null;

if (!$login || !$password) {
    http_response_code(422);
    echo json_encode(['error' => 'Login and password required']);
    return;
}

$pdo = Connection::get();

// Проверка на существование логина
$stmt = $pdo->prepare('SELECT id FROM users WHERE login = :login');
$stmt->execute(['login' => $login]);

if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['error' => 'User already exists']);
    return;
}

$passwordHash = password_hash($password, PASSWORD_BCRYPT);

// Создание пользователя
$stmt = $pdo->prepare(
    'INSERT INTO users (login, password_hash) VALUES (:login, :password)'
);
$stmt->execute([
    'login' => $login,
    'password' => $passwordHash
]);

echo json_encode([
    'message' => 'User registered successfully'
]);
?>