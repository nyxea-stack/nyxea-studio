<?php
declare(strict_types=1);

namespace App\Model;

use App\Database;
use PDO;

final class File
{
    public ?int $id;
    public int $projectId;
    public string $path;
    public string $originalName;
    public string $format;
    public string $kind;
    public ?int $sizeBytes;

    public function __construct(
        ?int $id,
        int $projectId,
        string $path,
        string $originalName,
        string $format,
        string $kind = 'model',
        ?int $sizeBytes = null
    ) {
        $this->id = $id;
        $this->projectId = $projectId;
        $this->path = $path;
        $this->originalName = $originalName;
        $this->format = $format;
        $this->kind = $kind;
        $this->sizeBytes = $sizeBytes;
    }

    private static function pdo(): PDO
    {
        return Database::getConnection();
    }

    /**
     * Retourne les fichiers d’un projet.
     *
     * @return list<self>
     */
    public static function findByProjectId(int $projectId): array
    {
        $stmt = self::pdo()->prepare('SELECT * FROM files WHERE project_id = :project_id ORDER BY created_at ASC');
        $stmt->execute(['project_id' => $projectId]);
        $rows = $stmt->fetchAll();

        $files = [];
        foreach ($rows as $row) {
            $files[] = new self(
                (int) $row['id'],
                (int) $row['project_id'],
                $row['path'],
                $row['original_name'],
                $row['format'],
                $row['kind'],
                $row['size_bytes'] !== null ? (int) $row['size_bytes'] : null
            );
        }

        return $files;
    }

    public function save(): void
    {
        if ($this->id === null) {
            $stmt = self::pdo()->prepare(
                'INSERT INTO files (project_id, path, original_name, format, kind, size_bytes)
                 VALUES (:project_id, :path, :original_name, :format, :kind, :size_bytes)'
            );
            $stmt->execute([
                'project_id' => $this->projectId,
                'path' => $this->path,
                'original_name' => $this->originalName,
                'format' => $this->format,
                'kind' => $this->kind,
                'size_bytes' => $this->sizeBytes,
            ]);
            $this->id = (int) self::pdo()->lastInsertId();
        }
        // Pas besoin de UPDATE pour l'instant pour les fichiers
    }
}


