<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Order
{
    public static function find(int $id): ?array
    {
        return Database::fetch(
            'SELECT o.*,
                    c.name AS customer_name, c.email AS customer_email, c.phone AS customer_phone,
                    cp.address AS customer_address, cp.city AS customer_city,
                    cp.latitude AS customer_latitude, cp.longitude AS customer_longitude,
                    t.business_name, t.user_id AS tailor_user_id, t.address AS tailor_address,
                    t.city AS tailor_city, t.latitude AS tailor_latitude, t.longitude AS tailor_longitude,
                    t.visit_mode, t.visit_active,
                    tu.name AS tailor_name, tu.email AS tailor_email, tu.phone AS tailor_phone,
                    s.name AS service_name, s.category AS service_category, s.estimated_days,
                    (SELECT COALESCE(SUM(p.amount), 0) FROM payments p WHERE p.order_id = o.id AND p.status = "berhasil" AND p.type IN ("dp","pelunasan")) AS paid_total,
                    (SELECT COALESCE(SUM(p2.amount), 0) FROM payments p2 WHERE p2.order_id = o.id AND p2.status = "berhasil" AND p2.type = "dp") AS deposit_paid,
                    (SELECT MAX(op.stage) FROM order_progress op WHERE op.order_id = o.id) AS latest_stage,
                    (SELECT MAX(op2.created_at) FROM order_progress op2 WHERE op2.order_id = o.id) AS latest_progress_at,
                    (SELECT d.id FROM disputes d WHERE d.order_id = o.id ORDER BY d.created_at DESC LIMIT 1) AS dispute_id
             FROM orders o
             JOIN users c ON c.id = o.customer_id
             LEFT JOIN customer_profiles cp ON cp.user_id = o.customer_id
             JOIN tailors t ON t.id = o.tailor_id
             JOIN users tu ON tu.id = t.user_id
             LEFT JOIN services s ON s.id = o.service_id
             WHERE o.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function findDetailed(int $id): ?array
    {
        $order = self::find($id);
        if (!$order) {
            return null;
        }
        $order['payments'] = Payment::forOrder($id);
        $order['progress'] = Progress::forOrder($id);
        $order['messages'] = Message::forOrder($id);
        $order['customer_review'] = Review::forOrder($id, 'customer');
        $order['tailor_review'] = Review::forOrder($id, 'tailor');
        $order['dispute'] = $order['dispute_id'] ? Dispute::find((int) $order['dispute_id']) : null;
        $order['revision'] = Database::fetch('SELECT * FROM order_revisions WHERE order_id = ? ORDER BY created_at DESC LIMIT 1', [$id]);
        $order['measurements'] = json_decode((string) ($order['measurements_snapshot'] ?? '{}'), true) ?: [];
        return $order;
    }

    public static function forCustomer(int $customerId): array
    {
        return Database::fetchAll(
            'SELECT o.*, t.business_name, s.name AS service_name,
                    (SELECT COALESCE(SUM(p.amount), 0) FROM payments p WHERE p.order_id = o.id AND p.status = "berhasil" AND p.type IN ("dp","pelunasan")) AS paid_total,
                    (SELECT MAX(op.stage) FROM order_progress op WHERE op.order_id = o.id) AS latest_stage
             FROM orders o
             JOIN tailors t ON t.id = o.tailor_id
             LEFT JOIN services s ON s.id = o.service_id
             WHERE o.customer_id = ?
             ORDER BY FIELD(o.status, "menunggu_persetujuan", "menunggu_dp", "dikerjakan", "siap", "menunggu_konfirmasi", "sengketa", "selesai", "ditolak", "dibatalkan"), o.updated_at DESC',
            [$customerId]
        );
    }

    public static function forTailor(int $tailorId): array
    {
        return Database::fetchAll(
            'SELECT o.*, u.name AS customer_name, s.name AS service_name,
                    (SELECT COALESCE(SUM(p.amount), 0) FROM payments p WHERE p.order_id = o.id AND p.status = "berhasil" AND p.type IN ("dp","pelunasan")) AS paid_total,
                    (SELECT MAX(op.stage) FROM order_progress op WHERE op.order_id = o.id) AS latest_stage
             FROM orders o
             JOIN users u ON u.id = o.customer_id
             LEFT JOIN services s ON s.id = o.service_id
             WHERE o.tailor_id = ?
             ORDER BY FIELD(o.status, "menunggu_konfirmasi", "menunggu_persetujuan", "menunggu_dp", "dikerjakan", "siap", "sengketa", "selesai", "ditolak", "dibatalkan"), o.updated_at DESC',
            [$tailorId]
        );
    }

    public static function create(array $data): int
    {
        return Database::insert('orders', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('orders', $data, 'id = ?', [$id]);
    }

    public static function stageIndex(?string $stage): int
    {
        $index = array_search($stage, ['diukur', 'dipotong', 'dijahit', 'finishing', 'siap'], true);
        return $index === false ? -1 : (int) $index;
    }

    public static function isParticipant(array $order, int $userId, string $role): bool
    {
        if ($role === 'admin') {
            return true;
        }
        if ($role === 'customer') {
            return (int) $order['customer_id'] === $userId;
        }
        if ($role === 'tailor') {
            return (int) $order['tailor_user_id'] === $userId;
        }
        return false;
    }

    public static function activeCountForCustomer(int $customerId): int
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM orders WHERE customer_id = ? AND status IN ("menunggu_konfirmasi","menunggu_persetujuan","menunggu_dp","dikerjakan","siap")',
            [$customerId]
        );
    }

    public static function activeCountForTailor(int $tailorId): int
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM orders WHERE tailor_id = ? AND status IN ("menunggu_konfirmasi","menunggu_persetujuan","menunggu_dp","dikerjakan","siap")',
            [$tailorId]
        );
    }

    public static function allForAdmin(string $status = '', string $search = ''): array
    {
        $sql = 'SELECT o.*, u.name AS customer_name, t.business_name,
                       (SELECT COALESCE(SUM(p.amount), 0) FROM payments p WHERE p.order_id = o.id AND p.status = "berhasil") AS paid_total
                FROM orders o
                JOIN users u ON u.id = o.customer_id
                JOIN tailors t ON t.id = o.tailor_id
                WHERE 1 = 1';
        $params = [];
        if ($status !== '') {
            $sql .= ' AND o.status = ?';
            $params[] = $status;
        }
        if ($search !== '') {
            $sql .= ' AND (o.code LIKE ? OR u.name LIKE ? OR t.business_name LIKE ?)';
            $like = '%' . $search . '%';
            array_push($params, $like, $like, $like);
        }
        $sql .= ' ORDER BY o.created_at DESC';
        return Database::fetchAll($sql, $params);
    }
}
