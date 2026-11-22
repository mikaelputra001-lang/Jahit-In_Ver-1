<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\HomeVisit;
use App\Models\Order;
use App\Models\Payment;
use RuntimeException;

class PaymentService
{
    public static function startOrderPayment(array $order, string $type, int $customerId): int
    {
        if ((int) $order['customer_id'] !== $customerId) {
            throw new RuntimeException('Pesanan ini bukan milik Anda.');
        }
        if (!in_array($type, ['dp', 'pelunasan'], true)) {
            throw new RuntimeException('Jenis pembayaran tidak valid.');
        }

        if ($type === 'dp') {
            if (!OrderPolicy::canPayDeposit($order)) {
                throw new RuntimeException('Pembayaran awal belum dapat dilakukan pada tahap ini.');
            }
            $amount = (int) $order['deposit_amount'];
            $paid = (int) ($order['paid_total'] ?? 0);
            $amount = max(0, $amount - $paid);
        } else {
            if (!OrderPolicy::canPayFinal($order)) {
                throw new RuntimeException('Pelunasan belum dapat dilakukan. Pastikan pesanan sudah siap.');
            }
            $amount = OrderPolicy::remainingAmount($order);
        }

        if ($amount <= 0) {
            throw new RuntimeException('Tidak ada sisa pembayaran.');
        }

        $pending = Payment::pendingForOrder((int) $order['id'], $type);
        if ($pending) {
            return (int) $pending['id'];
        }

        return Payment::create([
            'order_id' => (int) $order['id'],
            'type' => $type,
            'amount' => $amount,
            'method' => 'mock',
            'status' => 'menunggu',
            'provider_ref' => 'MOCK-' . strtoupper(bin2hex(random_bytes(5))),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function startVisitPayment(array $visit, int $customerId): int
    {
        if ((int) $visit['customer_id'] !== $customerId) {
            throw new RuntimeException('Kunjungan ini bukan milik Anda.');
        }
        if ($visit['status'] !== 'menunggu_pembayaran') {
            throw new RuntimeException('Pembayaran kunjungan belum dapat dilakukan.');
        }
        if (empty($visit['final_service_fee'])) {
            throw new RuntimeException('Penjahit belum mengisi biaya layanan final.');
        }
        $pending = Payment::pendingForVisit((int) $visit['id']);
        if ($pending) {
            return (int) $pending['id'];
        }

        return Payment::create([
            'visit_id' => (int) $visit['id'],
            'type' => 'kunjungan',
            'amount' => HomeVisit::totalAmount($visit),
            'method' => 'mock',
            'status' => 'menunggu',
            'provider_ref' => 'MOCK-' . strtoupper(bin2hex(random_bytes(5))),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function simulate(int $paymentId, bool $success, int $userId, string $method = 'qris'): array
    {
        $payment = Payment::find($paymentId);
        if (!$payment) {
            throw new RuntimeException('Pembayaran tidak ditemukan.');
        }
        $ownerId = $payment['order_id'] ? (int) $payment['customer_id'] : (int) $payment['visit_customer_id'];
        if ($ownerId !== $userId) {
            throw new RuntimeException('Pembayaran ini bukan milik Anda.');
        }
        if ($payment['status'] !== 'menunggu') {
            throw new RuntimeException('Pembayaran ini sudah diproses.');
        }
        if (!in_array($method, ['qris', 'ewallet', 'va', 'mock'], true)) {
            $method = 'mock';
        }

        Database::transaction(function () use ($payment, $success, $userId, $method): void {
            Payment::update((int) $payment['id'], [
                'status' => $success ? 'berhasil' : 'gagal',
                'method' => $method,
                'paid_at' => $success ? date('Y-m-d H:i:s') : null,
            ]);

            if (!$success) {
                $link = $payment['order_id'] ? '/pesanan/' . $payment['order_id'] : '/kunjungan/' . $payment['visit_id'];
                NotificationService::send($userId, 'Pembayaran gagal', 'Pembayaran ' . ($payment['order_id'] ? 'pesanan ' . $payment['order_code'] : 'kunjungan') . ' gagal diproses. Silakan coba lagi.', $link);
                return;
            }

            if ($payment['order_id']) {
                $order = Order::find((int) $payment['order_id']);
                if (!$order) {
                    return;
                }

                if ($payment['type'] === 'dp') {
                    $paidTotal = Payment::successfulTotal((int) $order['id']);
                    Order::update((int) $order['id'], ['status' => 'dikerjakan']);
                    NotificationService::send(
                        (int) $order['tailor_user_id'],
                        'Pembayaran awal diterima',
                        'Pesanan ' . $order['code'] . ' sudah dibayar ' . format_rupiah((int) $payment['amount']) . '. Pesanan siap dikerjakan.',
                        '/penjahit/pesanan/' . $order['id']
                    );
                    NotificationService::send(
                        (int) $order['customer_id'],
                        'Pembayaran berhasil',
                        'Pembayaran ' . format_rupiah((int) $payment['amount']) . ' untuk pesanan ' . $order['code'] . ' berhasil. Dana ditahan platform sampai pesanan selesai.',
                        '/pesanan/' . $order['id']
                    );
                }

                if ($payment['type'] === 'pelunasan') {
                    self::completeOrder($order);
                }
            }

            if ($payment['visit_id']) {
                $visit = HomeVisit::find((int) $payment['visit_id']);
                if (!$visit) {
                    return;
                }
                HomeVisit::update((int) $visit['id'], [
                    'status' => 'selesai',
                    'completed_at' => date('Y-m-d H:i:s'),
                ]);
                NotificationService::send(
                    (int) $visit['tailor_user_id'],
                    'Pembayaran kunjungan diterima',
                    'Pembayaran kunjungan ' . $visit['code'] . ' sebesar ' . format_rupiah((int) $payment['amount']) . ' berhasil.',
                    '/penjahit/kunjungan/' . $visit['id']
                );
                NotificationService::send(
                    (int) $visit['customer_id'],
                    'Kunjungan selesai',
                    'Pembayaran kunjungan ' . $visit['code'] . ' berhasil. Terima kasih telah menggunakan Jahit-In.',
                    '/kunjungan/' . $visit['id']
                );
            }
        });

        return Payment::find($paymentId) ?? [];
    }

    public static function completeOrder(array $order): void
    {
        Order::update((int) $order['id'], [
            'status' => 'selesai',
            'completed_at' => date('Y-m-d H:i:s'),
        ]);
        OrderService::createPayout((int) $order['id'], (int) $order['tailor_id'], (int) $order['agreed_price']);
        NotificationService::send(
            (int) $order['tailor_user_id'],
            'Pelunasan diterima',
            'Pesanan ' . $order['code'] . ' telah dilunasi dan selesai. Dana penjahit dicairkan setelah aturan penyelesaian terpenuhi.',
            '/penjahit/pesanan/' . $order['id']
        );
        NotificationService::send(
            (int) $order['customer_id'],
            'Pesanan selesai',
            'Pesanan ' . $order['code'] . ' telah dilunasi. Anda dapat memberi ulasan dan meminta revisi dalam 7 hari bila ada kesalahan jahitan.',
            '/pesanan/' . $order['id']
        );
    }
}
