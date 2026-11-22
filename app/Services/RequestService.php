<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Measurement;
use App\Models\Quote;
use App\Models\ServiceRequest;
use App\Models\Tailor;
use RuntimeException;

class RequestService
{
    public static function createQuote(array $request, int $tailorUserId, int $price, int $days, string $notes): void
    {
        $tailor = Tailor::findByUserId($tailorUserId);
        if (!$tailor || !$tailor['is_verified']) {
            throw new RuntimeException('Akun penjahit belum terverifikasi.');
        }
        if ($request['status'] !== 'terbuka') {
            throw new RuntimeException('Permintaan ini sudah ditutup.');
        }
        if ((int) $request['customer_id'] === $tailorUserId) {
            throw new RuntimeException('Anda tidak dapat menawar permintaan sendiri.');
        }
        $existing = Quote::forTailor((int) $request['id'], (int) $tailor['id']);
        if ($existing) {
            throw new RuntimeException('Anda sudah mengirim penawaran untuk permintaan ini.');
        }
        if ($price < 1000) {
            throw new RuntimeException('Harga penawaran minimal Rp1.000.');
        }
        if ($days < 1 || $days > 90) {
            throw new RuntimeException('Estimasi pengerjaan harus antara 1 dan 90 hari.');
        }
        $distance = OrderPolicy::distanceKm(
            (float) $tailor['latitude'],
            (float) $tailor['longitude'],
            (float) ($request['latitude'] ?? 0),
            (float) ($request['longitude'] ?? 0)
        );
        if ($distance !== null && $distance > (float) $tailor['service_radius_km']) {
            throw new RuntimeException('Permintaan ini berada di luar radius layanan Anda (' . $distance . ' km).');
        }

        Quote::create([
            'request_id' => (int) $request['id'],
            'tailor_id' => (int) $tailor['id'],
            'price' => $price,
            'estimated_days' => $days,
            'notes' => trim($notes),
            'status' => 'diajukan',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        NotificationService::send(
            (int) $request['customer_id'],
            'Penawaran baru diterima',
            $tailor['business_name'] . ' mengirim penawaran ' . format_rupiah($price) . ' untuk permintaan "' . $request['title'] . '".',
            '/permintaan/' . $request['id']
        );
    }

    public static function chooseQuote(array $request, array $quote, int $customerId): int
    {
        if ((int) $request['customer_id'] !== $customerId) {
            throw new RuntimeException('Permintaan ini bukan milik Anda.');
        }
        if ($request['status'] !== 'terbuka') {
            throw new RuntimeException('Permintaan ini sudah ditutup.');
        }
        if ((int) $quote['request_id'] !== (int) $request['id'] || $quote['status'] !== 'diajukan') {
            throw new RuntimeException('Penawaran tidak valid.');
        }

        $tailor = Tailor::find((int) $quote['tailor_id']);
        if (!$tailor || !$tailor['is_verified']) {
            throw new RuntimeException('Penjahit belum terverifikasi.');
        }

        $measurement = $request['measurement_id'] ? Measurement::find((int) $request['measurement_id']) : null;
        $snapshot = Measurement::snapshot($measurement);
        $deposit = OrderPolicy::depositAmount((int) $quote['price'], (string) $request['category']);

        $orderId = Database::transaction(function () use ($request, $quote, $tailor, $measurement, $snapshot, $deposit, $customerId): int {
            $orderId = OrderService::orderCode();
            $id = Database::insert('orders', [
                'code' => $orderId,
                'customer_id' => $customerId,
                'tailor_id' => (int) $tailor['id'],
                'service_id' => null,
                'request_id' => (int) $request['id'],
                'quote_id' => (int) $quote['id'],
                'category' => $request['category'],
                'type' => 'antar',
                'fabric_source' => $request['fabric_source'],
                'work_scope' => $request['work_scope'],
                'measurement_id' => $measurement['id'] ?? null,
                'measurements_snapshot' => json_encode($snapshot),
                'notes' => $request['description'],
                'proposed_price' => (int) $quote['price'],
                'proposed_days' => (int) $quote['estimated_days'],
                'proposed_note' => $quote['notes'],
                'agreed_price' => (int) $quote['price'],
                'deposit_amount' => $deposit,
                'status' => 'menunggu_dp',
                'accepted_at' => date('Y-m-d H:i:s'),
                'approved_at' => date('Y-m-d H:i:s'),
                'due_date' => date('Y-m-d', strtotime('+' . (int) $quote['estimated_days'] . ' days')),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            Quote::update((int) $quote['id'], ['status' => 'dipilih']);
            foreach (ServiceRequest::quotes((int) $request['id']) as $other) {
                if ((int) $other['id'] !== (int) $quote['id']) {
                    Quote::update((int) $other['id'], ['status' => 'ditolak']);
                }
            }
            ServiceRequest::update((int) $request['id'], ['status' => 'ditutup']);

            NotificationService::send(
                (int) $tailor['user_id'],
                'Penawaran Anda dipilih',
                'Penawaran untuk "' . $request['title'] . '" dipilih. Pesanan ' . $orderId . ' menunggu pembayaran pelanggan.',
                '/penjahit/pesanan/' . $id
            );
            NotificationService::send(
                $customerId,
                'Penawaran dipilih',
                'Pesanan ' . $orderId . ' dibuat dari penawaran ' . $tailor['business_name'] . '. Silakan lakukan pembayaran awal ' . format_rupiah($deposit) . '.',
                '/pesanan/' . $id
            );
            return $id;
        });

        return $orderId;
    }

    public static function close(array $request, int $customerId): void
    {
        if ((int) $request['customer_id'] !== $customerId) {
            throw new RuntimeException('Permintaan ini bukan milik Anda.');
        }
        if ($request['status'] !== 'terbuka') {
            throw new RuntimeException('Permintaan sudah ditutup.');
        }
        ServiceRequest::update((int) $request['id'], ['status' => 'ditutup']);
        foreach (ServiceRequest::quotes((int) $request['id']) as $quote) {
            if ($quote['status'] === 'diajukan') {
                Quote::update((int) $quote['id'], ['status' => 'ditolak']);
            }
        }
    }
}
