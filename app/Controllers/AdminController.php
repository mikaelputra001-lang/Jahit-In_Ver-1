<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Upload;
use App\Core\View;
use App\Models\Dispute;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Tailor;
use App\Models\User;
use App\Services\DisputeService;
use App\Services\NotificationService;
use RuntimeException;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $stats = [
            'customers' => User::countByRole('customer'),
            'tailors' => User::countByRole('tailor'),
            'pending_tailors' => (int) Database::value('SELECT COUNT(*) FROM tailors WHERE verification_status = "pending"'),
            'active_orders' => (int) Database::value('SELECT COUNT(*) FROM orders WHERE status IN ("menunggu_konfirmasi","menunggu_persetujuan","menunggu_dp","dikerjakan","siap")'),
            'open_requests' => (int) Database::value('SELECT COUNT(*) FROM service_requests WHERE status = "terbuka"'),
            'open_disputes' => Dispute::openCount(),
            'held' => (int) Database::value('SELECT COALESCE(SUM(amount),0) FROM payouts WHERE status = "tertahan"'),
            'revenue' => (int) Database::value('SELECT COALESCE(SUM(commission),0) FROM payouts WHERE status = "dicairkan"'),
        ];
        $recentOrders = Database::fetchAll(
            'SELECT o.*, u.name AS customer_name, t.business_name
             FROM orders o JOIN users u ON u.id = o.customer_id JOIN tailors t ON t.id = o.tailor_id
             ORDER BY o.created_at DESC LIMIT 6'
        );
        $pendingTailors = Tailor::pending();
        $openDisputes = Dispute::all('terbuka');

        View::render('admin/dashboard', [
            'title' => 'Dasbor admin — Jahit-In',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'pendingTailors' => array_slice($pendingTailors, 0, 4),
            'openDisputes' => array_slice($openDisputes, 0, 4),
        ], 'layouts/workspace');
    }

    public function verifications(): void
    {
        $status = Request::string('status', 'pending');
        if (!in_array($status, ['pending', 'approved', 'rejected', 'all'], true)) {
            $status = 'pending';
        }
        View::render('admin/verifications', [
            'title' => 'Verifikasi penjahit — Jahit-In',
            'tailors' => $status === 'all' ? Tailor::allWithStats() : Tailor::allWithStats($status),
            'status' => $status,
        ], 'layouts/workspace');
    }

    public function verification(string $id): void
    {
        $tailor = Tailor::find((int) $id);
        if (!$tailor) {
            $this->notFound('Penjahit tidak ditemukan');
        }
        View::render('admin/verification', [
            'title' => 'Verifikasi ' . $tailor['business_name'] . ' — Jahit-In',
            'tailor' => $tailor,
            'documents' => Tailor::documents((int) $tailor['id']),
            'services' => \App\Models\Service::forTailor((int) $tailor['id']),
        ], 'layouts/workspace');
    }

    public function verify(string $id): void
    {
        $tailor = Tailor::find((int) $id);
        if (!$tailor) {
            $this->notFound('Penjahit tidak ditemukan');
        }
        $decision = Request::string('decision');
        $note = trim(Request::string('note'));
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            flash('error', 'Keputusan verifikasi tidak valid.');
            back('/admin/verifikasi/' . $tailor['id']);
        }
        if ($decision === 'rejected' && $note === '') {
            flash('error', 'Alasan penolakan wajib diisi agar penjahit dapat memperbaiki dokumen.');
            back('/admin/verifikasi/' . $tailor['id']);
        }

        Tailor::update((int) $tailor['id'], [
            'is_verified' => $decision === 'approved' ? 1 : 0,
            'verification_status' => $decision,
            'verification_note' => $note !== '' ? $note : null,
            'verified_at' => $decision === 'approved' ? date('Y-m-d H:i:s') : null,
        ]);
        Database::query('UPDATE tailor_documents SET status = ? WHERE tailor_id = ?', [$decision, $tailor['id']]);

        NotificationService::send(
            (int) $tailor['user_id'],
            $decision === 'approved' ? 'Akun penjahit terverifikasi' : 'Verifikasi penjahit ditolak',
            $decision === 'approved'
                ? 'Selamat! Profil usaha Anda sudah terverifikasi dan dapat menerima pesanan.'
                : 'Verifikasi belum disetujui. Catatan admin: ' . $note,
            $decision === 'approved' ? '/penjahit/dashboard' : '/penjahit/verifikasi'
        );

        flash('success', $decision === 'approved' ? 'Penjahit berhasil diverifikasi.' : 'Verifikasi ditolak dengan catatan untuk penjahit.');
        redirect('/admin/verifikasi');
    }

    public function document(string $id): void
    {
        Auth::requireRole('admin');
        $document = Database::fetch('SELECT * FROM tailor_documents WHERE id = ?', [(int) $id]);
        if (!$document) {
            $this->notFound('Dokumen tidak ditemukan');
        }
        $path = Upload::privatePath((string) $document['file_path']);
        if (!$path) {
            $this->notFound('Berkas dokumen tidak tersedia');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf', 'image/svg+xml'];
        if (!in_array($mime, $allowed, true)) {
            $mime = 'application/octet-stream';
        }
        $disposition = $mime === 'image/svg+xml' ? 'attachment' : 'inline';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . (string) filesize($path));
        header('Content-Disposition: ' . $disposition . '; filename="' . basename($path) . '"');
        header('Content-Security-Policy: sandbox');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    public function users(): void
    {
        $q = Request::string('q');
        $role = Request::string('role');
        $sql = 'SELECT u.*,
                       (SELECT COUNT(*) FROM orders o WHERE o.customer_id = u.id) AS order_count,
                       (SELECT COUNT(*) FROM tailors t WHERE t.user_id = u.id) AS tailor_count
                FROM users u WHERE 1 = 1';
        $params = [];
        if ($q !== '') {
            $like = '%' . $q . '%';
            $sql .= ' AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)';
            array_push($params, $like, $like, $like);
        }
        if (in_array($role, ['customer', 'tailor', 'admin'], true)) {
            $sql .= ' AND u.role = ?';
            $params[] = $role;
        }
        $sql .= ' ORDER BY FIELD(u.role, "admin", "tailor", "customer"), u.created_at DESC LIMIT 200';

        View::render('admin/users', [
            'title' => 'Pengguna — Jahit-In',
            'users' => Database::fetchAll($sql, $params),
            'q' => $q,
            'role' => $role,
        ], 'layouts/workspace');
    }

    public function toggleUser(string $id): void
    {
        $admin = Auth::requireRole('admin');
        $user = User::find((int) $id);
        if (!$user) {
            $this->notFound('Pengguna tidak ditemukan');
        }
        if ((int) $user['id'] === (int) $admin['id']) {
            flash('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
            back('/admin/pengguna');
        }
        $newStatus = $user['status'] === 'aktif' ? 'nonaktif' : 'aktif';
        User::update((int) $user['id'], ['status' => $newStatus]);
        NotificationService::send(
            (int) $user['id'],
            'Status akun diperbarui',
            $newStatus === 'aktif' ? 'Akun Anda diaktifkan kembali oleh admin.' : 'Akun Anda dinonaktifkan oleh admin. Hubungi dukungan bila perlu bantuan.',
            null
        );
        flash('success', 'Status akun ' . $user['name'] . ' diubah menjadi ' . $newStatus . '.');
        redirect('/admin/pengguna');
    }

    public function orders(): void
    {
        $status = Request::string('status');
        $q = Request::string('q');
        View::render('admin/orders', [
            'title' => 'Semua pesanan — Jahit-In',
            'orders' => Order::allForAdmin($status, $q),
            'status' => $status,
            'q' => $q,
        ], 'layouts/workspace');
    }

    public function order(string $id): void
    {
        $order = Order::findDetailed((int) $id);
        if (!$order) {
            $this->notFound('Pesanan tidak ditemukan');
        }
        View::render('admin/order', [
            'title' => 'Pesanan ' . $order['code'] . ' — Jahit-In',
            'order' => $order,
            'stageIndex' => Order::stageIndex($order['latest_stage'] ?? null),
        ], 'layouts/workspace');
    }

    public function payments(): void
    {
        $status = Request::string('status');
        $q = Request::string('q');
        View::render('admin/payments', [
            'title' => 'Pembayaran — Jahit-In',
            'payments' => Payment::allForAdmin($status, $q),
            'status' => $status,
            'q' => $q,
            'totals' => [
                'success' => (int) Database::value('SELECT COALESCE(SUM(amount),0) FROM payments WHERE status = "berhasil"'),
                'pending' => (int) Database::value('SELECT COALESCE(SUM(amount),0) FROM payments WHERE status = "menunggu"'),
                'refunded' => (int) Database::value('SELECT COALESCE(SUM(amount),0) FROM payments WHERE status = "dikembalikan"'),
            ],
        ], 'layouts/workspace');
    }

    public function disputes(): void
    {
        $status = Request::string('status');
        View::render('admin/disputes', [
            'title' => 'Sengketa — Jahit-In',
            'disputes' => Dispute::all($status),
            'status' => $status,
        ], 'layouts/workspace');
    }

    public function dispute(string $id): void
    {
        $dispute = Dispute::find((int) $id);
        if (!$dispute) {
            $this->notFound('Sengketa tidak ditemukan');
        }
        $order = Order::findDetailed((int) $dispute['order_id']);
        View::render('admin/dispute', [
            'title' => 'Sengketa ' . $dispute['order_code'] . ' — Jahit-In',
            'dispute' => $dispute,
            'order' => $order,
        ], 'layouts/workspace');
    }

    public function resolveDispute(string $id): void
    {
        $admin = Auth::requireRole('admin');
        $dispute = Dispute::find((int) $id);
        if (!$dispute) {
            $this->notFound('Sengketa tidak ditemukan');
        }
        $action = Request::string('decision');
        $refund = Request::integer('refund_amount');
        $resolution = trim(Request::string('resolution'));
        try {
            DisputeService::resolve($dispute, (int) $admin['id'], $action, $refund, $resolution);
            flash('success', 'Sengketa diselesaikan dan keputusan dikirim ke kedua pihak.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/admin/sengketa/' . $dispute['id']);
    }

    public function settings(): void
    {
        View::render('admin/settings', [
            'title' => 'Pengaturan platform — Jahit-In',
            'settings' => Setting::all(),
        ], 'layouts/workspace');
    }

    public function updateSettings(): void
    {
        $values = [
            'city' => trim(Request::string('city', 'Yogyakarta')) ?: 'Yogyakarta',
            'commission_percent' => Request::integer('commission_percent'),
            'visit_base_fee' => Request::integer('visit_base_fee'),
            'visit_per_km' => Request::integer('visit_per_km'),
            'dp_percent' => Request::integer('dp_percent'),
            'permak_full_payment_threshold' => Request::integer('permak_full_payment_threshold'),
            'auto_confirm_days' => Request::integer('auto_confirm_days'),
            'revision_days' => Request::integer('revision_days'),
        ];

        if ($values['commission_percent'] < 0 || $values['commission_percent'] > 30) {
            flash('error', 'Komisi platform harus antara 0% dan 30%.');
            back('/admin/pengaturan');
        }
        if ($values['dp_percent'] < 30 || $values['dp_percent'] > 50) {
            flash('error', 'Persentase DP harus antara 30% dan 50% sesuai aturan platform.');
            back('/admin/pengaturan');
        }
        if ($values['visit_base_fee'] < 0 || $values['visit_per_km'] < 0) {
            flash('error', 'Biaya kunjungan tidak boleh negatif.');
            back('/admin/pengaturan');
        }
        if ($values['permak_full_payment_threshold'] < 0) {
            flash('error', 'Ambang pembayaran penuh permak tidak valid.');
            back('/admin/pengaturan');
        }
        if ($values['auto_confirm_days'] < 1 || $values['auto_confirm_days'] > 14) {
            flash('error', 'Batas konfirmasi otomatis harus 1–14 hari.');
            back('/admin/pengaturan');
        }
        if ($values['revision_days'] < 1 || $values['revision_days'] > 30) {
            flash('error', 'Masa garansi revisi harus 1–30 hari.');
            back('/admin/pengaturan');
        }

        foreach ($values as $key => $value) {
            Setting::set($key, (string) $value);
        }
        flash('success', 'Pengaturan platform diperbarui.');
        redirect('/admin/pengaturan');
    }
}
