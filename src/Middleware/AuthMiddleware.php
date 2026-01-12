<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Database\Connection;

final class AuthMiddleware
{
    public static function authorize(): int
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        if (!str_starts_with($authHeader, 'Bearer ')) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }

        $token = substr($authHeader, 7);

        $pdo = Connection::get();

        $stmt = $pdo->prepare(
            'SELECT user_id FROM auth_tokens
             WHERE token = :token AND expires_at > NOW()'
        );
        $stmt->execute(['token' => $token]);

        $row = $stmt->fetch();

        if (!$row) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid token']);
            exit;
        }

        return (int)$row['user_id'];
    }
}
?>