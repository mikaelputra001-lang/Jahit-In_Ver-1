<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireLogin();
        View::render('notifications/index', [
            'title' => 'Notifikasi — Jahit-In',
            'notifications' => Notification::forUser((int) $user['id'], 60),
        ]);
    }

    public function read(string $id): void
    {
        $user = Auth::requireLogin();
        $notification = \App\Core\Database::fetch('SELECT * FROM notifications WHERE id = ? AND user_id = ?', [(int) $id, $user['id']]);
        if (!$notification) {
            $this->notFound('Notifikasi tidak ditemukan');
        }
        Notification::markRead((int) $notification['id'], (int) $user['id']);
        $link = (string) ($notification['link'] ?? '');
        if ($link !== '' && str_starts_with($link, '/') && !str_starts_with($link, '//')) {
            redirect($link);
        }
        redirect('/notifikasi');
    }

    public function readAll(): void
    {
        $user = Auth::requireLogin();
        Notification::markAllRead((int) $user['id']);
        flash('success', 'Semua notifikasi ditandai sudah dibaca.');
        back('/notifikasi');
    }
}
