<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE id = ? LIMIT 1', [$id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE email = ? LIMIT 1', [mb_strtolower($email)]);
    }

    public static function create(array $data): int
    {
        return Database::insert('users', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('users', $data, 'id = ?', [$id]);
    }

    public static function countByRole(string $role): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM users WHERE role = ?', [$role]);
    }
}
