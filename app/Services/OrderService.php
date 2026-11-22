<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Message;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Progress;
use App\Models\Review;
use App\Models\User;
use RuntimeException;

class OrderService
{
    public static function accept(array $order, int $tailorUserId, int $price, int $days, string $note): void
    {
        if ((int) $order['tailor_user_id'] !== $tailorUserId) {
            throw new RuntimeException('Pesanan ini bukan milik Anda.');
        }
        if ($order['status'] !== 'menunggu_konfirmasi') {
            throw new RuntimeException('Pesanan tidak berada pada tahap konfirmasi.');
        }
        if ($price < 1000) {
            throw new RuntimeException('Harga final minimal Rp1.000.');
        }
        if ($days < 1 || $days > 60) {
            throw new RuntimeException('Estimasi pengerjaan harus antara 1 dan 60 hari.');
        }

        Database::transaction(function () use ($order, $price, $days, $note): void {
            Order::update((int) $order['id'], [
                'proposed_price' => $price,
                'proposed_days' => $days,
                'proposed_note' => $note,
                'accepted_at' => date('Y-m-d H:i:s'),
                'status' => 'menunggu_persetujuan',
            ]);
            NotificationService::send(
                (int) $order['customer_id'],
                'Harga final menunggu persetujuan',
                $order['business_name'] . ' mengajukan harga final ' . format_rupiah($price) . ' untuk pesanan ' . $order['code'] . '.',
                '/pesanan/' . $order['id']
            );
        });
    }

    public static function reject(array $order, int $tailorUserId, string $reason): void
    {
        if ((int) $order['tailor_user_id'] !== $tailorUserId) {
            throw new RuntimeException('Pesanan ini bukan milik Anda.');
        }
        if ($order['status'] !== 'menunggu_konfirmasi') {
            throw new RuntimeException('Pesanan tidak dapat ditolak pada tahap ini.');
        }
        $reason = trim($reason);
        if ($reason === '') {
            throw new RuntimeException('Alasan penolakan wajib diisi.');
        }

        Order::update((int) $order['id'], [
            'status' => 'ditolak',
            'rejection_reason' => $reason,
        ]);
        NotificationService::send(
            (int) $order['customer_id'],
            'Pesanan tidak dapat diterima',
            $order['business_name'] . ' menolak pesanan ' . $order['code'] . '. Alasan: ' . $reason,
            '/pesanan/' . $order['id']
        );
    }

    public static function approvePrice(array $order, int $customerId): void
    {
        if ((int) $order['customer_id'] !== $customerId) {
            throw new RuntimeException('Pesanan ini bukan milik Anda.');
        }
        if (!OrderPolicy::canApprove($order)) {
            throw new RuntimeException('Harga final belum dapat disetujui pada tahap ini.');
        }

        $proposed = (int) $order['proposed_price'];
        $deposit = OrderPolicy::depositAmount($proposed, (string) $order['category']);

        Database::transaction(function () use ($order, $proposed, $deposit): void {
            Order::update((int) $order['id'], [
                'agreed_price' => $proposed,
                'deposit_amount' => $deposit,
                'approved_at' => date('Y-m-d H:i:s'),
                'status' => 'menunggu_dp',
            ]);
            NotificationService::send(
                (int) $order['tailor_user_id'],
                'Harga final disetujui',
                $order['customer_name'] . ' menyetujui harga ' . format_rupiah($proposed) . '. Pesanan menunggu pembayaran.',
                '/penjahit/pesanan/' . $order['id']
            );
            NotificationService::send(
                (int) $order['customer_id'],
                'Silakan lakukan pembayaran',
                'Harga final ' . format_rupiah($proposed) . ' telah disepakati. Pembayaran awal ' . format_rupiah($deposit) . ' dapat dilakukan sekarang.',
                '/pesanan/' . $order['id']
            );
        });
    }

    public static function cancel(array $order, int $userId, string $role): void
    {
        if (!Order::isParticipant($order, $userId, $role)) {
            throw new RuntimeException('Anda tidak berhak membatalkan pesanan ini.');
        }
        if (!OrderPolicy::canCancel($order)) {
            throw new RuntimeException('Pesanan tidak dapat dibatalkan karena sudah dibayar atau sedang dikerjakan. Gunakan tombol lapor masalah.');
        }

        Order::update((int) $order['id'], ['status' => 'dibatalkan']);
        $notifyId = $role === 'customer' ? (int) $order['tailor_user_id'] : (int) $order['customer_id'];
        NotificationService::send($notifyId, 'Pesanan dibatalkan', 'Pesanan ' . $order['code'] . ' dibatalkan sebelum pembayaran.', $role === 'customer' ? '/penjahit/pesanan/' . $order['id'] : '/pesanan/' . $order['id']);
    }

