<?php

declare(strict_types=1);

namespace App\Services;

class OrderPolicy
{
    public static function depositAmount(int|float $total, string $category): int
    {
        $total = (int) round($total);
        $threshold = (int) setting('permak_full_payment_threshold', config('fees.permak_full_payment_threshold', 100000));
        if ($category === 'permak' && $total <= $threshold) {
            return $total;
        }

        $percent = (int) setting('dp_percent', config('fees.dp_percent', 30));
        $percent = max(1, min(100, $percent));
        return (int) (ceil($total * $percent / 100 / 1000) * 1000);
    }

    public static function commissionRate(): float
    {
        $percent = (int) setting('commission_percent', config('fees.commission_percent', 10));
        return max(0, min(100, $percent)) / 100;
    }

    public static function visitFee(float $distanceKm): int
    {
        $base = (int) setting('visit_base_fee', config('fees.visit_base_fee', 10000));
        $perKm = (int) setting('visit_per_km', config('fees.visit_per_km', 3000));
        $fee = $base + (max(0, $distanceKm) * $perKm);
        return (int) (ceil($fee / 1000) * 1000);
    }

    public static function distanceKm(?float $lat1, ?float $lng1, ?float $lat2, ?float $lng2): ?float
    {
        if ($lat1 === null || $lng1 === null || $lat2 === null || $lng2 === null) {
            return null;
        }
        if (($lat1 === 0.0 && $lng1 === 0.0) || ($lat2 === 0.0 && $lng2 === 0.0)) {
            return null;
        }

        $earth = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        return round($earth * 2 * atan2(sqrt($a), sqrt(1 - $a)), 1);
    }

    public static function remainingAmount(array $order): int
    {
        $agreed = (int) ($order['agreed_price'] ?? 0);
        $paid = (int) ($order['paid_total'] ?? 0);
        return max(0, $agreed - $paid);
    }

    public static function canApprove(array $order): bool
    {
        return $order['status'] === 'menunggu_persetujuan' && (int) ($order['proposed_price'] ?? 0) > 0;
    }

    public static function canPayDeposit(array $order): bool
    {
        return $order['status'] === 'menunggu_dp'
            && (int) ($order['agreed_price'] ?? 0) > 0
            && (int) ($order['deposit_amount'] ?? 0) > 0;
    }

    public static function canPayFinal(array $order): bool
    {
        return in_array($order['status'], ['siap'], true)
            && self::remainingAmount($order) > 0
            && (float) ($order['paid_total'] ?? 0) > 0;
    }

    public static function canConfirmComplete(array $order): bool
    {
        return $order['status'] === 'siap' && self::remainingAmount($order) <= 0;
    }

    public static function canCancel(array $order): bool
    {
        return in_array($order['status'], ['menunggu_konfirmasi', 'menunggu_persetujuan', 'menunggu_dp'], true)
            && (float) ($order['paid_total'] ?? 0) <= 0;
    }

    public static function warrantyActive(array $order): bool
    {
        if (($order['status'] ?? '') !== 'selesai' || empty($order['completed_at'])) {
            return false;
        }
        $days = (int) setting('revision_days', config('fees.revision_days', 7));
        return strtotime((string) $order['completed_at']) >= strtotime('-' . $days . ' days');
    }

    public static function arrivalCode(): string
    {
        return (string) random_int(100000, 999999);
    }

    public static function orderCode(): string
    {
        return 'JI-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    }

    public static function commissionAmount(int|float $total): int
    {
        return (int) round($total * self::commissionRate());
    }

    public static function tailorNet(int|float $total): int
    {
        return (int) round($total) - self::commissionAmount($total);
    }
}
