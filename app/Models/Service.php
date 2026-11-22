<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Service
{
    public static function find(int $id): ?array
    {
        return Database::fetch(
            'SELECT s.*, t.business_name, t.id AS tailor_id, t.user_id AS tailor_user_id, t.city
             FROM services s JOIN tailors t ON t.id = s.tailor_id
             WHERE s.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function forTailor(int $tailorId, bool $activeOnly = false): array
    {
        $where = $activeOnly ? ' AND is_active = 1' : '';
        return Database::fetchAll('SELECT * FROM services WHERE tailor_id = ?' . $where . ' ORDER BY category, name', [$tailorId]);
    }

    public static function create(array $data): int
    {
        return Database::insert('services', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('services', $data, 'id = ?', [$id]);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM services WHERE id = ?', [$id]);
    }

    public static function categoriesForTailor(int $tailorId): array
    {
        return Database::fetchAll('SELECT DISTINCT category FROM services WHERE tailor_id = ? AND is_active = 1', [$tailorId]);
    }

    public static function schemeList(?string $json): array
    {
        $decoded = json_decode((string) $json, true);
        return is_array($decoded) ? $decoded : [];
    }
}
