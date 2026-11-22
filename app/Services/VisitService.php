<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\HomeVisit;
use App\Models\Service;
use App\Models\Tailor;
use RuntimeException;

class VisitService
{
    public static function estimate(array $tailor, ?float $lat, ?float $lng): array
    {
        if (!$tailor['visit_mode'] || !$tailor['visit_active']) {
            throw new RuntimeException('Penjahit ini tidak menerima kunjungan saat ini.');
        }
        $distance = OrderPolicy::distanceKm($lat, $lng, (float) $tailor['latitude'], (float) $tailor['longitude']);
        if ($distance !== null && $distance > (float) $tailor['visit_radius_km']) {
            throw new RuntimeException('Lokasi berada di luar radius kunjungan penjahit (' . $distance . ' km).');
        }
        $services = Service::forTailor((int) $tailor['id'], true);
        $min = $services ? min(array_column($services, 'price_min')) : null;
        $max = $services ? max(array_column($services, 'price_max')) : null;
        return [
            'distance_km' => $distance,
            'visit_fee' => OrderPolicy::visitFee($distance ?? 0),
            'service_min' => $min,
            'service_max' => $max,
        ];
    }

    public static function create(int $customerId, int $tailorId, array $data): int
    {
        $tailor = Tailor::find($tailorId);
        if (!$tailor || !$tailor['is_verified']) {
            throw new RuntimeException('Penjahit tidak ditemukan atau belum terverifikasi.');
        }
        $purpose = $data['purpose'] ?? '';
        if (!in_array($purpose, ['ukur_badan', 'ambil_pakaian', 'permak_di_tempat'], true)) {
            throw new RuntimeException('Keperluan kunjungan tidak valid.');
        }
        $address = trim((string) ($data['address'] ?? ''));
        if ($address === '') {
            throw new RuntimeException('Alamat kunjungan wajib diisi.');
        }
        $schedule = strtotime((string) ($data['schedule_at'] ?? ''));
        if (!$schedule || $schedule < time() + 1800) {
            throw new RuntimeException('Jadwal kunjungan minimal 30 menit dari sekarang.');
        }
        $lat = isset($data['latitude']) && $data['latitude'] !== '' ? (float) $data['latitude'] : null;
        $lng = isset($data['longitude']) && $data['longitude'] !== '' ? (float) $data['longitude'] : null;
        $estimate = self::estimate($tailor, $lat, $lng);
        $code = 'KJ-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        $id = HomeVisit::create([
            'code' => $code,
            'customer_id' => $customerId,
            'tailor_id' => $tailorId,
            'purpose' => $purpose,
            'address' => $address,
            'latitude' => $lat,
            'longitude' => $lng,
            'schedule_at' => date('Y-m-d H:i:s', $schedule),
            'distance_km' => $estimate['distance_km'],
            'visit_fee' => $estimate['visit_fee'],
            'service_estimate_min' => $estimate['service_min'],
            'service_estimate_max' => $estimate['service_max'],
            'arrival_code' => OrderPolicy::arrivalCode(),
            'status' => 'mencari',
            'notes' => trim((string) ($data['notes'] ?? '')),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        NotificationService::send(
            (int) $tailor['user_id'],
            'Permintaan kunjungan baru',
            'Ada permintaan ' . \App\Support\Status::visitPurpose($purpose) . ' di ' . $tailor['city'] . '. Tinjau jadwal dan lokasi.',
            '/penjahit/kunjungan/' . $id
        );

        return $id;
    }

    public static function accept(array $visit, int $tailorUserId): void
    {
        self::owner($visit, $tailorUserId);
        if ($visit['status'] !== 'mencari') {
            throw new RuntimeException('Permintaan kunjungan tidak dapat diterima pada tahap ini.');
        }
        HomeVisit::update((int) $visit['id'], [
            'status' => 'diterima',
            'accepted_at' => date('Y-m-d H:i:s'),
        ]);
        NotificationService::send(
            (int) $visit['customer_id'],
            'Kunjungan diterima',
            $visit['business_name'] . ' menerima jadwal kunjungan Anda. Kode kedatangan tersedia di detail kunjungan.',
            '/kunjungan/' . $visit['id']
        );
    }

