<?php

declare(strict_types=1);

namespace App\Service;

use App\Database\Connection;
use PDO;

final class BookService
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::get();
    }

    public function getUserBooks(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title FROM books
             WHERE user_id = :uid AND deleted_at IS NULL'
        );
        $stmt->execute(['uid' => $userId]);

        return $stmt->fetchAll();
    }

    public function create(int $userId, string $title, string $content): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO books (user_id, title, content)
             VALUES (:uid, :title, :content)'
        );
        $stmt->execute([
            'uid' => $userId,
            'title' => $title,
            'content' => $content
        ]);
    }

    public function get(int $userId, int $bookId): array|null
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, content FROM books
             WHERE id = :id AND user_id = :uid'
        );
        $stmt->execute([
            'id' => $bookId,
            'uid' => $userId
        ]);

        return $stmt->fetch() ?: null;
    }

    public function update(int $userId, int $bookId, string $title, string $content): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE books
             SET title = :title, content = :content
             WHERE id = :id AND user_id = :uid'
        );

        $stmt->execute([
            'id' => $bookId,
            'uid' => $userId,
            'title' => $title,
            'content' => $content
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $userId, int $bookId): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE books SET deleted_at = NOW()
             WHERE id = :id AND user_id = :uid'
        );

        $stmt->execute([
            'id' => $bookId,
            'uid' => $userId
        ]);

        return $stmt->rowCount() > 0;
    }

    public function restore(int $userId, int $bookId): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE books SET deleted_at = NULL
             WHERE id = :id AND user_id = :uid'
        );

        $stmt->execute([
            'id' => $bookId,
            'uid' => $userId
        ]);

        return $stmt->rowCount() > 0;
    }
    public function getBooksOfUser(int $ownerId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title FROM books
            WHERE user_id = :uid AND deleted_at IS NULL'
        );

        $stmt->execute(['uid' => $ownerId]);
        return $stmt->fetchAll();
    }   
}
?>