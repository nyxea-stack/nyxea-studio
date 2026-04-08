<?php
declare(strict_types=1);

namespace App\Model;

use App\Database;
use PDO;

final class User
{
    public ?int $id;
    public string $email;
    public string $passwordHash;
    public string $role;
    public ?string $name;
    public ?string $address;
    public ?string $materialPreferences;

    public function __construct(
        ?int $id,
        string $email,
        string $passwordHash,
        string $role = 'client',
        ?string $name = null,
        ?string $address = null,
        ?string $materialPreferences = null
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
        $this->name = $name;
        $this->address = $address;
        $this->materialPreferences = $materialPreferences;
    }

    private static function pdo(): PDO
    {
        return Database::getConnection();
    }

    public static function findByEmail(string $email): ?self
    {
        $stmt = self::pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new self(
            (int) $row['id'],
            $row['email'],
            $row['password_hash'],
            $row['role'],
            $row['name'] ?? null,
            $row['address'] ?? null,
            $row['material_preferences'] ?? null
        );
    }

    public function save(): void
    {
        if ($this->id === null) {
            $stmt = self::pdo()->prepare(
                'INSERT INTO users (email, password_hash, role, name, address, material_preferences)
                 VALUES (:email, :password_hash, :role, :name, :address, :material_preferences)'
            );
            $stmt->execute([
                'email' => $this->email,
                'password_hash' => $this->passwordHash,
                'role' => $this->role,
                'name' => $this->name,
                'address' => $this->address,
                'material_preferences' => $this->materialPreferences,
            ]);
            $this->id = (int) self::pdo()->lastInsertId();
        } else {
            $stmt = self::pdo()->prepare(
                'UPDATE users
                 SET email = :email,
                     password_hash = :password_hash,
                     role = :role,
                     name = :name,
                     address = :address,
                     material_preferences = :material_preferences
                 WHERE id = :id'
            );
            $stmt->execute([
                'id' => $this->id,
                'email' => $this->email,
                'password_hash' => $this->passwordHash,
                'role' => $this->role,
                'name' => $this->name,
                'address' => $this->address,
                'material_preferences' => $this->materialPreferences,
            ]);
        }
    }
}

