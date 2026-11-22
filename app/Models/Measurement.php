<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Measurement
{
    public static function forCustomer(int $customerId): array
    {
        return Database::fetchAll('SELECT * FROM measurements WHERE customer_id = ? ORDER BY updated_at DESC', [$customerId]);
    }

    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM measurements WHERE id = ? LIMIT 1', [$id]);
    }

    public static function create(array $data): int
    {
        return Database::insert('measurements', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('measurements', $data, 'id = ?', [$id]);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM measurements WHERE id = ?', [$id]);
    }

    public static function snapshot(?array $measurement): array
    {
        if (!$measurement) {
            return [];
        }
        return [
            'chest' => $measurement['chest'],
            'waist' => $measurement['waist'],
            'hips' => $measurement['hips'],
            'shoulder' => $measurement['shoulder'],
            'sleeve_length' => $measurement['sleeve_length'],
            'garment_length' => $measurement['garment_length'],
            'notes' => $measurement['notes'],
        ];
    }
}
