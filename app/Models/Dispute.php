<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Dispute
{
    public static function find(int $id): ?array
    {
        return Database::fetch(
            'SELECT d.*, o.code AS order_code, o.status AS order_status, o.agreed_price, o.customer_id, o.tailor_id,
                    u.name AS opener_name, t.business_name, tu.name AS tailor_name,
                    (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.order_id = o.id AND p.status = "berhasil") AS paid_total
             FROM disputes d
             JOIN orders o ON o.id = d.order_id
             JOIN users u ON u.id = d.opened_by
             JOIN tailors t ON t.id = o.tailor_id
             JOIN users tu ON tu.id = t.user_id
             WHERE d.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function forOrder(int $orderId): ?array
    {
        return Database::fetch('SELECT * FROM disputes WHERE order_id = ? ORDER BY created_at DESC LIMIT 1', [$orderId]);
    }

    public static function all(string $status = ''): array
    {
        $where = $status !== '' ? 'WHERE d.status = ?' : '';
        $params = $status !== '' ? [$status] : [];
        return Database::fetchAll(
            'SELECT d.*, o.code AS order_code, u.name AS opener_name, t.business_name
             FROM disputes d
             JOIN orders o ON o.id = d.order_id
             JOIN users u ON u.id = d.opened_by
             JOIN tailors t ON t.id = o.tailor_id
             ' . $where . '
             ORDER BY FIELD(d.status, "terbuka", "diproses", "selesai"), d.created_at DESC',
            $params
        );
    }

    public static function create(array $data): int
    {
        return Database::insert('disputes', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('disputes', $data, 'id = ?', [$id]);
    }

    public static function openCount(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM disputes WHERE status IN ("terbuka","diproses")');
    }
}
