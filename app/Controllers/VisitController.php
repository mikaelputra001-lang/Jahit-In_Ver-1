<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\View;
use App\Models\HomeVisit;
use App\Models\Tailor;
use App\Services\PaymentService;
use App\Services\VisitService;
use RuntimeException;

class VisitController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireRole('customer');
        View::render('visits/index', [
            'title' => 'Kunjungan penjahit — Jahit-In',
            'visits' => HomeVisit::forCustomer((int) $user['id']),
        ]);
    }

    public function create(string $tailorId): void
    {
        $user = Auth::requireRole('customer');
        $tailor = Tailor::find((int) $tailorId);
        if (!$tailor || !$tailor['is_verified'] || !$tailor['visit_mode'] || !$tailor['visit_active']) {
            $this->notFound('Layanan kunjungan tidak tersedia');
        }
        $profile = Database::fetch('SELECT * FROM customer_profiles WHERE user_id = ?', [$user['id']]) ?? [];

        View::render('visits/create', [
            'title' => 'Ajukan kunjungan — ' . $tailor['business_name'],
            'tailor' => $tailor,
            'profile' => $profile,
            'useMap' => true,
        ]);
    }

    public function store(string $tailorId): void
    {
        $user = Auth::requireRole('customer');
        $tailor = Tailor::find((int) $tailorId);
        if (!$tailor || !$tailor['is_verified']) {
            $this->notFound('Penjahit tidak ditemukan');
        }

        $purpose = Request::string('purpose', 'ukur_badan');
        $schedule = Request::string('schedule_at');
        $address = trim(Request::string('address'));
        $notes = trim(Request::string('notes'));

        if (!in_array($purpose, ['ukur_badan', 'ambil_pakaian', 'permak_di_tempat'], true)) {
            flash('error', 'Keperluan kunjungan tidak valid.');
            back('/kunjungan/baru/' . $tailor['id']);
        }
        if ($address === '') {
            flash('error', 'Alamat kunjungan wajib diisi.');
            back('/kunjungan/baru/' . $tailor['id']);
        }
        if (!$schedule || strtotime($schedule) < time() + 1800) {
            flash('error', 'Pilih jadwal minimal 30 menit dari sekarang.');
            back('/kunjungan/baru/' . $tailor['id']);
        }

        $data = [
            'purpose' => $purpose,
            'address' => $address,
            'schedule_at' => date('Y-m-d H:i:s', strtotime($schedule)),
            'notes' => $notes,
            'latitude' => Request::string('latitude'),
            'longitude' => Request::string('longitude'),
        ];

        try {
            $visitId = VisitService::create((int) $user['id'], (int) $tailor['id'], $data);
            flash('success', 'Permintaan kunjungan dikirim. Detail lokasi hanya dibagikan setelah penjahit menerima.');
            redirect('/kunjungan/' . $visitId);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            back('/kunjungan/baru/' . $tailor['id']);
        }
    }

    public function show(string $id): void
    {
        $user = Auth::requireRole('customer');
        $visit = HomeVisit::findDetailed((int) $id);
        if (!$visit || (int) $visit['customer_id'] !== (int) $user['id']) {
            $this->notFound('Kunjungan tidak ditemukan');
        }
        $accepted = in_array($visit['status'], ['diterima', 'dalam_perjalanan', 'tiba', 'dikerjakan', 'menunggu_pembayaran', 'selesai'], true);

        View::render('visits/show', [
            'title' => 'Kunjungan ' . $visit['code'] . ' — Jahit-In',
            'visit' => $visit,
            'accepted' => $accepted,
            'total' => HomeVisit::totalAmount($visit),
            'useMap' => $accepted,
        ]);
    }

    public function cancel(string $id): void
    {
        $user = Auth::requireRole('customer');
        $visit = HomeVisit::find((int) $id);
        if (!$visit || (int) $visit['customer_id'] !== (int) $user['id']) {
            $this->notFound('Kunjungan tidak ditemukan');
        }
        try {
            VisitService::cancel($visit, (int) $user['id']);
            flash('success', 'Kunjungan dibatalkan.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/kunjungan/' . $visit['id']);
    }

    public function pay(string $id): void
    {
        $user = Auth::requireRole('customer');
        $visit = HomeVisit::find((int) $id);
        if (!$visit || (int) $visit['customer_id'] !== (int) $user['id']) {
            $this->notFound('Kunjungan tidak ditemukan');
        }
        try {
            $paymentId = PaymentService::startVisitPayment($visit, (int) $user['id']);
            redirect('/pembayaran/' . $paymentId);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/kunjungan/' . $visit['id']);
        }
    }
}
