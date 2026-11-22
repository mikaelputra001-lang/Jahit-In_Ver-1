<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Tailor
{
    public static function find(int $id): ?array
    {
        return Database::fetch(
            'SELECT t.*, u.name AS owner_name, u.email, u.phone, u.status AS user_status,
                    (SELECT AVG(r.rating) FROM reviews r WHERE r.reviewee_id = t.user_id AND r.reviewer_role = "customer") AS rating,
                    (SELECT COUNT(*) FROM reviews r WHERE r.reviewee_id = t.user_id AND r.reviewer_role = "customer") AS review_count,
                    (SELECT MIN(s.price_min) FROM services s WHERE s.tailor_id = t.id AND s.is_active = 1) AS min_price,
                    (SELECT MAX(s.price_max) FROM services s WHERE s.tailor_id = t.id AND s.is_active = 1) AS max_price,
                    (SELECT GROUP_CONCAT(DISTINCT s.category) FROM services s WHERE s.tailor_id = t.id AND s.is_active = 1) AS categories
             FROM tailors t
             JOIN users u ON u.id = t.user_id
             WHERE t.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function findByUserId(int $userId): ?array
    {
        $id = Database::value('SELECT id FROM tailors WHERE user_id = ?', [$userId]);
        return $id ? self::find((int) $id) : null;
    }

    public static function create(array $data): int
    {
        return Database::insert('tailors', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('tailors', $data, 'id = ?', [$id]);
    }

    public static function documents(int $tailorId): array
    {
        return Database::fetchAll('SELECT * FROM tailor_documents WHERE tailor_id = ? ORDER BY created_at DESC', [$tailorId]);
    }

    public static function addDocument(array $data): int
    {
        return Database::insert('tailor_documents', $data);
    }

    public static function pending(): array
    {
        return Database::fetchAll(
            'SELECT t.*, u.name AS owner_name, u.email, u.phone
             FROM tailors t JOIN users u ON u.id = t.user_id
             WHERE t.verification_status = "pending"
             ORDER BY t.created_at ASC'
        );
    }

    public static function allWithStats(string $status = ''): array
    {
        $where = $status !== '' ? 'WHERE t.verification_status = ?' : '';
        $params = $status !== '' ? [$status] : [];
        return Database::fetchAll(
            'SELECT t.*, u.name AS owner_name, u.email,
                    (SELECT COUNT(*) FROM services s WHERE s.tailor_id = t.id) AS service_count,
                    (SELECT COUNT(*) FROM orders o WHERE o.tailor_id = t.id) AS order_count
             FROM tailors t JOIN users u ON u.id = t.user_id
             ' . $where . '
             ORDER BY t.created_at DESC',
            $params
        );
    }

    /**
     * Discovery query. Distance filtering/sorting is done after the SQL query
     * because datasets for one-city MVP are small and Haversine is portable.
     */
    public static function search(array $filters): array
    {
        $sql = 'SELECT t.*, u.name AS owner_name,
                       (SELECT AVG(r.rating) FROM reviews r WHERE r.reviewee_id = t.user_id AND r.reviewer_role = "customer") AS rating,
                       (SELECT COUNT(*) FROM reviews r WHERE r.reviewee_id = t.user_id AND r.reviewer_role = "customer") AS review_count,
                       (SELECT MIN(s.price_min) FROM services s WHERE s.tailor_id = t.id AND s.is_active = 1) AS min_price,
                       (SELECT MAX(s.price_max) FROM services s WHERE s.tailor_id = t.id AND s.is_active = 1) AS max_price,
                       (SELECT GROUP_CONCAT(DISTINCT s.category) FROM services s WHERE s.tailor_id = t.id AND s.is_active = 1) AS categories
                FROM tailors t
                JOIN users u ON u.id = t.user_id
                WHERE t.is_verified = 1 AND t.verification_status = "approved" AND u.status = "aktif"
                  AND EXISTS (SELECT 1 FROM services s WHERE s.tailor_id = t.id AND s.is_active = 1)';
        $params = [];

        if (!empty($filters['category'])) {
            $sql .= ' AND EXISTS (SELECT 1 FROM services s2 WHERE s2.tailor_id = t.id AND s2.is_active = 1 AND s2.category = ?)';
            $params[] = $filters['category'];
        }

        if (!empty($filters['q'])) {
            $like = '%' . $filters['q'] . '%';
            $sql .= ' AND (t.business_name LIKE ? OR t.description LIKE ? OR u.name LIKE ? OR t.city LIKE ? OR t.address LIKE ?
                      OR EXISTS (SELECT 1 FROM services s3 WHERE s3.tailor_id = t.id AND s3.is_active = 1 AND s3.name LIKE ?))';
            array_push($params, $like, $like, $like, $like, $like, $like);
        }

        if (!empty($filters['location'])) {
            $like = '%' . $filters['location'] . '%';
            $sql .= ' AND (t.city LIKE ? OR t.address LIKE ?)';
            array_push($params, $like, $like);
        }

        if (!empty($filters['availability']) && in_array($filters['availability'], ['buka', 'penuh', 'tutup'], true)) {
            $sql .= ' AND t.availability = ?';
            $params[] = $filters['availability'];
        }

        if (!empty($filters['mode']) && $filters['mode'] === 'datang') {
            $sql .= ' AND t.visit_mode = 1 AND t.visit_active = 1 AND t.visit_radius_km > 0';
        }

        if (!empty($filters['max_price'])) {
            $sql .= ' AND EXISTS (SELECT 1 FROM services s4 WHERE s4.tailor_id = t.id AND s4.is_active = 1 AND s4.price_min <= ?)';
            $params[] = (int) $filters['max_price'];
        }

        if (!empty($filters['min_rating'])) {
            $sql .= ' AND (SELECT AVG(r2.rating) FROM reviews r2 WHERE r2.reviewee_id = t.user_id AND r2.reviewer_role = "customer") >= ?';
            $params[] = (float) $filters['min_rating'];
        }

        $sql .= ' ORDER BY t.is_verified DESC, t.availability = "buka" DESC, t.created_at DESC';
        $items = Database::fetchAll($sql, $params);

        $lat = isset($filters['latitude']) ? (float) $filters['latitude'] : null;
        $lng = isset($filters['longitude']) ? (float) $filters['longitude'] : null;
        $maxDistance = isset($filters['max_distance']) ? (float) $filters['max_distance'] : null;

        foreach ($items as &$item) {
            $item['distance_km'] = ($lat && $lng)
                ? \App\Services\OrderPolicy::distanceKm($lat, $lng, (float) $item['latitude'], (float) $item['longitude'])
                : null;
        }
        unset($item);

        if (($lat && $lng) && $maxDistance) {
            $items = array_values(array_filter($items, fn($item) => $item['distance_km'] !== null && $item['distance_km'] <= $maxDistance));
        }

        $sort = $filters['sort'] ?? 'recommended';
        usort($items, function (array $a, array $b) use ($sort): int {
            if ($sort === 'rating') {
                return ((float) $b['rating'] <=> (float) $a['rating']) ?: strcmp($a['business_name'], $b['business_name']);
            }
            if ($sort === 'price_low') {
                return ((int) $a['min_price'] <=> (int) $b['min_price']) ?: strcmp($a['business_name'], $b['business_name']);
            }
            if ($sort === 'distance' && $a['distance_km'] !== null && $b['distance_km'] !== null) {
                return $a['distance_km'] <=> $b['distance_km'];
            }
            return strcmp($a['business_name'], $b['business_name']);
        });

        return $items;
    }

    public static function topRated(int $limit = 6): array
    {
        return array_slice(self::search([]), 0, $limit);
    }
}
