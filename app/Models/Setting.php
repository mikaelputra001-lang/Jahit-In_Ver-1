<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Setting
{
    public static function all(): array
    {
        $rows = Database::fetchAll('SELECT `key`, `value` FROM settings ORDER BY `key`');
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['key']] = $row['value'];
        }
        return $settings;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return Database::value('SELECT `value` FROM settings WHERE `key` = ?', [$key]) ?? $default;
    }

    public static function set(string $key, string $value): void
    {
        Database::query(
            'INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)',
            [$key, $value]
        );
    }
}
