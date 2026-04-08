<?php
declare(strict_types=1);

namespace App\Model;

use App\Database;
use PDO;

final class Material
{
    public ?int $id;
    public string $name;
    public ?string $color;
    public float $pricePerGram;
    public ?float $density;
    public bool $isActive;

    public function __construct(
        ?int $id,
        string $name,
        ?string $color,
        float $pricePerGram,
        ?float $density,
        bool $isActive = true
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->color = $color;
        $this->pricePerGram = $pricePerGram;
        $this->density = $density;
        $this->isActive = $isActive;
    }

    private static function pdo(): PDO
    {
        return Database::getConnection();
    }

    /**
     * Retourne tous les matériaux actifs.
     *
     * @return list<self>
     */
    public static function findAllActive(): array
    {
        $stmt = self::pdo()->query('SELECT * FROM materials WHERE is_active = 1 ORDER BY name ASC');
        $rows = $stmt->fetchAll();

        $materials = [];
        foreach ($rows as $row) {
            $materials[] = new self(
                (int) $row['id'],
                $row['name'],
                $row['color'] ?? null,
                (float) $row['price_per_gram'],
                $row['density'] !== null ? (float) $row['density'] : null,
                (bool) $row['is_active']
            );
        }

        return $materials;
    }

    public static function findById(int $id): ?self
    {
        $stmt = self::pdo()->prepare('SELECT * FROM materials WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new self(
            (int) $row['id'],
            $row['name'],
            $row['color'] ?? null,
            (float) $row['price_per_gram'],
            $row['density'] !== null ? (float) $row['density'] : null,
            (bool) $row['is_active']
        );
    }
}


