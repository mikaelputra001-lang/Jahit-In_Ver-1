<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class ServiceRequest
{
    public static function find(int $id): ?array
    {
        return Database::fetch(
            'SELECT sr.*, u.name AS customer_name, u.email AS customer_email,
                    m.label AS measurement_label
             FROM service_requests sr
             JOIN users u ON u.id = sr.customer_id
             LEFT JOIN measurements m ON m.id = sr.measurement_id
             WHERE sr.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function forCustomer(int $customerId): array
    {
        return Database::fetchAll(
            'SELECT sr.*, (SELECT COUNT(*) FROM quotes q WHERE q.request_id = sr.id) AS quote_count
             FROM service_requests sr WHERE sr.customer_id = ? ORDER BY sr.created_at DESC',
            [$customerId]
        );
    }

    public static function open(int $limit = 50): array
    {
        return Database::fetchAll(
            'SELECT sr.*, u.name AS customer_name,
                    (SELECT COUNT(*) FROM quotes q WHERE q.request_id = sr.id) AS quote_count
             FROM service_requests sr JOIN users u ON u.id = sr.customer_id
             WHERE sr.status = "terbuka"
             ORDER BY sr.created_at DESC LIMIT ' . max(1, min(100, $limit))
        );
    }

    public static function create(array $data): int
    {
        return Database::insert('service_requests', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('service_requests', $data, 'id = ?', [$id]);
    }

    public static function quotes(int $requestId): array
    {
        return Database::fetchAll(
            'SELECT q.*, t.business_name, t.city, t.is_verified, t.availability, t.latitude, t.longitude,
                    t.service_radius_km, t.user_id AS tailor_user_id,
                    (SELECT AVG(r.rating) FROM reviews r WHERE r.reviewee_id = t.user_id AND r.reviewer_role = "customer") AS rating,
                    (SELECT COUNT(*) FROM reviews r WHERE r.reviewee_id = t.user_id AND r.reviewer_role = "customer") AS review_count
             FROM quotes q JOIN tailors t ON t.id = q.tailor_id
             WHERE q.request_id = ?
             ORDER BY q.status = "dipilih" DESC, q.price ASC, q.created_at ASC',
            [$requestId]
        );
    }

    public static function forTailorNearby(int $tailorId): array
    {
        $tailor = Tailor::find($tailorId);
        $requests = self::open(100);
        if (!$tailor) {
            return [];
        }
        $lat = (float) ($tailor['latitude'] ?? 0);
        $lng = (float) ($tailor['longitude'] ?? 0);
        $radius = (float) ($tailor['service_radius_km'] ?? 0);

        foreach ($requests as &$request) {
            $request['distance_km'] = \App\Services\OrderPolicy::distanceKm($lat, $lng, (float) ($request['latitude'] ?? 0), (float) ($request['longitude'] ?? 0));
            $request['quote'] = Quote::forTailor((int) $request['id'], $tailorId);
        }
        unset($request);

        return array_values(array_filter($requests, function (array $request) use ($radius): bool {
            return $request['distance_km'] === null || $request['distance_km'] <= $radius;
        }));
    }

    public static function countOpen(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM service_requests WHERE status = "terbuka"');
    }
}
