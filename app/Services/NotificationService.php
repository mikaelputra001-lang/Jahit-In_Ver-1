<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Notification;

class NotificationService
{
    public static function send(int $userId, string $title, string $body, ?string $link = null): void
    {
        if ($userId <= 0) {
            return;
        }
        Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'link' => $link,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function notifyAdmins(string $title, string $body, ?string $link = null): void
    {
        $admins = Database::fetchAll('SELECT id FROM users WHERE role = "admin" AND status = "aktif"');
        foreach ($admins as $admin) {
            self::send((int) $admin['id'], $title, $body, $link);
        }
    }
}
