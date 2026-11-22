<?php
$role = $authUser['role'] ?? 'customer';
$current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($role === 'tailor') {
    $items = [
        ['href' => '/penjahit/dashboard', 'label' => 'Dasbor', 'icon' => 'dashboard'],
        ['href' => '/penjahit/pesanan', 'label' => 'Pesanan masuk', 'icon' => 'orders'],
        ['href' => '/penjahit/permintaan', 'label' => 'Permintaan sekitar', 'icon' => 'request'],
        ['href' => '/penjahit/kunjungan', 'label' => 'Kunjungan', 'icon' => 'visit'],
        ['href' => '/penjahit/layanan', 'label' => 'Layanan & harga', 'icon' => 'services'],
        ['href' => '/penjahit/portofolio', 'label' => 'Portofolio', 'icon' => 'image'],
        ['href' => '/penjahit/pendapatan', 'label' => 'Pendapatan', 'icon' => 'wallet'],
        ['href' => '/penjahit/profil', 'label' => 'Profil usaha', 'icon' => 'user'],
        ['href' => '/penjahit/verifikasi', 'label' => 'Verifikasi', 'icon' => 'verified'],
    ];
    $roleLabel = 'Panel penjahit';
    $home = '/penjahit/dashboard';
} else {
    $items = [
        ['href' => '/admin', 'label' => 'Dasbor', 'icon' => 'dashboard'],
        ['href' => '/admin/verifikasi', 'label' => 'Verifikasi penjahit', 'icon' => 'verified'],
        ['href' => '/admin/pengguna', 'label' => 'Pengguna', 'icon' => 'users'],
        ['href' => '/admin/pesanan', 'label' => 'Pesanan', 'icon' => 'orders'],
        ['href' => '/admin/pembayaran', 'label' => 'Pembayaran', 'icon' => 'wallet'],
        ['href' => '/admin/sengketa', 'label' => 'Sengketa', 'icon' => 'flag'],
        ['href' => '/admin/pengaturan', 'label' => 'Pengaturan', 'icon' => 'settings'],
    ];
    $roleLabel = 'Panel admin';
    $home = '/admin';
}
$unread = 0;
try {
    $unread = \App\Models\Notification::unreadCount((int) $authUser['id']);
} catch (Throwable) {
    $unread = 0;
}
?>
<aside class="fixed inset-y-0 left-0 z-40 hidden w-[264px] flex-col bg-maroon text-cream lg:flex">
    <div class="flex h-[68px] items-center gap-2.5 border-b border-white/10 px-5">
        <a href="<?= url($home) ?>" class="flex items-center gap-2.5">
            <img src="<?= asset('img/logo-mark.svg') ?>" alt="" class="h-9 w-9 rounded-lg">
            <span>
                <span class="block font-display text-[21px] font-semibold leading-none">Jahit-In</span>
                <span class="mt-1 block text-[9px] font-semibold uppercase tracking-[0.18em] text-gold/80"><?= e($roleLabel) ?></span>
            </span>
        </a>
    </div>

    <div class="flex items-center gap-3 border-b border-white/10 px-5 py-4">
        <span class="avatar h-10 w-10 bg-gold text-maroon-deep"><?= e(initials($authUser['name'])) ?></span>
        <div class="min-w-0">
            <p class="truncate text-[13px] font-semibold text-cream"><?= e($authUser['name']) ?></p>
            <p class="truncate text-[11px] text-cream/50"><?= e($authUser['email']) ?></p>
        </div>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi panel">
        <?php foreach ($items as $item): ?>
            <?php
            $isActive = $item['href'] === $home
                ? $current === $item['href']
                : str_starts_with($current, $item['href']);
            ?>
            <a href="<?= url($item['href']) ?>" class="sidebar-link <?= $isActive ? 'sidebar-link-active' : '' ?>">
                <?= icon($item['icon'], 'h-[18px] w-[18px] flex-none') ?>
                <span class="flex-1"><?= e($item['label']) ?></span>
                <?php if ($item['href'] === '/penjahit/verifikasi' && ($tailor['verification_status'] ?? '') === 'pending'): ?>
                    <span class="h-2 w-2 rounded-full bg-gold"></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="border-t border-white/10 p-3">
        <a href="<?= url('/cari') ?>" class="sidebar-link"><?= icon('search', 'h-[18px] w-[18px]') ?> Lihat situs publik</a>
        <a href="<?= url('/notifikasi') ?>" class="sidebar-link">
            <?= icon('chat', 'h-[18px] w-[18px]') ?>
            <span class="flex-1">Notifikasi</span>
            <?php if ($unread): ?><span class="rounded-full bg-gold px-1.5 py-0.5 text-[10px] font-bold text-maroon-deep"><?= $unread ?></span><?php endif; ?>
        </a>
        <form method="post" action="<?= url('/keluar') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="sidebar-link w-full text-left"><?= icon('logout', 'h-[18px] w-[18px]') ?> Keluar</button>
        </form>
    </div>
</aside>
