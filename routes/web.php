<?php

declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\NotificationController;
use App\Controllers\OrderController;
use App\Controllers\PaymentController;
use App\Controllers\RequestController;
use App\Controllers\SearchController;
use App\Controllers\TailorDashboardController;
use App\Controllers\TailorProfileController;
use App\Controllers\VisitController;
use App\Core\Router;

/** @var Router $router */

// ---------------------------------------------------------------
// Publik
// ---------------------------------------------------------------
$router->get('/', [HomeController::class, 'index']);
$router->get('/cari', [SearchController::class, 'index']);
$router->get('/tentang', fn() => (new HomeController())->page('tentang'));
$router->get('/cara-kerja', fn() => (new HomeController())->page('cara-kerja'));
$router->get('/bantuan', fn() => (new HomeController())->page('bantuan'));
$router->get('/privasi', fn() => (new HomeController())->page('privasi'));
$router->get('/syarat', fn() => (new HomeController())->page('syarat'));

// ---------------------------------------------------------------
// Autentikasi
// ---------------------------------------------------------------
$router->get('/masuk', [AuthController::class, 'loginForm']);
$router->post('/masuk', [AuthController::class, 'login']);
$router->get('/daftar', [AuthController::class, 'registerForm']);
$router->post('/daftar', [AuthController::class, 'register']);
$router->post('/keluar', [AuthController::class, 'logout']);

// ---------------------------------------------------------------
// Panel penjahit (harus sebelum /penjahit/{id})
// ---------------------------------------------------------------
$router->get('/penjahit/dashboard', [TailorDashboardController::class, 'dashboard']);
$router->get('/penjahit/pesanan', [TailorDashboardController::class, 'orders']);
$router->get('/penjahit/pesanan/{id}', [TailorDashboardController::class, 'order']);
$router->post('/penjahit/pesanan/{id}/terima', [TailorDashboardController::class, 'accept']);
$router->post('/penjahit/pesanan/{id}/tolak', [TailorDashboardController::class, 'reject']);
$router->post('/penjahit/pesanan/{id}/progres', [TailorDashboardController::class, 'progress']);
$router->post('/penjahit/pesanan/{id}/pesan', [TailorDashboardController::class, 'message']);
$router->get('/penjahit/pesanan/{id}/pesan-poll', [TailorDashboardController::class, 'pollMessages']);
$router->post('/penjahit/pesanan/{id}/ulasan', [TailorDashboardController::class, 'review']);
$router->post('/penjahit/pesanan/{id}/revisi/{revisionId}/selesai', [TailorDashboardController::class, 'revisionDone']);
$router->get('/penjahit/profil', [TailorDashboardController::class, 'profile']);
$router->post('/penjahit/profil', [TailorDashboardController::class, 'updateProfile']);
$router->get('/penjahit/layanan', [TailorDashboardController::class, 'services']);
$router->post('/penjahit/layanan', [TailorDashboardController::class, 'storeService']);
$router->post('/penjahit/layanan/{id}', [TailorDashboardController::class, 'updateService']);
$router->post('/penjahit/layanan/{id}/status', [TailorDashboardController::class, 'toggleService']);
$router->get('/penjahit/portofolio', [TailorDashboardController::class, 'portfolio']);
$router->post('/penjahit/portofolio', [TailorDashboardController::class, 'storePortfolio']);
$router->post('/penjahit/portofolio/{id}/hapus', [TailorDashboardController::class, 'deletePortfolio']);
$router->get('/penjahit/verifikasi', [TailorDashboardController::class, 'verification']);
$router->post('/penjahit/verifikasi', [TailorDashboardController::class, 'uploadVerification']);
$router->get('/penjahit/kunjungan', [TailorDashboardController::class, 'visits']);
$router->get('/penjahit/kunjungan/{id}', [TailorDashboardController::class, 'visit']);
$router->post('/penjahit/kunjungan/{id}/terima', [TailorDashboardController::class, 'acceptVisit']);
$router->post('/penjahit/kunjungan/{id}/tolak', [TailorDashboardController::class, 'rejectVisit']);
$router->post('/penjahit/kunjungan/{id}/status', [TailorDashboardController::class, 'updateVisit']);
$router->get('/penjahit/permintaan', [TailorDashboardController::class, 'requests']);
$router->get('/penjahit/permintaan/{id}', [TailorDashboardController::class, 'request']);
$router->post('/penjahit/permintaan/{id}/tawar', [TailorDashboardController::class, 'quote']);
$router->get('/penjahit/pendapatan', [TailorDashboardController::class, 'income']);

// Profil publik penjahit
$router->get('/penjahit/{id}', [TailorProfileController::class, 'show']);

