<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Upload;
use App\Core\Validator;
use App\Core\View;
use App\Models\HomeVisit;
use App\Models\Message;
use App\Models\Order;
use App\Models\Portfolio;
use App\Models\Quote;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\Tailor;
use App\Services\NotificationService;
use App\Services\OrderPolicy;
use App\Services\OrderService;
use App\Services\RequestService;
use App\Services\VisitService;
use RuntimeException;

class TailorDashboardController extends Controller
{
    public function dashboard(): void
    {
        $tailor = $this->currentTailor();
        $tailorId = (int) $tailor['id'];
        $orders = Order::forTailor($tailorId);
        $visits = HomeVisit::forTailor($tailorId);
        $month = date('Y-m');

        $stats = [
            'new' => count(array_filter($orders, fn($o) => $o['status'] === 'menunggu_konfirmasi')),
            'active' => Order::activeCountForTailor($tailorId),
            'ready' => count(array_filter($orders, fn($o) => $o['status'] === 'siap')),
            'held' => (int) Database::value('SELECT COALESCE(SUM(amount),0) FROM payouts WHERE tailor_id = ? AND status = "tertahan"', [$tailorId]),
            'month' => (int) Database::value(
                'SELECT COALESCE(SUM(amount),0) FROM payouts WHERE tailor_id = ? AND status = "dicairkan" AND DATE_FORMAT(paid_at, "%Y-%m") = ?',
                [$tailorId, $month]
            ),
            'requests' => count(ServiceRequest::forTailorNearby($tailorId)),
        ];
        $reviewStats = Review::stats((int) $tailor['user_id']);

        View::render('tailor/dashboard', [
            'title' => 'Dasbor penjahit — Jahit-In',
            'tailor' => $tailor,
            'stats' => $stats,
            'reviewStats' => $reviewStats,
            'orders' => array_slice($orders, 0, 5),
            'visits' => array_slice($visits, 0, 4),
        ], 'layouts/workspace');
    }

    public function orders(): void
    {
        $tailor = $this->currentTailor();
        $orders = Order::forTailor((int) $tailor['id']);
        $filter = Request::string('status');
        if ($filter !== '') {
            $orders = array_values(array_filter($orders, fn(array $order): bool => $order['status'] === $filter));
        }

        View::render('tailor/orders', [
            'title' => 'Pesanan masuk — Jahit-In',
            'tailor' => $tailor,
            'orders' => $orders,
            'filter' => $filter,
        ], 'layouts/workspace');
    }

    public function order(string $id): void
    {
        $tailor = $this->currentTailor();
        $order = $this->ownedOrder((int) $id, $tailor);
        Message::markReadFor((int) $order['id'], (int) $tailor['user_id']);

        View::render('tailor/order', [
            'title' => 'Pesanan ' . $order['code'] . ' — Jahit-In',
            'tailor' => $tailor,
            'order' => $order,
            'stageIndex' => Order::stageIndex($order['latest_stage'] ?? null),
            'canAccept' => $order['status'] === 'menunggu_konfirmasi',
            'canProgress' => in_array($order['status'], ['dikerjakan', 'siap'], true),
            'warrantyActive' => OrderPolicy::warrantyActive($order),
        ], 'layouts/workspace');
    }

