<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Notification
{
    public static function forUser(int $userId, int $limit = 30): array
    {
        return Database::fetchAll(
            'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . max(1, min(100, $limit)),
            [$userId]
        );
    }

    public static function unreadCount(int $userId): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0', [$userId]);
    }

    public static function markRead(int $id, int $userId): void
    {
        Database::query('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public static function markAllRead(int $userId): void
    {
        Database::query('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [$userId]);
    }

    public static function create(array $data): int
    {
        return Database::insert('notifications', $data);
    }
}
