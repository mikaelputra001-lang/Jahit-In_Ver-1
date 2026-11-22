<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Upload;
use App\Core\View;
use App\Models\Measurement;
use App\Models\Message;
use App\Models\Order;
use App\Models\Progress;
use App\Models\Service;
use App\Models\Tailor;
use App\Services\NotificationService;
use App\Services\OrderPolicy;
use App\Services\OrderService;
use App\Services\PaymentService;
use RuntimeException;

class OrderController extends Controller
{
    public function create(string $serviceId): void
    {
        $user = Auth::requireRole('customer');
        $service = Service::find((int) $serviceId);
        if (!$service || !$service['is_active']) {
            $this->notFound('Layanan tidak ditemukan');
        }
        $tailor = Tailor::find((int) $service['tailor_id']);
        if (!$tailor || !$tailor['is_verified']) {
            $this->notFound('Penjahit belum terverifikasi');
        }

        View::render('orders/create', [
            'title' => 'Buat pesanan — ' . $service['name'],
            'service' => $service,
            'tailor' => $tailor,
            'measurements' => Measurement::forCustomer((int) $user['id']),
            'fabrics' => Service::schemeList($service['fabric_schemes']),
            'works' => Service::schemeList($service['work_schemes']),
        ]);
    }

    public function store(string $serviceId): void
    {
        $user = Auth::requireRole('customer');
        $service = Service::find((int) $serviceId);
        if (!$service || !$service['is_active']) {
            $this->notFound('Layanan tidak ditemukan');
        }
        $tailor = Tailor::find((int) $service['tailor_id']);
        if (!$tailor || !$tailor['is_verified']) {
            $this->notFound('Penjahit belum terverifikasi');
        }

        $fabrics = Service::schemeList($service['fabric_schemes']) ?: ['pelanggan', 'penjahit'];
        $works = Service::schemeList($service['work_schemes']) ?: ['jahit_saja', 'pola_potong_jahit'];
        $fabric = Request::string('fabric_source');
        $work = Request::string('work_scope');
        $notes = trim(Request::string('notes'));
        $measurementId = Request::integer('measurement_id');

        if (!in_array($fabric, $fabrics, true)) {
            flash('error', 'Pilihan sumber bahan tidak tersedia untuk layanan ini.');
            back('/pesan/layanan/' . $service['id']);
        }
        if (!in_array($work, $works, true)) {
            flash('error', 'Pilihan lingkup pekerjaan tidak tersedia untuk layanan ini.');
            back('/pesan/layanan/' . $service['id']);
        }
        if (mb_strlen($notes) < 10) {
            flash('error', 'Jelaskan kebutuhan jahitan minimal 10 karakter agar penjahit dapat menilai.');
            back('/pesan/layanan/' . $service['id']);
        }

        $measurement = null;
        if ($measurementId > 0) {
            $measurement = Measurement::find($measurementId);
            if (!$measurement || (int) $measurement['customer_id'] !== (int) $user['id']) {
                flash('error', 'Ukuran yang dipilih tidak valid.');
                back('/pesan/layanan/' . $service['id']);
            }
        }

        $referenceImage = null;
        $fabricPhoto = null;
        try {
            $referenceImage = Upload::image(Request::file('reference_image'), 'references');
            $fabricPhoto = Upload::image(Request::file('fabric_photo'), 'references');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            back('/pesan/layanan/' . $service['id']);
        }

        $now = date('Y-m-d H:i:s');
        $orderId = OrderService::orderCode();
        $id = Order::create([
            'code' => $orderId,
            'customer_id' => (int) $user['id'],
            'tailor_id' => (int) $tailor['id'],
            'service_id' => (int) $service['id'],
            'category' => $service['category'],
            'type' => 'antar',
            'fabric_source' => $fabric,
            'work_scope' => $work,
            'measurement_id' => $measurement['id'] ?? null,
            'measurements_snapshot' => json_encode(Measurement::snapshot($measurement), JSON_UNESCAPED_UNICODE),
            'reference_image' => $referenceImage,
            'fabric_photo' => $fabricPhoto,
            'notes' => $notes,
            'status' => 'menunggu_konfirmasi',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        NotificationService::send(
            (int) $tailor['user_id'],
            'Pesanan baru menunggu konfirmasi',
            $user['name'] . ' memesan ' . $service['name'] . '. Tinjau kebutuhan, lalu ajukan harga final.',
            '/penjahit/pesanan/' . $id
        );

        flash('success', 'Pesanan dikirim ke ' . $tailor['business_name'] . '. Penjahit akan mengonfirmasi dan mengajukan harga final.');
        redirect('/pesanan/' . $id);
    }

    public function index(): void
    {
        $user = Auth::requireRole('customer');
        $orders = Order::forCustomer((int) $user['id']);
        $filter = Request::string('status');
        if ($filter !== '') {
            $orders = array_values(array_filter($orders, function (array $order) use ($filter): bool {
                if ($filter === 'aktif') {
                    return in_array($order['status'], ['menunggu_konfirmasi', 'menunggu_persetujuan', 'menunggu_dp', 'dikerjakan', 'siap'], true);
                }
                return $order['status'] === $filter;
            }));
        }

        View::render('orders/index', [
            'title' => 'Pesanan saya — Jahit-In',
            'orders' => $orders,
            'filter' => $filter,
        ]);
    }

    public function show(string $id): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        Message::markReadFor((int) $order['id'], (int) $user['id']);

        $depositPaid = (int) ($order['deposit_paid'] ?? 0);
        $paidTotal = (int) ($order['paid_total'] ?? 0);
        $depositRemaining = max(0, (int) $order['deposit_amount'] - $paidTotal);
        $pendingPayment = null;
        if (OrderPolicy::canPayDeposit($order) && $depositRemaining > 0) {
            $pendingPayment = \App\Models\Payment::pendingForOrder((int) $order['id'], 'dp');
        } elseif (OrderPolicy::canPayFinal($order)) {
            $pendingPayment = \App\Models\Payment::pendingForOrder((int) $order['id'], 'pelunasan');
        }

        View::render('orders/show', [
            'title' => 'Pesanan ' . $order['code'] . ' — Jahit-In',
            'order' => $order,
            'depositPaid' => $depositPaid,
            'depositRemaining' => $depositRemaining,
            'remaining' => OrderPolicy::remainingAmount($order),
            'canApprove' => OrderPolicy::canApprove($order),
            'canPayDeposit' => OrderPolicy::canPayDeposit($order) && $depositRemaining > 0,
            'canPayFinal' => OrderPolicy::canPayFinal($order),
            'canConfirmComplete' => OrderPolicy::canConfirmComplete($order),
            'canCancel' => OrderPolicy::canCancel($order),
            'warrantyActive' => OrderPolicy::warrantyActive($order),
            'pendingPayment' => $pendingPayment,
            'reviewed' => (bool) $order['customer_review'],
            'canReview' => $order['status'] === 'selesai' && !$order['customer_review'],
        ]);
    }

    public function approve(string $id): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        try {
            OrderService::approvePrice($order, (int) $user['id']);
            flash('success', 'Harga final disetujui. Silakan lakukan pembayaran awal.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/pesanan/' . $order['id']);
    }

    public function cancel(string $id): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        try {
            OrderService::cancel($order, (int) $user['id'], 'customer');
            flash('success', 'Pesanan dibatalkan.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/pesanan/' . $order['id']);
    }

    public function confirmComplete(string $id): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        try {
            OrderService::confirmComplete($order, (int) $user['id']);
            flash('success', 'Pesanan selesai. Dana penjahit dicairkan sesuai aturan platform. Masa revisi 7 hari dimulai.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/pesanan/' . $order['id']);
    }

    public function message(string $id): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        $body = trim(Request::string('body'));
        if ($body === '') {
            if ($this->wantsJson()) {
                json_response(['error' => 'Pesan tidak boleh kosong.'], 422);
            }
            flash('error', 'Pesan tidak boleh kosong.');
            back('/pesanan/' . $order['id']);
        }
        if (mb_strlen($body) > 1000) {
            flash('error', 'Pesan maksimal 1.000 karakter.');
            back('/pesanan/' . $order['id']);
        }

        $messageId = Message::create([
            'order_id' => (int) $order['id'],
            'sender_id' => (int) $user['id'],
            'body' => $body,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        NotificationService::send(
            (int) $order['tailor_user_id'],
            'Pesan baru dari pelanggan',
            mb_substr($user['name'] . ': ' . $body, 0, 180),
            '/penjahit/pesanan/' . $order['id']
        );

        if ($this->wantsJson()) {
            json_response(['message' => [
                'id' => $messageId,
                'sender_id' => (int) $user['id'],
                'sender_name' => $user['name'],
                'body' => $body,
                'created_label' => date('H:i'),
            ]]);
        }
        redirect('/pesanan/' . $order['id'] . '#diskusi');
    }

    public function pollMessages(string $id): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        $after = Request::integer('after');
        $messages = array_map(function (array $message): array {
            return [
                'id' => (int) $message['id'],
                'sender_id' => (int) $message['sender_id'],
                'sender_name' => $message['sender_name'],
                'body' => $message['body'],
                'created_label' => $message['created_at'] ? date('H:i', strtotime((string) $message['created_at'])) : '',
            ];
        }, Message::forOrder((int) $order['id'], $after));

        json_response(['messages' => $messages]);
    }

    public function review(string $id): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        $rating = Request::integer('rating');
        $comment = trim(Request::string('comment'));
        $photo = null;
        try {
            $photo = Upload::image(Request::file('photo'), 'reviews');
            OrderService::addReview($order, (int) $user['id'], 'customer', $rating, $comment, $photo);
            flash('success', 'Ulasan Anda terkirim. Terima kasih.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/pesanan/' . $order['id'] . '#ulasan');
    }

    public function revision(string $id): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        $notes = trim(Request::string('notes'));
        $photo = null;
        try {
            $photo = Upload::image(Request::file('photo'), 'revisions');
            OrderService::requestRevision($order, (int) $user['id'], $notes, $photo);
            flash('success', 'Permintaan revisi dikirim ke penjahit.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/pesanan/' . $order['id'] . '#garansi');
    }

    public function dispute(string $id): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        $reason = Request::string('reason');
        $description = trim(Request::string('description'));
        $evidence = null;
        try {
            $evidence = Upload::image(Request::file('evidence'), 'disputes');
            OrderService::openDispute($order, (int) $user['id'], 'customer', $reason, $description, $evidence);
            flash('success', 'Laporan sengketa dikirim. Admin akan meninjau dan menghubungi kedua pihak.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/pesanan/' . $order['id'] . '#sengketa');
    }

    public function pay(string $id, string $type): void
    {
        $user = Auth::requireRole('customer');
        $order = $this->owned((int) $id, (int) $user['id']);
        if (!in_array($type, ['dp', 'pelunasan'], true)) {
            $this->notFound();
        }
        try {
            $paymentId = PaymentService::startOrderPayment($order, $type, (int) $user['id']);
            redirect('/pembayaran/' . $paymentId);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/pesanan/' . $order['id']);
        }
    }

    private function owned(int $id, int $customerId): array
    {
        $order = Order::findDetailed($id);
        if (!$order || (int) $order['customer_id'] !== $customerId) {
            $this->notFound('Pesanan tidak ditemukan');
        }
        return $order;
    }

    private function wantsJson(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
            || str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
    }
}
