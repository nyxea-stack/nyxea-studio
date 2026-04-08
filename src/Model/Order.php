<?php
declare(strict_types=1);

namespace App\Model;

use App\Database;
use PDO;

final class Order
{
    public ?int $id;
    public int $userId;
    public int $projectId;
    public string $status;
    public ?float $totalPrice;

    public function __construct(
        ?int $id,
        int $userId,
        int $projectId,
        string $status = 'pending',
        ?float $totalPrice = null
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->projectId = $projectId;
        $this->status = $status;
        $this->totalPrice = $totalPrice;
    }

    private static function pdo(): PDO
    {
        return Database::getConnection();
    }

    /**
     * Retourne toutes les commandes avec leur statut.
     *
     * @return list<self>
     */
    public static function findAll(): array
    {
        $stmt = self::pdo()->query('SELECT * FROM orders ORDER BY created_at DESC');
        $rows = $stmt->fetchAll();

        $orders = [];
        foreach ($rows as $row) {
            $orders[] = new self(
                (int) $row['id'],
                (int) $row['user_id'],
                (int) $row['project_id'],
                $row['status'],
                $row['total_price'] !== null ? (float) $row['total_price'] : null
            );
        }

        return $orders;
    }
}

