<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Review
{
    public static function forOrder(int $orderId, string $role): ?array
    {
        return Database::fetch(
            'SELECT r.*, u.name AS reviewer_name FROM reviews r JOIN users u ON u.id = r.reviewer_id WHERE r.order_id = ? AND r.reviewer_role = ? LIMIT 1',
            [$orderId, $role]
        );
    }

    public static function forTailor(int $tailorUserId, int $limit = 20): array
    {
        return Database::fetchAll(
            'SELECT r.*, u.name AS reviewer_name, o.code AS order_code, s.name AS service_name
             FROM reviews r
             JOIN users u ON u.id = r.reviewer_id
             JOIN orders o ON o.id = r.order_id
             LEFT JOIN services s ON s.id = o.service_id
             WHERE r.reviewee_id = ? AND r.reviewer_role = "customer"
             ORDER BY r.created_at DESC LIMIT ' . max(1, min(100, $limit)),
            [$tailorUserId]
        );
    }

    public static function stats(int $tailorUserId): array
    {
        return Database::fetch(
            'SELECT COALESCE(AVG(rating), 0) AS rating, COUNT(*) AS review_count FROM reviews WHERE reviewee_id = ? AND reviewer_role = "customer"',
            [$tailorUserId]
        ) ?? ['rating' => 0, 'review_count' => 0];
    }

    public static function create(array $data): int
    {
        return Database::insert('reviews', $data);
    }

    public static function countForOrder(int $orderId): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM reviews WHERE order_id = ?', [$orderId]);
    }
}