    public static function reject(array $visit, int $tailorUserId): void
    {
        self::owner($visit, $tailorUserId);
        if (!in_array($visit['status'], ['mencari', 'diterima'], true)) {
            throw new RuntimeException('Kunjungan tidak dapat ditolak pada tahap ini.');
        }
        HomeVisit::update((int) $visit['id'], ['status' => 'ditolak']);
        NotificationService::send(
            (int) $visit['customer_id'],
            'Kunjungan tidak dapat diterima',
            $visit['business_name'] . ' menolak permintaan kunjungan. Silakan pilih penjahit lain atau jadwal berbeda.',
            '/kunjungan/' . $visit['id']
        );
    }

    public static function updateStatus(array $visit, int $tailorUserId, string $status, ?string $arrivalCode = null, ?int $finalServiceFee = null, ?string $notes = null): void
    {
        self::owner($visit, $tailorUserId);
        $allowed = [
            'diterima' => ['dalam_perjalanan'],
            'dalam_perjalanan' => ['tiba'],
            'tiba' => ['dikerjakan'],
            'dikerjakan' => ['menunggu_pembayaran'],
        ];
        if (!isset($allowed[$visit['status']]) || !in_array($status, $allowed[$visit['status']], true)) {
            throw new RuntimeException('Perubahan status kunjungan tidak valid.');
        }

        $update = ['status' => $status];
        if ($status === 'tiba') {
            $code = preg_replace('/\D/', '', (string) $arrivalCode);
            if (!$code || !hash_equals((string) $visit['arrival_code'], $code)) {
                throw new RuntimeException('Kode kedatangan salah. Minta pelanggan membacakan kode yang benar.');
            }
        }
        if ($status === 'menunggu_pembayaran') {
            if (!$finalServiceFee || $finalServiceFee < 1000) {
                throw new RuntimeException('Biaya layanan final wajib diisi minimal Rp1.000.');
            }
            $update['final_service_fee'] = $finalServiceFee;
            $update['completed_at'] = date('Y-m-d H:i:s');
            NotificationService::send(
                (int) $visit['customer_id'],
                'Kunjungan selesai, menunggu pembayaran',
                'Biaya layanan final ' . format_rupiah($finalServiceFee) . ' ditambahkan. Total pembayaran ' . format_rupiah(HomeVisit::totalAmount(array_merge($visit, $update))) . '.',
                '/kunjungan/' . $visit['id']
            );
        }
        if ($notes !== null && trim($notes) !== '') {
            $update['notes'] = trim($notes);
        }
        HomeVisit::update((int) $visit['id'], $update);

        if ($status !== 'menunggu_pembayaran') {
            NotificationService::send(
                (int) $visit['customer_id'],
                'Status kunjungan diperbarui',
                'Kunjungan ' . $visit['code'] . ': ' . status_label($status, 'visit') . '.',
                '/kunjungan/' . $visit['id']
            );
        }
    }

    public static function cancel(array $visit, int $customerId): void
    {
        if ((int) $visit['customer_id'] !== $customerId) {
            throw new RuntimeException('Kunjungan ini bukan milik Anda.');
        }
        if (!in_array($visit['status'], ['mencari', 'diterima'], true)) {
            throw new RuntimeException('Kunjungan tidak dapat dibatalkan pada tahap ini.');
        }
        HomeVisit::update((int) $visit['id'], ['status' => 'dibatalkan']);
        NotificationService::send(
            (int) $visit['tailor_user_id'],
            'Kunjungan dibatalkan pelanggan',
            'Kunjungan ' . $visit['code'] . ' dibatalkan sebelum penjahit berangkat.',
            '/penjahit/kunjungan/' . $visit['id']
        );
    }

    private static function owner(array $visit, int $tailorUserId): void
    {
        if ((int) $visit['tailor_user_id'] !== $tailorUserId) {
            throw new RuntimeException('Kunjungan ini bukan milik Anda.');
        }
    }
}
