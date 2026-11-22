<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Progress
{
    public static function forOrder(int $orderId): array
    {
        return Database::fetchAll(
            'SELECT op.*, u.name AS creator_name FROM order_progress op JOIN users u ON u.id = op.created_by WHERE op.order_id = ? ORDER BY op.created_at ASC, op.id ASC',
            [$orderId]
        );
    }

    public static function create(array $data): int
    {
        return Database::insert('order_progress', $data);
    }

    public static function latest(int $orderId): ?array
    {
        return Database::fetch('SELECT * FROM order_progress WHERE order_id = ? ORDER BY created_at DESC, id DESC LIMIT 1', [$orderId]);
    }
}