    public static function addProgress(array $order, int $tailorUserId, string $stage, string $notes, ?string $photoPath): void
    {
        if ((int) $order['tailor_user_id'] !== $tailorUserId) {
            throw new RuntimeException('Pesanan ini bukan milik Anda.');
        }
        if (!in_array($order['status'], ['dikerjakan', 'siap'], true)) {
            throw new RuntimeException('Progres hanya dapat diperbarui saat pesanan dikerjakan.');
        }
        if (!in_array($stage, \App\Support\Status::orderStages(), true)) {
            throw new RuntimeException('Tahap progres tidak valid.');
        }
        if ($stage === 'siap' && $order['status'] === 'siap') {
            throw new RuntimeException('Pesanan sudah ditandai siap.');
        }
        $current = Order::stageIndex($order['latest_stage'] ?? null);
        $next = Order::stageIndex($stage);
        if ($next < $current) {
            throw new RuntimeException('Tahap tidak boleh mundur dari progres sebelumnya.');
        }

        Database::transaction(function () use ($order, $tailorUserId, $stage, $notes, $photoPath): void {
            Progress::create([
                'order_id' => (int) $order['id'],
                'stage' => $stage,
                'notes' => $notes,
                'photo_path' => $photoPath,
                'created_by' => $tailorUserId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $update = [];
            if ($stage === 'siap') {
                $update['status'] = 'siap';
            } elseif ($order['status'] === 'dikerjakan') {
                $update['status'] = 'dikerjakan';
            }
            if ($update) {
                Order::update((int) $order['id'], $update);
            }
            NotificationService::send(
                (int) $order['customer_id'],
                'Progres pesanan diperbarui',
                'Pesanan ' . $order['code'] . ' masuk tahap ' . status_label($stage, 'progress') . '.',
                '/pesanan/' . $order['id']
            );
        });
    }

    public static function confirmComplete(array $order, int $customerId): void
    {
        if ((int) $order['customer_id'] !== $customerId) {
            throw new RuntimeException('Pesanan ini bukan milik Anda.');
        }
        if (!OrderPolicy::canConfirmComplete($order)) {
            throw new RuntimeException('Pesanan belum dapat dikonfirmasi selesai. Pastikan pesanan sudah siap dan pembayaran lunas.');
        }

        Database::transaction(function () use ($order): void {
            Order::update((int) $order['id'], [
                'status' => 'selesai',
                'completed_at' => date('Y-m-d H:i:s'),
            ]);
            self::createPayout((int) $order['id'], (int) $order['tailor_id'], (int) $order['agreed_price']);
            NotificationService::send(
                (int) $order['tailor_user_id'],
                'Pesanan selesai',
                $order['customer_name'] . ' mengonfirmasi pesanan ' . $order['code'] . ' selesai. Dana akan dicairkan sesuai aturan platform.',
                '/penjahit/pesanan/' . $order['id']
            );
        });
    }

    public static function createPayout(int $orderId, int $tailorId, int $total): void
    {
        $exists = Database::value('SELECT id FROM payouts WHERE order_id = ?', [$orderId]);
        if ($exists) {
            return;
        }
        Database::insert('payouts', [
            'tailor_id' => $tailorId,
            'order_id' => $orderId,
            'amount' => OrderPolicy::tailorNet($total),
            'commission' => OrderPolicy::commissionAmount($total),
            'status' => 'dicairkan',
            'created_at' => date('Y-m-d H:i:s'),
            'paid_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function requestRevision(array $order, int $customerId, string $notes, ?string $photoPath): void
    {
        if ((int) $order['customer_id'] !== $customerId) {
            throw new RuntimeException('Pesanan ini bukan milik Anda.');
        }
        if (!OrderPolicy::warrantyActive($order)) {
            throw new RuntimeException('Masa garansi revisi 7 hari sudah berakhir.');
        }
        $open = Database::value('SELECT id FROM order_revisions WHERE order_id = ? AND status IN ("diminta","dikerjakan")', [$order['id']]);
        if ($open) {
            throw new RuntimeException('Masih ada permintaan revisi yang sedang diproses.');
        }
        $notes = trim($notes);
        if ($notes === '') {
            throw new RuntimeException('Jelaskan bagian yang perlu direvisi.');
        }

        Database::insert('order_revisions', [
            'order_id' => (int) $order['id'],
            'customer_id' => $customerId,
            'notes' => $notes,
            'photo_path' => $photoPath,
            'status' => 'diminta',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        NotificationService::send(
            (int) $order['tailor_user_id'],
            'Permintaan revisi garansi',
            $order['customer_name'] . ' meminta revisi untuk pesanan ' . $order['code'] . '.',
            '/penjahit/pesanan/' . $order['id']
        );
    }

    public static function addReview(array $order, int $reviewerId, string $role, int $rating, string $comment, ?string $photoPath): void
    {
        if (!in_array($role, ['customer', 'tailor'], true)) {
            throw new RuntimeException('Peran pemberi ulasan tidak valid.');
        }
        if (!Order::isParticipant($order, $reviewerId, $role)) {
            throw new RuntimeException('Anda tidak berhak memberi ulasan untuk pesanan ini.');
        }
        if ($order['status'] !== 'selesai') {
            throw new RuntimeException('Ulasan hanya dapat diberikan setelah pesanan selesai.');
        }
        if ($rating < 1 || $rating > 5) {
            throw new RuntimeException('Rating harus antara 1 dan 5.');
        }
        $exists = Database::value('SELECT id FROM reviews WHERE order_id = ? AND reviewer_id = ?', [$order['id'], $reviewerId]);
        if ($exists) {
            throw new RuntimeException('Anda sudah memberi ulasan untuk pesanan ini.');
        }

        $revieweeId = $role === 'customer' ? (int) $order['tailor_user_id'] : (int) $order['customer_id'];
        Review::create([
            'order_id' => (int) $order['id'],
            'reviewer_id' => $reviewerId,
            'reviewee_id' => $revieweeId,
            'reviewer_role' => $role,
            'rating' => $rating,
            'comment' => trim($comment),
            'photo_path' => $photoPath,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        NotificationService::send(
            $revieweeId,
            'Ulasan baru diterima',
            'Ada ulasan ' . $rating . '/5 untuk pesanan ' . $order['code'] . '.',
            $role === 'customer' ? '/penjahit/pesanan/' . $order['id'] : '/pesanan/' . $order['id']
        );
    }

    public static function openDispute(array $order, int $userId, string $role, string $reason, string $description, ?string $evidencePath): void
    {
        if (!Order::isParticipant($order, $userId, $role)) {
            throw new RuntimeException('Anda tidak berhak melaporkan pesanan ini.');
        }
        if (!in_array($order['status'], ['dikerjakan', 'siap', 'selesai', 'sengketa'], true)) {
            throw new RuntimeException('Sengketa hanya dapat diajukan untuk pesanan yang sudah dibayar.');
        }
        $exists = Database::value('SELECT id FROM disputes WHERE order_id = ? AND status IN ("terbuka","diproses")', [$order['id']]);
        if ($exists) {
            throw new RuntimeException('Sudah ada sengketa aktif untuk pesanan ini.');
        }
        $reason = trim($reason);
        $description = trim($description);
        if ($reason === '' || $description === '') {
            throw new RuntimeException('Alasan dan kronologi sengketa wajib diisi.');
        }

        Database::transaction(function () use ($order, $userId, $reason, $description, $evidencePath): void {
            Database::insert('disputes', [
                'order_id' => (int) $order['id'],
                'opened_by' => $userId,
                'reason' => $reason,
                'description' => $description,
                'evidence_path' => $evidencePath,
                'status' => 'terbuka',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            Order::update((int) $order['id'], ['status' => 'sengketa']);
            NotificationService::notifyAdmins(
                'Sengketa baru perlu ditangani',
                'Pesanan ' . $order['code'] . ' dilaporkan oleh ' . ($role === 'customer' ? $order['customer_name'] : $order['business_name']) . '.',
                '/admin/sengketa'
            );
            NotificationService::send(
                $role === 'customer' ? (int) $order['tailor_user_id'] : (int) $order['customer_id'],
                'Sengketa pesanan dibuka',
                'Sengketa untuk pesanan ' . $order['code'] . ' sedang ditangani admin.',
                $role === 'customer' ? '/penjahit/pesanan/' . $order['id'] : '/pesanan/' . $order['id']
            );
        });
    }

    public static function orderCode(): string
    {
        do {
            $code = OrderPolicy::orderCode();
            $exists = Database::value('SELECT id FROM orders WHERE code = ?', [$code]);
        } while ($exists);
        return $code;
    }
}
