<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

class Auth
{
    private static ?array $cachedUser = null;

    public static function user(): ?array
    {
        if (self::$cachedUser !== null) {
            return self::$cachedUser;
        }

        $id = Session::get('user_id');
        if (!$id) {
            return null;
        }

        $user = User::find((int) $id);
        if (!$user) {
            Session::forget('user_id');
            return null;
        }

        self::$cachedUser = $user;
        return $user;
    }

    public static function id(): ?int
    {
        return isset(self::user()['id']) ? (int) self::user()['id'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    public static function attempt(string $email, string $password): bool
    {
        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        if (($user['status'] ?? 'aktif') !== 'aktif') {
            return false;
        }

        Session::regenerate();
        Session::set('user_id', (int) $user['id']);
        unset($_SESSION['_csrf']);
        self::$cachedUser = $user;
        return true;
    }

    public static function loginAs(int $userId): void
    {
        Session::regenerate();
        Session::set('user_id', $userId);
        self::$cachedUser = null;
    }

    public static function logout(): void
    {
        Session::forget('user_id');
        unset($_SESSION['_csrf']);
        self::$cachedUser = null;
        Session::regenerate();
    }

    public static function requireLogin(): array
    {
        $user = self::user();
        if (!$user) {
            Session::set('intended', $_SERVER['REQUEST_URI'] ?? '/');
            flash('info', 'Silakan masuk terlebih dahulu.');
            redirect('/masuk');
        }
        return $user;
    }

    public static function requireRole(string ...$roles): array
    {
        $user = self::requireLogin();
        if (!in_array($user['role'], $roles, true)) {
            http_response_code(403);
            \App\Core\View::render('errors/403', ['title' => 'Akses ditolak'], 'layouts/app');
            exit;
        }
        return $user;
    }

    public static function isCustomer(): bool
    {
        return self::role() === 'customer';
    }

    public static function isTailor(): bool
    {
        return self::role() === 'tailor';
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }
}
