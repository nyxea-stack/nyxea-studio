<?php
declare(strict_types=1);

namespace App\Model;

use App\Database;
use PDO;

final class Project
{
    public ?int $id;
    public int $userId;
    public ?int $materialId;
    public string $title;
    public ?string $description;
    public string $sourceType;
    public string $status;
    public ?int $estimatedTimeMin;
    public ?float $estimatedCost;

    public function __construct(
        ?int $id,
        int $userId,
        ?int $materialId,
        string $title,
        ?string $description,
        string $sourceType = 'upload',
        string $status = 'draft',
        ?int $estimatedTimeMin = null,
        ?float $estimatedCost = null
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->materialId = $materialId;
        $this->title = $title;
        $this->description = $description;
        $this->sourceType = $sourceType;
        $this->status = $status;
        $this->estimatedTimeMin = $estimatedTimeMin;
        $this->estimatedCost = $estimatedCost;
    }

    private static function pdo(): PDO
    {
        return Database::getConnection();
    }

    /**
     * Retourne tous les projets d’un utilisateur.
     *
     * @return list<self>
     */
    public static function findByUserId(int $userId): array
    {
        $stmt = self::pdo()->prepare('SELECT * FROM projects WHERE user_id = :user_id ORDER BY created_at DESC');
        $stmt->execute(['user_id' => $userId]);
        $rows = $stmt->fetchAll();

        $projects = [];
        foreach ($rows as $row) {
            $projects[] = new self(
                (int) $row['id'],
                (int) $row['user_id'],
                $row['material_id'] !== null ? (int) $row['material_id'] : null,
                $row['title'],
                $row['description'] ?? null,
                $row['source_type'],
                $row['status'],
                $row['estimated_time_min'] !== null ? (int) $row['estimated_time_min'] : null,
                $row['estimated_cost'] !== null ? (float) $row['estimated_cost'] : null
            );
        }

        return $projects;
    }

    public function save(): void
    {
        if ($this->id === null) {
            $stmt = self::pdo()->prepare(
                'INSERT INTO projects (user_id, material_id, title, description, source_type, status, estimated_time_min, estimated_cost)
                 VALUES (:user_id, :material_id, :title, :description, :source_type, :status, :estimated_time_min, :estimated_cost)'
            );
            $stmt->execute([
                'user_id' => $this->userId,
                'material_id' => $this->materialId,
                'title' => $this->title,
                'description' => $this->description,
                'source_type' => $this->sourceType,
                'status' => $this->status,
                'estimated_time_min' => $this->estimatedTimeMin,
                'estimated_cost' => $this->estimatedCost,
            ]);
            $this->id = (int) self::pdo()->lastInsertId();
        } else {
            $stmt = self::pdo()->prepare(
                'UPDATE projects
                 SET user_id = :user_id,
                     material_id = :material_id,
                     title = :title,
                     description = :description,
                     source_type = :source_type,
                     status = :status,
                     estimated_time_min = :estimated_time_min,
                     estimated_cost = :estimated_cost
                 WHERE id = :id'
            );
            $stmt->execute([
                'id' => $this->id,
                'user_id' => $this->userId,
                'material_id' => $this->materialId,
                'title' => $this->title,
                'description' => $this->description,
                'source_type' => $this->sourceType,
                'status' => $this->status,
                'estimated_time_min' => $this->estimatedTimeMin,
                'estimated_cost' => $this->estimatedCost,
            ]);
        }
    }
}


