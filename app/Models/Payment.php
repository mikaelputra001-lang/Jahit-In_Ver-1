<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Payment
{
    public static function find(int $id): ?array
    {
        return Database::fetch(
            'SELECT p.*, o.code AS order_code, o.customer_id, o.agreed_price, hv.code AS visit_code, hv.customer_id AS visit_customer_id
             FROM payments p
             LEFT JOIN orders o ON o.id = p.order_id
             LEFT JOIN home_visits hv ON hv.id = p.visit_id
             WHERE p.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function forOrder(int $orderId): array
    {
        return Database::fetchAll('SELECT * FROM payments WHERE order_id = ? ORDER BY created_at ASC', [$orderId]);
    }

    public static function forVisit(int $visitId): array
    {
        return Database::fetchAll('SELECT * FROM payments WHERE visit_id = ? ORDER BY created_at ASC', [$visitId]);
    }

    public static function successfulTotal(int $orderId): int
    {
        return (int) Database::value(
            'SELECT COALESCE(SUM(amount), 0) FROM payments WHERE order_id = ? AND status = "berhasil" AND type IN ("dp","pelunasan")',
            [$orderId]
        );
    }

    public static function create(array $data): int
    {
        return Database::insert('payments', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('payments', $data, 'id = ?', [$id]);
    }

    public static function pendingForOrder(int $orderId, string $type): ?array
    {
        return Database::fetch(
            'SELECT * FROM payments WHERE order_id = ? AND type = ? AND status = "menunggu" ORDER BY created_at DESC LIMIT 1',
            [$orderId, $type]
        );
    }

    public static function pendingForVisit(int $visitId): ?array
    {
        return Database::fetch(
            'SELECT * FROM payments WHERE visit_id = ? AND type = "kunjungan" AND status = "menunggu" ORDER BY created_at DESC LIMIT 1',
            [$visitId]
        );
    }

    public static function allForAdmin(string $status = '', string $search = ''): array
    {
        $sql = 'SELECT p.*, o.code AS order_code, hv.code AS visit_code, u.name AS customer_name
                FROM payments p
                LEFT JOIN orders o ON o.id = p.order_id
                LEFT JOIN home_visits hv ON hv.id = p.visit_id
                LEFT JOIN users u ON u.id = COALESCE(o.customer_id, hv.customer_id)
                WHERE 1 = 1';
        $params = [];
        if ($status !== '') {
            $sql .= ' AND p.status = ?';
            $params[] = $status;
        }
        if ($search !== '') {
            $like = '%' . $search . '%';
            $sql .= ' AND (o.code LIKE ? OR hv.code LIKE ? OR u.name LIKE ? OR p.provider_ref LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        $sql .= ' ORDER BY p.created_at DESC';
        return Database::fetchAll($sql, $params);
    }
}
