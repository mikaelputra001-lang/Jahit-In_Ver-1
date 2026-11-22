<?php
$isAuthed = !empty($authUser);
$unread = 0;
if ($isAuthed) {
    try {
        $unread = \App\Models\Notification::unreadCount((int) $authUser['id']);
    } catch (Throwable) {
        $unread = 0;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
    <title><?= e($title ?? 'Masuk — Jahit-In') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('img/logo-mark.svg') ?>">
    <link rel="preload" href="<?= asset('fonts/inter-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset('fonts/playfair-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-[minmax(0,1fr)_minmax(460px,0.9fr)]">
        <aside class="relative hidden overflow-hidden bg-maroon p-10 text-cream lg:flex lg:flex-col lg:justify-between xl:p-14">
            <div class="batik-surface absolute inset-0 opacity-60" aria-hidden="true"></div>
            <div class="relative z-10">
                <a href="<?= url('/') ?>" class="inline-flex items-center gap-2.5">
                    <img src="<?= asset('img/logo-mark.svg') ?>" alt="" class="h-11 w-11 rounded-xl">
                    <span>
                        <span class="block font-display text-[27px] font-semibold leading-none text-cream">Jahit-In</span>
                        <span class="mt-1 block text-[10px] font-medium uppercase tracking-[0.2em] text-cream/50">Jasa jahit lokal</span>
                    </span>
                </a>
            </div>
            <div class="relative z-10 max-w-md">
                <p class="eyebrow !text-gold">Jahit tanpa tebak-tebakan</p>
                <h1 class="mt-5 font-display text-[42px] font-semibold leading-[1.08] tracking-tight text-cream xl:text-[48px]">Harga jelas.<br>Progres terlihat.<br>Dana aman.</h1>
                <p class="mt-5 text-[15px] leading-relaxed text-cream/70">Setiap pesanan melewati konfirmasi harga, pembayaran awal, dan persetujuan akhir. Uang ditahan platform sampai Anda mengonfirmasi pesanan selesai.</p>
                <ul class="mt-8 space-y-3.5 text-[13.5px] text-cream/80">
                    <li class="flex items-start gap-3"><span class="mt-0.5 grid h-6 w-6 place-items-center rounded-full bg-gold/15 text-gold"><?= icon('check', 'h-3.5 w-3.5') ?></span>Penjahit diverifikasi dokumen usaha</li>
                    <li class="flex items-start gap-3"><span class="mt-0.5 grid h-6 w-6 place-items-center rounded-full bg-gold/15 text-gold"><?= icon('check', 'h-3.5 w-3.5') ?></span>Pembayaran awal 30–50% setelah harga disetujui</li>
                    <li class="flex items-start gap-3"><span class="mt-0.5 grid h-6 w-6 place-items-center rounded-full bg-gold/15 text-gold"><?= icon('check', 'h-3.5 w-3.5') ?></span>Garansi revisi 7 hari setelah pesanan selesai</li>
                </ul>
            </div>
            <p class="relative z-10 text-[11px] text-cream/40">Mode demo Rilis 1 · Data contoh, bukan layanan produksi.</p>
        </aside>

        <div class="flex flex-col">
            <div class="flex items-center justify-between px-5 py-4 lg:justify-end lg:px-8">
                <a href="<?= url('/') ?>" class="flex items-center gap-2 lg:hidden">
                    <img src="<?= asset('img/logo-mark.svg') ?>" alt="" class="h-9 w-9 rounded-lg">
                    <span class="font-display text-xl font-semibold text-maroon">Jahit-In</span>
                </a>
                <a href="<?= url('/') ?>" class="inline-flex items-center gap-1.5 text-[13px] font-medium text-muted hover:text-maroon">
                    <?= icon('arrow-left', 'h-4 w-4') ?> Kembali ke beranda
                </a>
            </div>
            <?php require base_path('app/Views/partials/flash.php'); ?>
            <div class="flex flex-1 items-center justify-center px-5 pb-10 pt-4 sm:px-8">
                <div class="w-full max-w-[420px]"><?= $content ?></div>
            </div>
            <div class="px-5 pb-6 text-center text-[11px] text-muted sm:px-8">
                Dengan masuk atau mendaftar, Anda menyetujui <a class="link" href="<?= url('/syarat') ?>">syarat</a> dan <a class="link" href="<?= url('/privasi') ?>">kebijakan privasi</a>.
            </div>
        </div>
    </div>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
