<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class HomeVisit
{
    public static function find(int $id): ?array
    {
        return Database::fetch(
            'SELECT hv.*, c.name AS customer_name, c.email AS customer_email, c.phone AS customer_phone,
                    t.business_name, t.user_id AS tailor_user_id, t.address AS tailor_address,
                    t.city AS tailor_city, t.latitude AS tailor_latitude, t.longitude AS tailor_longitude,
                    tu.name AS tailor_name, tu.email AS tailor_email, tu.phone AS tailor_phone,
                    (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.visit_id = hv.id AND p.status = "berhasil") AS paid_total
             FROM home_visits hv
             JOIN users c ON c.id = hv.customer_id
             JOIN tailors t ON t.id = hv.tailor_id
             JOIN users tu ON tu.id = t.user_id
             WHERE hv.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function findDetailed(int $id): ?array
    {
        $visit = self::find($id);
        if (!$visit) {
            return null;
        }
        $visit['payments'] = Payment::forVisit($id);
        return $visit;
    }

    public static function forCustomer(int $customerId): array
    {
        return Database::fetchAll(
            'SELECT hv.*, t.business_name, t.user_id AS tailor_user_id,
                    (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.visit_id = hv.id AND p.status = "berhasil") AS paid_total
             FROM home_visits hv JOIN tailors t ON t.id = hv.tailor_id
             WHERE hv.customer_id = ? ORDER BY hv.created_at DESC',
            [$customerId]
        );
    }

    public static function forTailor(int $tailorId): array
    {
        return Database::fetchAll(
            'SELECT hv.*, u.name AS customer_name,
                    (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.visit_id = hv.id AND p.status = "berhasil") AS paid_total
             FROM home_visits hv JOIN users u ON u.id = hv.customer_id
             WHERE hv.tailor_id = ? ORDER BY hv.created_at DESC',
            [$tailorId]
        );
    }

    public static function create(array $data): int
    {
        return Database::insert('home_visits', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('home_visits', $data, 'id = ?', [$id]);
    }

    public static function totalAmount(array $visit): int
    {
        return (int) $visit['visit_fee'] + (int) ($visit['final_service_fee'] ?? 0);
    }

    public static function activeCountForCustomer(int $customerId): int
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM home_visits WHERE customer_id = ? AND status IN ("mencari","diterima","dalam_perjalanan","tiba","dikerjakan","menunggu_pembayaran")',
            [$customerId]
        );
    }
}
