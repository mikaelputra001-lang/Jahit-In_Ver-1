<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Portfolio
{
    public static function forTailor(int $tailorId): array
    {
        return Database::fetchAll('SELECT * FROM portfolios WHERE tailor_id = ? ORDER BY created_at DESC', [$tailorId]);
    }

    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM portfolios WHERE id = ? LIMIT 1', [$id]);
    }

    public static function create(array $data): int
    {
        return Database::insert('portfolios', $data);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM portfolios WHERE id = ?', [$id]);
    }
}