// ---------------------------------------------------------------
// Panel admin
// ---------------------------------------------------------------
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/verifikasi', [AdminController::class, 'verifications']);
$router->get('/admin/verifikasi/{id}', [AdminController::class, 'verification']);
$router->post('/admin/verifikasi/{id}', [AdminController::class, 'verify']);
$router->get('/admin/dokumen/{id}', [AdminController::class, 'document']);
$router->get('/admin/pengguna', [AdminController::class, 'users']);
$router->post('/admin/pengguna/{id}/status', [AdminController::class, 'toggleUser']);
$router->get('/admin/pesanan', [AdminController::class, 'orders']);
$router->get('/admin/pesanan/{id}', [AdminController::class, 'order']);
$router->get('/admin/pembayaran', [AdminController::class, 'payments']);
$router->get('/admin/sengketa', [AdminController::class, 'disputes']);
$router->get('/admin/sengketa/{id}', [AdminController::class, 'dispute']);
$router->post('/admin/sengketa/{id}/selesai', [AdminController::class, 'resolveDispute']);
$router->get('/admin/pengaturan', [AdminController::class, 'settings']);
$router->post('/admin/pengaturan', [AdminController::class, 'updateSettings']);

// ---------------------------------------------------------------
// Akun pelanggan
// ---------------------------------------------------------------
$router->get('/akun', [AccountController::class, 'edit']);
$router->post('/akun', [AccountController::class, 'update']);
$router->post('/akun/sandi', [AccountController::class, 'password']);
$router->get('/ukuran', [AccountController::class, 'measurements']);
$router->post('/ukuran', [AccountController::class, 'storeMeasurement']);
$router->post('/ukuran/{id}', [AccountController::class, 'updateMeasurement']);
$router->post('/ukuran/{id}/hapus', [AccountController::class, 'deleteMeasurement']);

// ---------------------------------------------------------------
// Pesanan pelanggan
// ---------------------------------------------------------------
$router->get('/pesanan', [OrderController::class, 'index']);
$router->get('/pesanan/{id}', [OrderController::class, 'show']);
$router->post('/pesanan/{id}/setujui', [OrderController::class, 'approve']);
$router->post('/pesanan/{id}/batal', [OrderController::class, 'cancel']);
$router->post('/pesanan/{id}/selesai', [OrderController::class, 'confirmComplete']);
$router->post('/pesanan/{id}/pesan', [OrderController::class, 'message']);
$router->get('/pesanan/{id}/pesan-poll', [OrderController::class, 'pollMessages']);
$router->post('/pesanan/{id}/ulasan', [OrderController::class, 'review']);
$router->post('/pesanan/{id}/revisi', [OrderController::class, 'revision']);
$router->post('/pesanan/{id}/sengketa', [OrderController::class, 'dispute']);
$router->get('/pesanan/{id}/bayar/{type}', [OrderController::class, 'pay']);
$router->get('/pesan/layanan/{id}', [OrderController::class, 'create']);
$router->post('/pesan/layanan/{id}', [OrderController::class, 'store']);

// ---------------------------------------------------------------
// Permintaan jahit
// ---------------------------------------------------------------
$router->get('/permintaan', [RequestController::class, 'index']);
$router->get('/permintaan/baru', [RequestController::class, 'create']);
$router->post('/permintaan/baru', [RequestController::class, 'store']);
$router->get('/permintaan/{id}', [RequestController::class, 'show']);
$router->post('/permintaan/{id}/pilih/{quoteId}', [RequestController::class, 'choose']);
$router->post('/permintaan/{id}/tutup', [RequestController::class, 'close']);

// ---------------------------------------------------------------
// Kunjungan penjahit
// ---------------------------------------------------------------
$router->get('/kunjungan', [VisitController::class, 'index']);
$router->get('/kunjungan/baru/{id}', [VisitController::class, 'create']);
$router->post('/kunjungan/baru/{id}', [VisitController::class, 'store']);
$router->get('/kunjungan/{id}', [VisitController::class, 'show']);
$router->post('/kunjungan/{id}/batal', [VisitController::class, 'cancel']);
$router->get('/kunjungan/{id}/bayar', [VisitController::class, 'pay']);

// ---------------------------------------------------------------
// Pembayaran mock & notifikasi
// ---------------------------------------------------------------
$router->get('/pembayaran/{id}', [PaymentController::class, 'show']);
$router->post('/pembayaran/{id}/proses', [PaymentController::class, 'process']);
$router->get('/notifikasi', [NotificationController::class, 'index']);
$router->post('/notifikasi/{id}/baca', [NotificationController::class, 'read']);
$router->post('/notifikasi/baca-semua', [NotificationController::class, 'readAll']);
