<?php

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    return;
}

$email = $data['email'] ?? null;
$password = $data['password'] ?? null;

if (!$email || !$password) {
    http_response_code(422);
    echo json_encode(['error' => 'Email and password required']);
    return;
}

// Временно — без БД
echo json_encode([
    'message' => 'User registered (stub)',
    'email' => $email
]);
?>