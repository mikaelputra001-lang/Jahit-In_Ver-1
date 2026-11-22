<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Quote
{
    public static function find(int $id): ?array
    {
        return Database::fetch(
            'SELECT q.*, t.business_name, t.user_id AS tailor_user_id, sr.customer_id, sr.title AS request_title, sr.status AS request_status
             FROM quotes q JOIN tailors t ON t.id = q.tailor_id JOIN service_requests sr ON sr.id = q.request_id
             WHERE q.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function forTailor(int $requestId, int $tailorId): ?array
    {
        return Database::fetch('SELECT * FROM quotes WHERE request_id = ? AND tailor_id = ? LIMIT 1', [$requestId, $tailorId]);
    }

    public static function create(array $data): int
    {
        return Database::insert('quotes', $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update('quotes', $data, 'id = ?', [$id]);
    }
}
