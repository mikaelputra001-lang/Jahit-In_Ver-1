<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Router;
use App\Core\View;

// ---------------------------------------------------------------
// Baseline security headers
// ---------------------------------------------------------------
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(self), camera=(), microphone=()');
header('X-Permitted-Cross-Domain-Policies: none');

// ---------------------------------------------------------------
// CSRF protection for every state-changing request
// ---------------------------------------------------------------
if (Request::method() === 'POST') {
    $token = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    if (!Csrf::verify(is_string($token) ? $token : null)) {
        http_response_code(419);
        View::render('errors/419', ['title' => 'Sesi kedaluwarsa'], 'layouts/app');
        exit;
    }
}

$router = new Router();
require base_path('routes/web.php');

try {
    $router->dispatch(Request::method(), $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    if (config('debug')) {
        http_response_code(500);
        echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>Kesalahan aplikasi</title>';
        echo '<body style="font-family:system-ui;padding:2rem;max-width:900px;margin:auto">';
        echo '<h1 style="color:#482326">Kesalahan aplikasi</h1>';
        echo '<p><strong>' . htmlspecialchars($e->getMessage()) . '</strong></p>';
        echo '<pre style="white-space:pre-wrap;background:#F5E9D2;padding:1rem;border-radius:12px">' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
        echo '</body></html>';
        exit;
    }

    error_log((string) $e);
    http_response_code(500);
    View::render('errors/500', ['title' => 'Terjadi kesalahan'], 'layouts/app');
}
