<?php

declare(strict_types=1);

namespace App\Service;

use App\Database\Connection;
use PDO;

final class LibraryAccessService
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::get();
    }

    public function hasAccess(int $ownerId, int $guestId): bool
    {
        if ($ownerId === $guestId) {
            return true;
        }

        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM library_access
             WHERE owner_id = :owner AND guest_id = :guest'
        );

        $stmt->execute([
            'owner' => $ownerId,
            'guest' => $guestId
        ]);

        return (bool)$stmt->fetch();
    }
}
?>