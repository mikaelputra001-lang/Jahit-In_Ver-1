<?php
$isAuthed = !empty($authUser);
$role = $authUser['role'] ?? 'guest';
$unread = 0;
if ($isAuthed) {
    try {
        $unread = \App\Models\Notification::unreadCount((int) $authUser['id']);
    } catch (Throwable) {
        $unread = 0;
    }
}
$roleHome = $role === 'admin' ? '/admin' : ($role === 'tailor' ? '/penjahit/dashboard' : '/pesanan');
$brandHref = $role === 'admin' ? '/admin' : ($role === 'tailor' ? '/penjahit/dashboard' : '/');
$current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
    <meta name="description" content="Jahit-In menghubungkan pelanggan dengan penjahit lokal terverifikasi. Harga jelas, progres transparan, dana ditahan sampai pesanan selesai.">
    <title><?= e($title ?? 'Jahit-In') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('img/logo-mark.svg') ?>">
    <link rel="preload" href="<?= asset('fonts/inter-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset('fonts/playfair-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <?php if (!empty($useMap)): ?>
        <link rel="stylesheet" href="<?= asset('vendor/leaflet/leaflet.css') ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased <?= $role === 'customer' ? 'bottom-safe' : '' ?>">
    <?php if (demo_mode()): ?>
        <div class="demo-bar">
            <div class="container-page flex flex-wrap items-center justify-center gap-x-2 gap-y-0.5 py-1.5 text-center">
                <span class="inline-flex items-center gap-1.5 font-semibold uppercase tracking-wider text-gold">
                    <?= icon('info', 'h-3.5 w-3.5') ?> Mode demo
                </span>
                <span class="text-cream/80">Data contoh untuk Rilis 1. Tidak ada transaksi atau pembayaran nyata.</span>
            </div>
        </div>
    <?php endif; ?>

    <header class="sticky top-0 z-40 border-b border-white/10 bg-maroon text-cream">
        <div class="container-page flex h-[66px] items-center justify-between gap-4">
            <a href="<?= url($brandHref) ?>" class="flex items-center gap-2.5" aria-label="Jahit-In, ke halaman utama">
                <img src="<?= asset('img/logo-mark.svg') ?>" alt="" class="h-10 w-10 rounded-xl">
                <span class="leading-none">
                    <span class="block font-display text-[23px] font-semibold tracking-tight text-cream">Jahit-In</span>
                    <span class="mt-0.5 block text-[9.5px] font-medium uppercase tracking-[0.18em] text-cream/55">Jasa jahit lokal</span>
                </span>
            </a>

            <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
                <a href="<?= url('/cari') ?>" class="nav-link <?= $current === '/cari' ? 'nav-link-active' : '' ?>">Cari Penjahit</a>
                <a href="<?= url('/cara-kerja') ?>" class="nav-link <?= $current === '/cara-kerja' ? 'nav-link-active' : '' ?>">Cara Kerja</a>
                <a href="<?= url('/tentang') ?>" class="nav-link <?= $current === '/tentang' ? 'nav-link-active' : '' ?>">Tentang</a>
                <?php if ($isAuthed && $role === 'customer'): ?>
                    <a href="<?= url('/pesanan') ?>" class="nav-link <?= str_starts_with($current, '/pesanan') ? 'nav-link-active' : '' ?>">Pesanan Saya</a>
                    <a href="<?= url('/permintaan') ?>" class="nav-link <?= str_starts_with($current, '/permintaan') ? 'nav-link-active' : '' ?>">Permintaan</a>
                <?php elseif ($isAuthed): ?>
                    <a href="<?= url($roleHome) ?>" class="nav-link">Dasbor</a>
                <?php endif; ?>
            </nav>

            <div class="hidden items-center gap-2 lg:flex">
                <?php if ($isAuthed): ?>
                    <a href="<?= url('/notifikasi') ?>" class="relative grid h-10 w-10 place-items-center rounded-full text-cream/80 transition hover:bg-white/10 hover:text-white" aria-label="Notifikasi<?= $unread ? ', ' . $unread . ' belum dibaca' : '' ?>">
                        <?= icon('chat', 'h-5 w-5') ?>
                        <?php if ($unread > 0): ?>
                            <span class="absolute right-1 top-1 grid h-4 min-w-4 place-items-center rounded-full bg-gold px-1 text-[10px] font-bold text-maroon-deep"><?= $unread > 9 ? '9+' : $unread ?></span>
                        <?php endif; ?>
                    </a>
                    <?php if ($role === 'customer'): ?>
                        <a href="<?= url('/akun') ?>" class="flex items-center gap-2 rounded-full border border-white/15 px-2 py-1.5 pr-3 transition hover:bg-white/10">
                            <span class="avatar h-8 w-8 bg-gold text-[11px] text-maroon-deep"><?= e(initials($authUser['name'])) ?></span>
                            <span class="max-w-[120px] truncate text-[13px] font-medium text-cream"><?= e(explode(' ', $authUser['name'])[0]) ?></span>
                        </a>
                    <?php else: ?>
                        <a href="<?= url($role === 'admin' ? '/admin' : '/penjahit/dashboard') ?>" class="btn btn-sm btn-primary">Dasbor</a>
                    <?php endif; ?>
                    <form method="post" action="<?= url('/keluar') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="grid h-10 w-10 place-items-center rounded-full text-cream/70 hover:bg-white/10 hover:text-white" aria-label="Keluar">
                            <?= icon('logout', 'h-5 w-5') ?>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?= url('/masuk') ?>" class="btn btn-sm btn-ghost !text-cream hover:!bg-white/10">Masuk</a>
                    <a href="<?= url('/daftar') ?>" class="btn btn-sm btn-primary">Daftar</a>
                <?php endif; ?>
            </div>

            <button type="button" class="grid h-10 w-10 place-items-center rounded-lg text-cream/90 hover:bg-white/10 lg:hidden" data-menu-toggle aria-expanded="false" aria-label="Buka menu">
                <?= icon('menu', 'h-6 w-6') ?>
            </button>
        </div>

        <div class="hidden border-t border-white/10 bg-maroon-deep lg:hidden" data-mobile-menu>
            <div class="container-page grid gap-1 py-3">
                <a href="<?= url('/cari') ?>" class="sidebar-link"><?= icon('search', 'h-5 w-5') ?> Cari Penjahit</a>
                <a href="<?= url('/cara-kerja') ?>" class="sidebar-link"><?= icon('info', 'h-5 w-5') ?> Cara Kerja</a>
                <a href="<?= url('/bantuan') ?>" class="sidebar-link"><?= icon('chat', 'h-5 w-5') ?> Pusat Bantuan</a>
                <?php if ($isAuthed && $role === 'customer'): ?>
                    <a href="<?= url('/pesanan') ?>" class="sidebar-link"><?= icon('orders', 'h-5 w-5') ?> Pesanan Saya</a>
                    <a href="<?= url('/permintaan') ?>" class="sidebar-link"><?= icon('request', 'h-5 w-5') ?> Permintaan Jahit</a>
                    <a href="<?= url('/kunjungan') ?>" class="sidebar-link"><?= icon('visit', 'h-5 w-5') ?> Kunjungan</a>
                    <a href="<?= url('/notifikasi') ?>" class="sidebar-link"><?= icon('chat', 'h-5 w-5') ?> Notifikasi <?= $unread ? '(' . $unread . ')' : '' ?></a>
                    <a href="<?= url('/akun') ?>" class="sidebar-link"><?= icon('user', 'h-5 w-5') ?> Akun Saya</a>
                    <form method="post" action="<?= url('/keluar') ?>" class="pt-1">
                        <?= csrf_field() ?>
                        <button type="submit" class="sidebar-link w-full text-left"><?= icon('logout', 'h-5 w-5') ?> Keluar</button>
                    </form>
                <?php elseif ($isAuthed): ?>
                    <a href="<?= url($roleHome) ?>" class="sidebar-link"><?= icon('dashboard', 'h-5 w-5') ?> Dasbor</a>
                    <a href="<?= url('/notifikasi') ?>" class="sidebar-link"><?= icon('chat', 'h-5 w-5') ?> Notifikasi</a>
                    <form method="post" action="<?= url('/keluar') ?>" class="pt-1">
                        <?= csrf_field() ?>
                        <button type="submit" class="sidebar-link w-full text-left"><?= icon('logout', 'h-5 w-5') ?> Keluar</button>
                    </form>
                <?php else: ?>
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        <a href="<?= url('/masuk') ?>" class="btn btn-outline !border-cream/30 !text-cream">Masuk</a>
                        <a href="<?= url('/daftar') ?>" class="btn btn-primary">Daftar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <?php require base_path('app/Views/partials/flash.php'); ?>

    <main id="konten"><?= $content ?></main>

    <footer class="mt-16 bg-maroon text-cream/75">
        <div class="batik-strip"></div>
        <div class="container-page grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-1">
                <div class="flex items-center gap-2.5">
                    <img src="<?= asset('img/logo-mark.svg') ?>" alt="" class="h-10 w-10 rounded-xl">
                    <span class="font-display text-2xl font-semibold text-cream">Jahit-In</span>
                </div>
                <p class="mt-4 max-w-xs text-[13px] leading-relaxed text-cream/65">Menghubungkan pelanggan dengan penjahit lokal terverifikasi. Harga disepakati lebih dulu, progres bisa dipantau, dana ditahan sampai pesanan selesai.</p>
                <p class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-gold/30 px-2.5 py-1 text-[11px] font-medium text-gold">
                    <?= icon('shield', 'h-3.5 w-3.5') ?> Yogyakarta · Rilis 1
                </p>
            </div>
            <div>
                <h3 class="font-sans text-[12px] font-semibold uppercase tracking-[0.14em] text-cream/45">Jelajahi</h3>
                <ul class="mt-4 space-y-2.5 text-[13px]">
                    <li><a class="hover:text-gold" href="<?= url('/cari') ?>">Cari penjahit</a></li>
                    <li><a class="hover:text-gold" href="<?= url('/cari?kategori=permak') ?>">Layanan permak</a></li>
                    <li><a class="hover:text-gold" href="<?= url('/cari?kategori=jahit_baru') ?>">Jahit baru</a></li>
                    <li><a class="hover:text-gold" href="<?= url('/permintaan/baru') ?>">Buat permintaan jahit</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-sans text-[12px] font-semibold uppercase tracking-[0.14em] text-cream/45">Bantuan</h3>
                <ul class="mt-4 space-y-2.5 text-[13px]">
                    <li><a class="hover:text-gold" href="<?= url('/cara-kerja') ?>">Cara kerja</a></li>
                    <li><a class="hover:text-gold" href="<?= url('/bantuan') ?>">Pusat bantuan</a></li>
                    <li><a class="hover:text-gold" href="<?= url('/privasi') ?>">Kebijakan privasi</a></li>
                    <li><a class="hover:text-gold" href="<?= url('/syarat') ?>">Syarat dan ketentuan</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-sans text-[12px] font-semibold uppercase tracking-[0.14em] text-cream/45">Untuk penjahit</h3>
                <ul class="mt-4 space-y-2.5 text-[13px]">
                    <li><a class="hover:text-gold" href="<?= url('/daftar?peran=tailor') ?>">Daftar sebagai penjahit</a></li>
                    <li><a class="hover:text-gold" href="<?= url('/cara-kerja#penjahit') ?>">Alur verifikasi</a></li>
                    <li><a class="hover:text-gold" href="<?= url('/masuk') ?>">Masuk dasbor penjahit</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="container-page flex flex-col gap-2 py-5 text-[11.5px] text-cream/45 sm:flex-row sm:items-center sm:justify-between">
                <p>© <?= date('Y') ?> Jahit-In. Proyek demo Rilis 1 — bukan layanan produksi.</p>
                <p>Dibangun dengan PHP native, MySQL, dan Tailwind CSS.</p>
            </div>
        </div>
    </footer>

    <?php if (($authUser['role'] ?? '') === 'customer' || !$isAuthed): ?>
        <nav class="mobile-nav md:hidden" aria-label="Navigasi bawah">
            <div class="mobile-nav-inner">
                <a href="<?= url($isAuthed ? '/pesanan' : '/') ?>" class="mobile-nav-link <?= $current === ($isAuthed ? '/pesanan' : '/') ? 'mobile-nav-link-active' : '' ?>">
                    <?= icon($isAuthed ? 'orders' : 'home', 'h-5 w-5') ?><span><?= $isAuthed ? 'Pesanan' : 'Beranda' ?></span>
                </a>
                <a href="<?= url('/cari') ?>" class="mobile-nav-link <?= $current === '/cari' ? 'mobile-nav-link-active' : '' ?>">
                    <?= icon('search', 'h-5 w-5') ?><span>Cari</span>
                </a>
                <?php if ($isAuthed): ?>
                    <a href="<?= url('/notifikasi') ?>" class="mobile-nav-link <?= str_starts_with($current, '/notifikasi') ? 'mobile-nav-link-active' : '' ?>">
                        <span class="relative"><?= icon('chat', 'h-5 w-5') ?><?php if ($unread): ?><span class="absolute -right-1.5 -top-1.5 h-2 w-2 rounded-full bg-gold"></span><?php endif; ?></span><span>Notifikasi</span>
                    </a>
                    <a href="<?= url('/akun') ?>" class="mobile-nav-link <?= str_starts_with($current, '/akun') || str_starts_with($current, '/ukuran') ? 'mobile-nav-link-active' : '' ?>">
                        <?= icon('user', 'h-5 w-5') ?><span>Akun</span>
                    </a>
                <?php else: ?>
                    <a href="<?= url('/masuk') ?>" class="mobile-nav-link <?= $current === '/masuk' ? 'mobile-nav-link-active' : '' ?>">
                        <?= icon('user', 'h-5 w-5') ?><span>Masuk</span>
                    </a>
                    <a href="<?= url('/bantuan') ?>" class="mobile-nav-link <?= $current === '/bantuan' ? 'mobile-nav-link-active' : '' ?>">
                        <?= icon('info', 'h-5 w-5') ?><span>Bantuan</span>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>

    <?php if (!empty($useMap)): ?>
        <script src="<?= asset('vendor/leaflet/leaflet.js') ?>"></script>
    <?php endif; ?>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