    public function accept(string $id): void
    {
        $tailor = $this->currentTailor();
        $order = $this->ownedOrder((int) $id, $tailor);
        try {
            OrderService::accept(
                $order,
                (int) $tailor['user_id'],
                Request::integer('proposed_price'),
                Request::integer('proposed_days'),
                trim(Request::string('proposed_note'))
            );
            flash('success', 'Harga final diajukan ke pelanggan. Pesanan menunggu persetujuan.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/pesanan/' . $order['id']);
    }

    public function reject(string $id): void
    {
        $tailor = $this->currentTailor();
        $order = $this->ownedOrder((int) $id, $tailor);
        try {
            OrderService::reject($order, (int) $tailor['user_id'], trim(Request::string('reason')));
            flash('success', 'Pesanan ditolak dengan alasan yang diberikan.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/pesanan/' . $order['id']);
    }

    public function progress(string $id): void
    {
        $tailor = $this->currentTailor();
        $order = $this->ownedOrder((int) $id, $tailor);
        $stage = Request::string('stage');
        $notes = trim(Request::string('notes'));
        $photo = null;
        try {
            if (mb_strlen($notes) < 3) {
                throw new RuntimeException('Catatan progres wajib diisi minimal 3 karakter.');
            }
            $photo = Upload::image(Request::file('photo'), 'progress');
            OrderService::addProgress($order, (int) $tailor['user_id'], $stage, $notes, $photo);
            flash('success', 'Progres tahap ' . status_label($stage, 'progress') . ' disimpan dan pelanggan diberi tahu.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/pesanan/' . $order['id']);
    }

    public function message(string $id): void
    {
        $tailor = $this->currentTailor();
        $order = $this->ownedOrder((int) $id, $tailor);
        $body = trim(Request::string('body'));
        if ($body === '') {
            if ($this->wantsJson()) {
                json_response(['error' => 'Pesan tidak boleh kosong.'], 422);
            }
            flash('error', 'Pesan tidak boleh kosong.');
            back('/penjahit/pesanan/' . $order['id']);
        }
        if (mb_strlen($body) > 1000) {
            flash('error', 'Pesan maksimal 1.000 karakter.');
            back('/penjahit/pesanan/' . $order['id']);
        }

        $messageId = Message::create([
            'order_id' => (int) $order['id'],
            'sender_id' => (int) $tailor['user_id'],
            'body' => $body,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        NotificationService::send(
            (int) $order['customer_id'],
            'Pesan baru dari penjahit',
            mb_substr($tailor['business_name'] . ': ' . $body, 0, 180),
            '/pesanan/' . $order['id']
        );

        if ($this->wantsJson()) {
            json_response(['message' => [
                'id' => $messageId,
                'sender_id' => (int) $tailor['user_id'],
                'sender_name' => $tailor['business_name'],
                'body' => $body,
                'created_label' => date('H:i'),
            ]]);
        }
        redirect('/penjahit/pesanan/' . $order['id'] . '#diskusi');
    }

    public function pollMessages(string $id): void
    {
        $tailor = $this->currentTailor();
        $order = $this->ownedOrder((int) $id, $tailor);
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
        $tailor = $this->currentTailor();
        $order = $this->ownedOrder((int) $id, $tailor);
        try {
            OrderService::addReview(
                $order,
                (int) $tailor['user_id'],
                'tailor',
                Request::integer('rating'),
                trim(Request::string('comment')),
                null
            );
            flash('success', 'Ulasan untuk pelanggan terkirim.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/pesanan/' . $order['id'] . '#ulasan');
    }

    public function revisionDone(string $id, string $revisionId): void
    {
        $tailor = $this->currentTailor();
        $order = $this->ownedOrder((int) $id, $tailor);
        $revision = Database::fetch('SELECT * FROM order_revisions WHERE id = ? AND order_id = ?', [(int) $revisionId, $order['id']]);
        if (!$revision) {
            $this->notFound('Permintaan revisi tidak ditemukan');
        }
        Database::update('order_revisions', [
            'status' => 'selesai',
            'resolved_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$revision['id']]);
        NotificationService::send(
            (int) $order['customer_id'],
            'Revisi telah dikerjakan',
            'Penjahit menandai revisi untuk pesanan ' . $order['code'] . ' sudah selesai. Silakan periksa hasilnya.',
            '/pesanan/' . $order['id'] . '#garansi'
        );
        flash('success', 'Revisi ditandai selesai.');
        redirect('/penjahit/pesanan/' . $order['id']);
    }

    public function profile(): void
    {
        $tailor = $this->currentTailor();
        View::render('tailor/profile', [
            'title' => 'Profil usaha — Jahit-In',
            'tailor' => $tailor,
            'useMap' => true,
        ], 'layouts/workspace');
    }

    public function updateProfile(): void
    {
        $tailor = $this->currentTailor();
        $data = [
            'business_name' => Request::string('business_name'),
            'description' => Request::string('description'),
            'address' => Request::string('address'),
            'city' => Request::string('city'),
            'working_hours' => Request::string('working_hours'),
            'service_radius_km' => Request::string('service_radius_km', '5'),
            'availability' => Request::string('availability', 'buka'),
            'visit_radius_km' => Request::string('visit_radius_km', '0'),
            'visit_tools' => Request::string('visit_tools'),
        ];
        $errors = Validator::validate($data, [
            'business_name' => 'required|minlen:3|maxlen:150',
            'description' => 'maxlen:3000',
            'address' => 'maxlen:255',
            'city' => 'required|maxlen:120',
            'availability' => 'required|in:buka,penuh,tutup',
            'service_radius_km' => 'required|numeric|min:1|max:50',
        ], [
            'business_name' => 'Nama usaha',
            'city' => 'Kota',
            'availability' => 'Ketersediaan',
            'service_radius_km' => 'Radius layanan',
        ]);
        if ($errors) {
            flash('error', reset($errors));
            back('/penjahit/profil');
        }

        $visitMode = Request::boolean('visit_mode');
        $visitRadius = (float) $data['visit_radius_km'];
        if ($visitMode && ($visitRadius < 1 || $visitRadius > 50)) {
            flash('error', 'Radius kunjungan harus antara 1 dan 50 km bila layanan kunjungan aktif.');
            back('/penjahit/profil');
        }

        Tailor::update((int) $tailor['id'], [
            'business_name' => trim($data['business_name']),
            'description' => trim($data['description']) ?: null,
            'address' => trim($data['address']) ?: null,
            'city' => trim($data['city']),
            'latitude' => Request::has('latitude') && Request::string('latitude') !== '' ? Request::float('latitude') : $tailor['latitude'],
            'longitude' => Request::has('longitude') && Request::string('longitude') !== '' ? Request::float('longitude') : $tailor['longitude'],
            'working_hours' => trim($data['working_hours']) ?: null,
            'service_radius_km' => (float) $data['service_radius_km'],
            'availability' => $data['availability'],
            'visit_mode' => $visitMode ? 1 : 0,
            'visit_radius_km' => $visitMode ? $visitRadius : 0,
            'visit_active' => $visitMode ? 1 : 0,
            'visit_tools' => $visitMode ? (trim($data['visit_tools']) ?: null) : null,
        ]);

        flash('success', 'Profil usaha diperbarui.');
        redirect('/penjahit/profil');
    }

    public function services(): void
    {
        $tailor = $this->currentTailor();
        View::render('tailor/services', [
            'title' => 'Layanan — Jahit-In',
            'tailor' => $tailor,
            'services' => Service::forTailor((int) $tailor['id']),
        ], 'layouts/workspace');
    }

    public function storeService(): void
    {
        $tailor = $this->currentTailor();
        $data = $this->serviceData();
        $data['tailor_id'] = (int) $tailor['id'];
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        Service::create($data);
        flash('success', 'Layanan baru ditambahkan.');
        redirect('/penjahit/layanan');
    }

    public function updateService(string $id): void
    {
        $tailor = $this->currentTailor();
        $service = Service::find((int) $id);
        if (!$service || (int) $service['tailor_id'] !== (int) $tailor['id']) {
            $this->notFound('Layanan tidak ditemukan');
        }
        $data = $this->serviceData();
        $data['updated_at'] = date('Y-m-d H:i:s');
        Service::update((int) $service['id'], $data);
        flash('success', 'Layanan diperbarui.');
        redirect('/penjahit/layanan');
    }

    public function toggleService(string $id): void
    {
        $tailor = $this->currentTailor();
        $service = Service::find((int) $id);
        if (!$service || (int) $service['tailor_id'] !== (int) $tailor['id']) {
            $this->notFound('Layanan tidak ditemukan');
        }
        Service::update((int) $service['id'], [
            'is_active' => $service['is_active'] ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        flash('success', $service['is_active'] ? 'Layanan dinonaktifkan.' : 'Layanan diaktifkan kembali.');
        redirect('/penjahit/layanan');
    }

    public function portfolio(): void
    {
        $tailor = $this->currentTailor();
        View::render('tailor/portfolio', [
            'title' => 'Portofolio — Jahit-In',
            'tailor' => $tailor,
            'portfolios' => Portfolio::forTailor((int) $tailor['id']),
        ], 'layouts/workspace');
    }

    public function storePortfolio(): void
    {
        $tailor = $this->currentTailor();
        $title = trim(Request::string('title'));
        if (mb_strlen($title) < 3) {
            flash('error', 'Judul portofolio minimal 3 karakter.');
            back('/penjahit/portofolio');
        }
        try {
            $image = Upload::image(Request::file('image'), 'portfolios');
            if (!$image) {
                throw new RuntimeException('Pilih foto hasil jahitan yang ingin ditampilkan.');
            }
            Portfolio::create([
                'tailor_id' => (int) $tailor['id'],
                'title' => $title,
                'description' => trim(Request::string('description')) ?: null,
                'image_path' => $image,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            flash('success', 'Portofolio ditambahkan.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/portofolio');
    }

    public function deletePortfolio(string $id): void
    {
        $tailor = $this->currentTailor();
        $portfolio = Portfolio::find((int) $id);
        if (!$portfolio || (int) $portfolio['tailor_id'] !== (int) $tailor['id']) {
            $this->notFound('Portofolio tidak ditemukan');
        }
        Upload::deletePublic($portfolio['image_path']);
        Portfolio::delete((int) $portfolio['id']);
        flash('success', 'Portofolio dihapus.');
        redirect('/penjahit/portofolio');
    }

    public function verification(): void
    {
        $tailor = $this->currentTailor();
        View::render('tailor/verification', [
            'title' => 'Verifikasi penjahit — Jahit-In',
            'tailor' => $tailor,
            'documents' => Tailor::documents((int) $tailor['id']),
        ], 'layouts/workspace');
    }

    public function uploadVerification(): void
    {
        $tailor = $this->currentTailor();
        if ($tailor['verification_status'] === 'approved') {
            flash('info', 'Akun Anda sudah terverifikasi. Dokumen tambahan tidak diperlukan.');
            redirect('/penjahit/verifikasi');
        }
        $type = Request::string('type');
        if (!in_array($type, ['identitas', 'tempat_usaha'], true)) {
            flash('error', 'Jenis dokumen tidak valid.');
            back('/penjahit/verifikasi');
        }
        $file = Request::file('document');
        if (!$file) {
            flash('error', 'Pilih berkas dokumen yang ingin diunggah.');
            back('/penjahit/verifikasi');
        }
        try {
            $path = Upload::document($file, 'identities');
            Tailor::addDocument([
                'tailor_id' => (int) $tailor['id'],
                'type' => $type,
                'file_path' => $path,
                'original_name' => mb_substr((string) ($file['name'] ?? 'dokumen'), 0, 190),
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            Tailor::update((int) $tailor['id'], [
                'verification_status' => 'pending',
                'verification_note' => null,
            ]);
            NotificationService::notifyAdmins(
                'Dokumen verifikasi baru',
                $tailor['business_name'] . ' mengunggah dokumen ' . ($type === 'identitas' ? 'identitas' : 'tempat usaha') . ' untuk diverifikasi.',
                '/admin/verifikasi/' . $tailor['id']
            );
            flash('success', 'Dokumen terunggah. Admin akan meninjau verifikasi Anda.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/verifikasi');
    }

    public function visits(): void
    {
        $tailor = $this->currentTailor();
        View::render('tailor/visits', [
            'title' => 'Kunjungan — Jahit-In',
            'tailor' => $tailor,
            'visits' => HomeVisit::forTailor((int) $tailor['id']),
        ], 'layouts/workspace');
    }

    public function visit(string $id): void
    {
        $tailor = $this->currentTailor();
        $visit = $this->ownedVisit((int) $id, $tailor);
        $accepted = in_array($visit['status'], ['diterima', 'dalam_perjalanan', 'tiba', 'dikerjakan', 'menunggu_pembayaran', 'selesai'], true);

        View::render('tailor/visit', [
            'title' => 'Kunjungan ' . $visit['code'] . ' — Jahit-In',
            'tailor' => $tailor,
            'visit' => $visit,
            'accepted' => $accepted,
            'total' => HomeVisit::totalAmount($visit),
            'useMap' => $accepted,
        ], 'layouts/workspace');
    }

    public function acceptVisit(string $id): void
    {
        $tailor = $this->currentTailor();
        $visit = $this->ownedVisit((int) $id, $tailor);
        try {
            VisitService::accept($visit, (int) $tailor['user_id']);
            flash('success', 'Kunjungan diterima. Detail lokasi pelanggan sekarang dapat dilihat.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/kunjungan/' . $visit['id']);
    }

    public function rejectVisit(string $id): void
    {
        $tailor = $this->currentTailor();
        $visit = $this->ownedVisit((int) $id, $tailor);
        try {
            VisitService::reject($visit, (int) $tailor['user_id']);
            flash('success', 'Kunjungan ditolak.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/kunjungan/' . $visit['id']);
    }

    public function updateVisit(string $id): void
    {
        $tailor = $this->currentTailor();
        $visit = $this->ownedVisit((int) $id, $tailor);
        $status = Request::string('status');
        $arrivalCode = Request::string('arrival_code');
        $finalFee = Request::integer('final_service_fee');
        $notes = Request::string('notes');
        try {
            VisitService::updateStatus(
                $visit,
                (int) $tailor['user_id'],
                $status,
                $arrivalCode,
                $finalFee > 0 ? $finalFee : null,
                $notes
            );
            flash('success', 'Status kunjungan diperbarui.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/kunjungan/' . $visit['id']);
    }

    public function requests(): void
    {
        $tailor = $this->currentTailor();
        View::render('tailor/requests', [
            'title' => 'Permintaan di sekitar — Jahit-In',
            'tailor' => $tailor,
            'requests' => ServiceRequest::forTailorNearby((int) $tailor['id']),
        ], 'layouts/workspace');
    }

    public function request(string $id): void
    {
        $tailor = $this->currentTailor();
        $request = ServiceRequest::find((int) $id);
        if (!$request) {
            $this->notFound('Permintaan tidak ditemukan');
        }
        $distance = OrderPolicy::distanceKm(
            (float) $tailor['latitude'],
            (float) $tailor['longitude'],
            (float) ($request['latitude'] ?? 0),
            (float) ($request['longitude'] ?? 0)
        );
        View::render('tailor/request', [
            'title' => $request['title'] . ' — Jahit-In',
            'tailor' => $tailor,
            'request' => $request,
            'distance' => $distance,
            'quote' => Quote::forTailor((int) $request['id'], (int) $tailor['id']),
        ], 'layouts/workspace');
    }

    public function quote(string $id): void
    {
        $tailor = $this->currentTailor();
        $request = ServiceRequest::find((int) $id);
        if (!$request) {
            $this->notFound('Permintaan tidak ditemukan');
        }
        try {
            RequestService::createQuote(
                $request,
                (int) $tailor['user_id'],
                Request::integer('price'),
                Request::integer('estimated_days'),
                trim(Request::string('notes'))
            );
            flash('success', 'Penawaran terkirim ke pelanggan.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/penjahit/permintaan/' . $request['id']);
    }

    public function income(): void
    {
        $tailor = $this->currentTailor();
        $payouts = Database::fetchAll(
            'SELECT p.*, o.code AS order_code, u.name AS customer_name
             FROM payouts p
             JOIN orders o ON o.id = p.order_id
             JOIN users u ON u.id = o.customer_id
             WHERE p.tailor_id = ?
             ORDER BY p.created_at DESC',
            [$tailor['id']]
        );
        $totals = [
            'paid' => 0.0,
            'held' => 0.0,
            'commission' => 0.0,
        ];
        foreach ($payouts as $payout) {
            if ($payout['status'] === 'dicairkan') {
                $totals['paid'] += (float) $payout['amount'];
            } else {
                $totals['held'] += (float) $payout['amount'];
            }
            $totals['commission'] += (float) $payout['commission'];
        }

        View::render('tailor/income', [
            'title' => 'Pendapatan — Jahit-In',
            'tailor' => $tailor,
            'payouts' => $payouts,
            'totals' => $totals,
        ], 'layouts/workspace');
    }

    private function currentTailor(): array
    {
        $user = Auth::requireRole('tailor');
        $tailor = Tailor::findByUserId((int) $user['id']);
        if (!$tailor) {
            $this->notFound('Profil penjahit tidak ditemukan');
        }
        return $tailor;
    }

    private function ownedOrder(int $id, array $tailor): array
    {
        $order = Order::findDetailed($id);
        if (!$order || (int) $order['tailor_id'] !== (int) $tailor['id']) {
            $this->notFound('Pesanan tidak ditemukan');
        }
        return $order;
    }

    private function ownedVisit(int $id, array $tailor): array
    {
        $visit = HomeVisit::findDetailed($id);
        if (!$visit || (int) $visit['tailor_id'] !== (int) $tailor['id']) {
            $this->notFound('Kunjungan tidak ditemukan');
        }
        return $visit;
    }

    private function serviceData(): array
    {
        $name = trim(Request::string('name'));
        $category = Request::string('category', 'jahit_baru');
        $description = trim(Request::string('description'));
        $priceMin = Request::integer('price_min');
        $priceMax = Request::integer('price_max');
        $days = Request::integer('estimated_days', 3);
        $fabrics = (array) ($_POST['fabric_schemes'] ?? []);
        $works = (array) ($_POST['work_schemes'] ?? []);
        $fabrics = array_values(array_intersect($fabrics, ['pelanggan', 'penjahit']));
        $works = array_values(array_intersect($works, ['jahit_saja', 'pola_potong_jahit']));

        if (mb_strlen($name) < 3 || mb_strlen($name) > 150) {
            flash('error', 'Nama layanan harus 3–150 karakter.');
            back('/penjahit/layanan');
        }
        if (!in_array($category, ['permak', 'jahit_baru'], true)) {
            flash('error', 'Kategori layanan tidak valid.');
            back('/penjahit/layanan');
        }
        if ($priceMin < 1000 || $priceMax < 1000) {
            flash('error', 'Harga layanan minimal Rp1.000.');
            back('/penjahit/layanan');
        }
        if ($priceMax < $priceMin) {
            flash('error', 'Harga maksimum tidak boleh lebih kecil dari harga minimum.');
            back('/penjahit/layanan');
        }
        if ($days < 1 || $days > 90) {
            flash('error', 'Estimasi pengerjaan harus antara 1 dan 90 hari.');
            back('/penjahit/layanan');
        }
        if (!$fabrics) {
            flash('error', 'Pilih minimal satu sumber bahan. Pelanggan wajib menyebutkan sumber bahan saat memesan.');
            back('/penjahit/layanan');
        }
        if (!$works) {
            flash('error', 'Pilih minimal satu lingkup pekerjaan.');
            back('/penjahit/layanan');
        }

        return [
            'name' => $name,
            'category' => $category,
            'description' => $description !== '' ? mb_substr($description, 0, 500) : null,
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'estimated_days' => $days,
            'fabric_schemes' => json_encode($fabrics),
            'work_schemes' => json_encode($works),
            'is_active' => 1,
        ];
    }

    private function wantsJson(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
            || str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
    }
}
