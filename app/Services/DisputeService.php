<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Dispute;
use App\Models\Order;
use RuntimeException;

class DisputeService
{
    public static function resolve(array $dispute, int $adminId, string $action, int $refundAmount, string $resolution): void
    {
        if ($dispute['status'] === 'selesai') {
            throw new RuntimeException('Sengketa ini sudah diselesaikan.');
        }
        if (!in_array($action, ['refund', 'continue'], true)) {
            throw new RuntimeException('Keputusan sengketa tidak valid.');
        }
        if ($action === 'refund') {
            if ($refundAmount < 0) {
                throw new RuntimeException('Nominal pengembalian tidak valid.');
            }
            if ($refundAmount > (int) $dispute['paid_total']) {
                throw new RuntimeException('Pengembalian tidak boleh melebihi total pembayaran.');
            }
            if (trim($resolution) === '') {
                throw new RuntimeException('Alasan keputusan wajib diisi.');
            }
        }

        Database::transaction(function () use ($dispute, $adminId, $action, $refundAmount, $resolution): void {
            Dispute::update((int) $dispute['id'], [
                'status' => 'selesai',
                'resolution' => trim($resolution),
                'refund_amount' => $action === 'refund' ? $refundAmount : 0,
                'resolved_by' => $adminId,
                'resolved_at' => date('Y-m-d H:i:s'),
            ]);

            if ($action === 'refund') {
                Order::update((int) $dispute['order_id'], ['status' => 'dibatalkan']);
                Database::query('UPDATE payments SET status = "dikembalikan" WHERE order_id = ? AND status = "berhasil"', [$dispute['order_id']]);
                Database::query('UPDATE payouts SET status = "tertahan" WHERE order_id = ?', [$dispute['order_id']]);
            } else {
                Order::update((int) $dispute['order_id'], ['status' => 'siap']);
            }

            $order = Order::find((int) $dispute['order_id']);
            if ($order) {
                $message = $action === 'refund'
                    ? 'Sengketa pesanan ' . $order['code'] . ' diputuskan. Pengembalian dana ' . format_rupiah($refundAmount) . ' sesuai keputusan admin.'
                    : 'Sengketa pesanan ' . $order['code'] . ' diputuskan. Pesanan dilanjutkan sesuai kesepakatan.';
                NotificationService::send((int) $order['customer_id'], 'Keputusan sengketa', $message, '/pesanan/' . $order['id']);
                NotificationService::send((int) $order['tailor_user_id'], 'Keputusan sengketa', $message, '/penjahit/pesanan/' . $order['id']);
            }
        });
    }
}
