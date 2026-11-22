<?php
$role = $authUser['role'] ?? 'customer';
$current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$titleParts = explode(' — ', (string) ($title ?? 'Dasbor'));
$plainTitle = $titleParts[0] ?? 'Dasbor';
$home = $role === 'tailor' ? '/penjahit/dashboard' : '/admin';
$unread = 0;
try {
    $unread = \App\Models\Notification::unreadCount((int) $authUser['id']);
} catch (Throwable) {
    $unread = 0;
}
if ($role === 'tailor') {
    $mobileItems = [
        ['href' => '/penjahit/dashboard', 'label' => 'Dasbor'],
        ['href' => '/penjahit/pesanan', 'label' => 'Pesanan'],
        ['href' => '/penjahit/permintaan', 'label' => 'Permintaan'],
        ['href' => '/penjahit/kunjungan', 'label' => 'Kunjungan'],
        ['href' => '/penjahit/profil', 'label' => 'Profil'],
        ['href' => '/penjahit/verifikasi', 'label' => 'Verifikasi'],
    ];
} else {
    $mobileItems = [
        ['href' => '/admin', 'label' => 'Dasbor'],
        ['href' => '/admin/verifikasi', 'label' => 'Verifikasi'],
        ['href' => '/admin/pengguna', 'label' => 'Pengguna'],
        ['href' => '/admin/pesanan', 'label' => 'Pesanan'],
        ['href' => '/admin/sengketa', 'label' => 'Sengketa'],
        ['href' => '/admin/pengaturan', 'label' => 'Pengaturan'],
    ];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
    <title><?= e($title ?? 'Dasbor — Jahit-In') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('img/logo-mark.svg') ?>">
    <link rel="preload" href="<?= asset('fonts/inter-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset('fonts/playfair-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <?php if (!empty($useMap)): ?>
        <link rel="stylesheet" href="<?= asset('vendor/leaflet/leaflet.css') ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <?php require base_path('app/Views/partials/sidebar.php'); ?>

    <div class="lg:pl-[264px]">
        <header class="sticky top-0 z-30 border-b border-line bg-surface/95 backdrop-blur-none">
            <div class="flex min-h-[64px] items-center justify-between gap-3 px-4 py-3 lg:px-8">
                <div class="min-w-0">
                    <p class="text-[10.5px] font-semibold uppercase tracking-[0.12em] text-gold-deep"><?= $role === 'tailor' ? 'Panel penjahit' : 'Panel admin' ?></p>
                    <h1 class="truncate font-display text-[20px] font-semibold leading-tight text-maroon sm:text-[23px]"><?= e($plainTitle) ?></h1>
                </div>
                <div class="flex flex-none items-center gap-2">
                    <a href="<?= url('/notifikasi') ?>" class="relative grid h-10 w-10 place-items-center rounded-full border border-line bg-cream text-maroon hover:border-maroon/30" aria-label="Notifikasi">
                        <?= icon('chat', 'h-5 w-5') ?>
                        <?php if ($unread): ?><span class="absolute -right-1 -top-1 grid h-4 min-w-4 place-items-center rounded-full bg-maroon px-1 text-[10px] font-bold text-cream"><?= $unread > 9 ? '9+' : $unread ?></span><?php endif; ?>
                    </a>
                    <a href="<?= url($role === 'tailor' ? '/penjahit/profil' : '/admin') ?>" class="hidden items-center gap-2 rounded-full border border-line bg-cream py-1.5 pl-1.5 pr-3 sm:flex">
                        <span class="avatar h-7 w-7 text-[10px]"><?= e(initials($authUser['name'])) ?></span>
                        <span class="max-w-[120px] truncate text-[12px] font-semibold text-maroon"><?= e($authUser['name']) ?></span>
                    </a>
                    <a href="<?= url('/') ?>" class="hidden rounded-lg p-2 text-muted hover:bg-cream hover:text-maroon sm:grid" aria-label="Kembali ke situs publik" title="Situs publik">
                        <?= icon('home', 'h-5 w-5') ?>
                    </a>
                </div>
            </div>
            <div class="scroll-x flex gap-1 border-t border-line/70 px-3 py-2 lg:hidden">
                <?php foreach ($mobileItems as $item): ?>
                    <?php $isActive = $item['href'] === $home ? $current === $item['href'] : str_starts_with($current, $item['href']); ?>
                    <a href="<?= url($item['href']) ?>" class="chip whitespace-nowrap <?= $isActive ? 'chip-active' : '' ?>"><?= e($item['label']) ?></a>
                <?php endforeach; ?>
            </div>
        </header>

        <?php require base_path('app/Views/partials/flash.php'); ?>

        <main class="mx-auto w-full max-w-[1240px] px-4 py-6 lg:px-8 lg:py-8">
            <?= $content ?>
        </main>

        <footer class="px-4 pb-8 text-center text-[11px] text-muted lg:px-8">
            Jahit-In Rilis 1 · <?= $role === 'tailor' ? 'Pastikan hanya menerima pesanan sesuai kapasitas.' : 'Keputusan admin dicatat pada riwayat pesanan dan sengketa.' ?>
        </footer>
    </div>

    <?php if (!empty($useMap)): ?>
        <script src="<?= asset('vendor/leaflet/leaflet.js') ?>"></script>
    <?php endif; ?>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
