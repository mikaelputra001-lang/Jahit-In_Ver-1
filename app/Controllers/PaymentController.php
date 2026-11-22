<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
use App\Models\HomeVisit;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use RuntimeException;

class PaymentController extends Controller
{
    public function show(string $id): void
    {
        $user = Auth::requireRole('customer');
        $payment = Payment::find((int) $id);
        if (!$payment) {
            $this->notFound('Pembayaran tidak ditemukan');
        }
        $ownerId = $payment['order_id'] ? (int) $payment['customer_id'] : (int) $payment['visit_customer_id'];
        if ($ownerId !== (int) $user['id']) {
            $this->notFound('Pembayaran tidak ditemukan');
        }

        $order = $payment['order_id'] ? Order::find((int) $payment['order_id']) : null;
        $visit = $payment['visit_id'] ? HomeVisit::find((int) $payment['visit_id']) : null;
        if (!$order && !$visit) {
            $this->notFound('Data pembayaran tidak lengkap');
        }
        if ($payment['status'] !== 'menunggu') {
            flash('info', 'Pembayaran ini sudah diproses.');
            redirect($order ? '/pesanan/' . $order['id'] : '/kunjungan/' . $visit['id']);
        }

        View::render('pages/payment', [
            'title' => 'Pembayaran ' . payment_type_label($payment['type']) . ' — Jahit-In',
            'payment' => $payment,
            'order' => $order,
            'visit' => $visit,
        ]);
    }

    public function process(string $id): void
    {
        $user = Auth::requireRole('customer');
        $payment = Payment::find((int) $id);
        if (!$payment) {
            $this->notFound('Pembayaran tidak ditemukan');
        }
        $ownerId = $payment['order_id'] ? (int) $payment['customer_id'] : (int) $payment['visit_customer_id'];
        if ($ownerId !== (int) $user['id']) {
            $this->notFound('Pembayaran tidak ditemukan');
        }

        $method = Request::string('method', 'qris');
        $result = Request::string('result', 'success') === 'success';
        try {
            PaymentService::simulate((int) $payment['id'], $result, (int) $user['id'], $method);
            if ($result) {
                flash('success', 'Pembayaran simulasi berhasil. Dana dicatat sebagai ditahan platform sampai pesanan selesai.');
            } else {
                flash('error', 'Simulasi pembayaran gagal. Tidak ada dana yang ditarik. Silakan coba lagi.');
            }
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }

        if ($payment['order_id']) {
            redirect('/pesanan/' . $payment['order_id']);
        }
        redirect('/kunjungan/' . $payment['visit_id']);
    }
}
