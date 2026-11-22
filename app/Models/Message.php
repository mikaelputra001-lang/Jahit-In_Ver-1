<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Message
{
    public static function forOrder(int $orderId, int $afterId = 0): array
    {
        return Database::fetchAll(
            'SELECT m.*, u.name AS sender_name FROM messages m JOIN users u ON u.id = m.sender_id
             WHERE m.order_id = ? AND m.id > ? ORDER BY m.id ASC',
            [$orderId, $afterId]
        );
    }

    public static function create(array $data): int
    {
        return Database::insert('messages', $data);
    }

    public static function markReadFor(int $orderId, int $readerId): void
    {
        Database::query('UPDATE messages SET read_at = NOW() WHERE order_id = ? AND sender_id <> ? AND read_at IS NULL', [$orderId, $readerId]);
    }
}
