<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;
use App\Services\OrderPolicy;
use App\Support\Status;

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null) {
            return $default;
        }
        return match (strtolower((string) $value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'null', '(null)' => null,
            'empty', '(empty)' => '',
            default => $value,
        };
    }
}

if (!function_exists('config')) {
    function config(?string $key = null, mixed $default = null): mixed
    {
        $config = $GLOBALS['__config'] ?? [];
        if ($key === null) {
            return $config;
        }
        $value = $config;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return BASE_PATH . ($path !== '' ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('public_path')) {
    function public_path(string $path = ''): string
    {
        return base_path('public' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        return config('url', '') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('media_url')) {
    function media_url(?string $path): string
    {
        if (!$path) {
            return asset('img/placeholder-garment.svg');
        }
        if (str_starts_with($path, 'assets/') || str_starts_with($path, 'http')) {
            return str_starts_with($path, 'http') ? $path : asset(substr($path, 7));
        }
        return url('uploads/' . ltrim($path, '/'));
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        return $GLOBALS['__old'][$key] ?? $default;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(\App\Core\Csrf::token()) . '">';
    }
}

if (!function_exists('auth')) {
    function auth(): ?array
    {
        return Auth::user();
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah(int|float|null $amount): string
    {
        if ($amount === null) {
            return '—';
        }
        return 'Rp' . number_format((float) $amount, 0, ',', '.');
    }
}

if (!function_exists('format_rupiah_range')) {
    function format_rupiah_range(int|float|null $min, int|float|null $max): string
    {
        if ($min === null && $max === null) {
            return 'Rentang harga belum diatur';
        }
        if ($min !== null && $max !== null && (int) $min !== (int) $max) {
            return format_rupiah($min) . '–' . format_rupiah($max);
        }
        return format_rupiah($min ?? $max);
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $date, bool $withTime = false): string
    {
        if (!$date) {
            return '—';
        }
        $timestamp = strtotime($date);
        if (!$timestamp) {
            return '—';
        }
        $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $text = date('j', $timestamp) . ' ' . $months[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
        return $withTime ? $text . ', ' . date('H:i', $timestamp) : $text;
    }
}

if (!function_exists('time_ago')) {
    function time_ago(?string $date): string
    {
        if (!$date) {
            return '';
        }
        $diff = time() - strtotime($date);
        if ($diff < 60) {
            return 'baru saja';
        }
        if ($diff < 3600) {
            return floor($diff / 60) . ' menit lalu';
        }
        if ($diff < 86400) {
            return floor($diff / 3600) . ' jam lalu';
        }
        if ($diff < 604800) {
            return floor($diff / 86400) . ' hari lalu';
        }
        return format_date($date);
    }
}

if (!function_exists('initials')) {
    function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }
        return $letters !== '' ? $letters : 'JI';
    }
}

if (!function_exists('status_label')) {
    function status_label(string $status, string $type = 'order'): string
    {
        return Status::label($type, $status);
    }
}

if (!function_exists('payment_type_label')) {
    function payment_type_label(string $type): string
    {
        return match ($type) {
            'dp' => 'Pembayaran awal',
            'pelunasan' => 'Pelunasan',
            'kunjungan' => 'Biaya kunjungan',
            default => ucfirst($type),
        };
    }
}

if (!function_exists('area_only')) {
    function area_only(?string $address, string $fallback = 'Area Yogyakarta'): string
    {
        $parts = array_values(array_filter(array_map('trim', explode(',', (string) $address))));
        if (!$parts) {
            return $fallback;
        }
        $last = (string) end($parts);
        $clean = trim((string) preg_replace('/\s*\(.*?\)\s*/', ' ', $last));
        return $clean !== '' ? $clean : $fallback;
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status, string $type = 'order', string $extra = ''): string
    {
        $class = Status::badgeClass($type, $status);
        return '<span class="badge ' . e($class) . ' ' . e($extra) . '">' . e(Status::label($type, $status)) . '</span>';
    }
}

if (!function_exists('icon')) {
    function icon(string $name, string $class = 'w-5 h-5'): string
    {
        static $icons = null;
        if ($icons === null) {
            $icons = require base_path('app/Support/icons.php');
        }
        $path = $icons[$name] ?? $icons['info'];
        return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
    }
}

if (!function_exists('stars')) {
    function stars(float $rating, string $class = 'w-4 h-4'): string
    {
        $out = '';
        for ($i = 1; $i <= 5; $i++) {
            $fill = $rating >= $i ? 'currentColor' : 'none';
            $out .= '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="' . $fill . '" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.4L12 17.4l-5.8 3 1.1-6.4L2.6 9.4l6.5-.9L12 2.6z"/></svg>';
        }
        return $out;
    }
}

if (!function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            $value = Database::fetch('SELECT value FROM settings WHERE `key` = ?', [$key]);
            return $value['value'] ?? $default;
        } catch (Throwable) {
            return $default;
        }
    }
}

if (!function_exists('setting_int')) {
    function setting_int(string $key, int $default = 0): int
    {
        return (int) setting($key, $default);
    }
}

if (!function_exists('flash')) {
    function flash(string $type, string $message): void
    {
        Session::flash($type, $message);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        header('Location: ' . url($path), true, 302);
        exit;
    }
}

if (!function_exists('back')) {
    function back(string $fallback = '/'): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $host = parse_url(config('url', ''), PHP_URL_HOST) ?: ($_SERVER['HTTP_HOST'] ?? '');
        if ($referer !== '' && (parse_url($referer, PHP_URL_HOST) === $host)) {
            header('Location: ' . $referer, true, 302);
            exit;
        }
        redirect($fallback);
    }
}

if (!function_exists('page_url')) {
    function page_url(array $params = []): string
    {
        $query = $_GET;
        foreach ($params as $key => $value) {
            if ($value === null || $value === '') {
                unset($query[$key]);
            } else {
                $query[$key] = $value;
            }
        }
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        return $path . ($query ? '?' . http_build_query($query) : '');
    }
}

if (!function_exists('upload_public_url')) {
    function upload_public_url(?string $path): string
    {
        return media_url($path);
    }
}

if (!function_exists('estimate_visit_fee')) {
    function estimate_visit_fee(float $distanceKm): int
    {
        return OrderPolicy::visitFee($distanceKm);
    }
}

if (!function_exists('demo_mode')) {
    function demo_mode(): bool
    {
        return (bool) config('demo', false);
    }
}

if (!function_exists('json_response')) {
    function json_response(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
