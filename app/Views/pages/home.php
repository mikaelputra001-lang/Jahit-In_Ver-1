<?php
$permak = null;
$jahitBaru = null;
foreach ($categories as $category) {
    if ($category['category'] === 'permak') {
        $permak = $category;
    }
    if ($category['category'] === 'jahit_baru') {
        $jahitBaru = $category;
    }
}
?>
<section class="hero-shell batik-surface">
    <div class="container-page grid items-center gap-10 py-12 lg:grid-cols-[1.05fr_0.95fr] lg:py-20">
        <div>
            <p class="eyebrow">Jahit lokal, tanpa tebak-tebakan</p>
            <h1 class="display-hero mt-5 max-w-2xl text-maroon">Jahit rapi, harga jelas, tanpa drama.</h1>
            <p class="lead mt-5 max-w-xl">Temukan penjahit lokal terverifikasi untuk jahit baru atau permak. Harga final disepakati sebelum kain dipotong, progres dilaporkan bertahap, dan dana ditahan sampai pesanan selesai.</p>
            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                <a href="<?= url('/cari') ?>" class="btn btn-primary btn-lg"><?= icon('search', 'h-5 w-5') ?> Cari penjahit</a>
                <a href="<?= url('/cara-kerja') ?>" class="btn btn-outline btn-lg">Lihat cara kerja <?= icon('arrow-right', 'h-4 w-4') ?></a>
            </div>
            <ul class="mt-7 flex flex-wrap gap-x-5 gap-y-2 text-[12px] font-medium text-maroon/80">
                <li class="flex items-center gap-1.5"><?= icon('verified', 'h-4 w-4 text-gold-deep') ?> Penjahit terverifikasi</li>
                <li class="flex items-center gap-1.5"><?= icon('wallet', 'h-4 w-4 text-gold-deep') ?> Dana ditahan platform</li>
                <li class="flex items-center gap-1.5"><?= icon('refresh', 'h-4 w-4 text-gold-deep') ?> Garansi revisi 7 hari</li>
            </ul>
        </div>

        <div class="relative mx-auto w-full max-w-[500px]">
            <div class="hero-visual">
                <img src="<?= asset('img/portfolios/kemeja.svg') ?>" alt="Ilustrasi kemeja hasil jahitan demo" width="800" height="600">
                <div class="flex items-center justify-between gap-3 px-1 pt-3">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gold-deep">Contoh hasil kerja</p>
                        <p class="font-display text-[17px] font-semibold text-maroon">Kemeja kerja</p>
                    </div>
                    <span class="badge badge-gold">Ilustrasi demo</span>
                </div>
            </div>
            <div class="floating-trust">
                <div class="flex items-start gap-2.5">
                    <span class="mt-0.5 grid h-8 w-8 flex-none place-items-center rounded-full bg-maroon text-gold"><?= icon('check', 'h-4 w-4') ?></span>
                    <div>
                        <p class="text-[12.5px] font-semibold leading-tight text-maroon">Harga final disetujui dulu</p>
                        <p class="mt-1 text-[11px] leading-snug text-muted">Baru kain dipotong setelah Anda setuju.</p>
                    </div>
                </div>
            </div>
            <div class="absolute -left-2 top-5 hidden rounded-xl border border-line bg-surface px-3 py-2 shadow-sm sm:block">
                <p class="text-[9.5px] font-semibold uppercase tracking-wide text-muted">Pembayaran awal</p>
                <p class="font-display text-[18px] font-semibold text-maroon">30–50%</p>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-line bg-surface">
    <div class="container-page grid grid-cols-2 divide-x divide-line py-6 sm:grid-cols-4">
        <div class="px-3 text-center">
            <p class="stat-value"><?= (int) $stats['tailors'] ?></p>
            <p class="mt-1 text-[11px] font-medium text-muted">Penjahit terverifikasi</p>
        </div>
        <div class="px-3 text-center">
            <p class="stat-value"><?= (int) $stats['services'] ?></p>
            <p class="mt-1 text-[11px] font-medium text-muted">Jenis layanan</p>
        </div>
        <div class="px-3 text-center">
            <p class="stat-value"><?= (int) $stats['cities'] ?></p>
            <p class="mt-1 text-[11px] font-medium text-muted">Kota layanan</p>
        </div>
        <div class="px-3 text-center">
            <p class="stat-value">7 hari</p>
            <p class="mt-1 text-[11px] font-medium text-muted">Garansi revisi</p>
        </div>
    </div>
    <div class="container-page pb-3 text-center">
        <p class="text-[10px] text-muted/80">Angka berasal dari data demo bawaan aplikasi.</p>
    </div>
</section>

<section class="section">
    <div class="container-page">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Pilih kebutuhan</p>
                <h2 class="display-page mt-3 text-maroon">Mau permak atau jahit baru?</h2>
                <p class="lead mt-2 max-w-xl">Harga ditampilkan sebagai rentang awal. Penjahit tetap mengajukan harga final berdasarkan tingkat kesulitan dan bahan.</p>
            </div>
            <a href="<?= url('/cari') ?>" class="btn btn-outline">Semua penjahit <?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>
        <div class="mt-8 grid gap-4 md:grid-cols-2">
            <a href="<?= url('/cari?kategori=permak') ?>" class="category-tile !p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="category-icon"><?= icon('needle', 'h-6 w-6') ?></div>
                    <span class="badge badge-gold">Mulai <?= format_rupiah((int) ($permak['min_price'] ?? 5000)) ?></span>
                </div>
                <div>
                    <h3 class="font-display text-[24px] font-semibold text-maroon">Permak pakaian</h3>
                    <p class="mt-1.5 text-[13px] leading-relaxed text-ink/70">Potong bawah, ganti resleting, kecilkan badan, atau perbaiki jahitan yang lepas. Cocok untuk pakaian yang masih sayang dipakai.</p>
                </div>
                <span class="mt-2 inline-flex items-center gap-1 text-[12.5px] font-semibold text-maroon">Lihat penjahit permak <?= icon('arrow-right', 'h-4 w-4') ?></span>
            </a>
            <a href="<?= url('/cari?kategori=jahit_baru') ?>" class="category-tile !p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="category-icon"><?= icon('scissors', 'h-6 w-6') ?></div>
                    <span class="badge badge-gold">Mulai <?= format_rupiah((int) ($jahitBaru['min_price'] ?? 30000)) ?></span>
                </div>
                <div>
                    <h3 class="font-display text-[24px] font-semibold text-maroon">Jahit baru</h3>
                    <p class="mt-1.5 text-[13px] leading-relaxed text-ink/70">Kemeja, gamis, daster, seragam keluarga, atau model dari referensi. Tentukan bahan dari Anda atau dari penjahit.</p>
                </div>
                <span class="mt-2 inline-flex items-center gap-1 text-[12.5px] font-semibold text-maroon">Lihat penjahit jahit baru <?= icon('arrow-right', 'h-4 w-4') ?></span>
            </a>
        </div>
    </div>
</section>

<section class="border-y border-line bg-surface">
    <div class="container-page section">
        <div class="max-w-2xl">
            <p class="eyebrow">Alur yang jelas</p>
            <h2 class="display-page mt-3">Empat langkah, tidak ada kejutan.</h2>
            <p class="lead mt-2">Setiap perubahan harga dan status tercatat pada pesanan, sehingga pelanggan dan penjahit melihat kesepakatan yang sama.</p>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php
            $steps = [
                ['icon' => 'search', 'title' => 'Pilih penjahit', 'text' => 'Bandingkan layanan, rentang harga, ulasan demo, dan ketersediaan. Cek apakah menerima kunjungan.'],
                ['icon' => 'request', 'title' => 'Ajukan pesanan', 'text' => 'Tentukan bahan, lingkup pekerjaan, ukuran, dan referensi model. Bisa juga membuka permintaan terbuka.'],
                ['icon' => 'check', 'title' => 'Setujui harga', 'text' => 'Penjahit mengajukan harga final dan estimasi. Pesanan berjalan hanya setelah Anda menyetujui.'],
                ['icon' => 'package', 'title' => 'Pantau & selesai', 'text' => 'Ikuti progres Diukur sampai Siap. Dana diteruskan setelah Anda konfirmasi selesai, dengan garansi revisi 7 hari.'],
            ];
            ?>
            <?php foreach ($steps as $i => $step): ?>
                <div class="card card-padded relative">
                    <span class="absolute right-4 top-4 font-display text-[34px] font-semibold leading-none text-maroon/10">0<?= $i + 1 ?></span>
                    <div class="category-icon"><?= icon($step['icon'], 'h-5 w-5') ?></div>
                    <h3 class="mt-4 font-sans text-[15px] font-semibold text-maroon"><?= e($step['title']) ?></h3>
                    <p class="mt-1.5 text-[12.5px] leading-relaxed text-muted"><?= e($step['text']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-page">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Pilihan awal</p>
                <h2 class="display-page mt-3">Penjahit di sekitar Yogyakarta</h2>
                <p class="lead mt-2 max-w-xl">Profil di bawah adalah data demo untuk memperlihatkan cara kerja platform, bukan penjahit sungguhan.</p>
            </div>
            <span class="badge badge-neutral">Data demo</span>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($tailors as $tailor): ?>
                <?php require base_path('app/Views/partials/tailor-card.php'); ?>
            <?php endforeach; ?>
        </div>
        <div class="mt-6 text-center">
            <a href="<?= url('/cari') ?>" class="btn btn-secondary">Lihat semua penjahit <?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>
    </div>
</section>

<section class="border-y border-line bg-surface">
    <div class="container-page section">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Layanan populer</p>
                <h2 class="display-page mt-3">Contoh layanan dan rentang harga</h2>
            </div>
            <p class="max-w-sm text-[12px] leading-relaxed text-muted">Harga akhir ditentukan penjahit setelah detail bahan, model, dan tingkat kesulitan dikonfirmasi.</p>
        </div>
        <div class="mt-8 grid gap-3 md:grid-cols-2">
            <?php foreach ($popularServices as $service): ?>
                <article class="card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-sans text-[15px] font-semibold text-maroon"><?= e($service['name']) ?></h3>
                            <span class="badge <?= $service['category'] === 'permak' ? 'badge-gold' : 'badge-maroon' ?>"><?= e(\App\Support\Status::serviceCategory($service['category'])) ?></span>
                        </div>
                        <p class="mt-1 text-[12px] text-muted"><?= e($service['business_name']) ?> · <?= e($service['city']) ?> · estimasi <?= (int) $service['estimated_days'] ?> hari</p>
                        <p class="mt-1.5 text-[12px] font-medium text-maroon"><?= format_rupiah_range((int) $service['price_min'], (int) $service['price_max']) ?></p>
                    </div>
                    <a href="<?= url('/penjahit/' . $service['tailor_id']) ?>" class="btn btn-sm btn-outline flex-none">Lihat penjahit</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-page grid gap-6 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
        <div>
            <p class="eyebrow">Perlindungan dasar</p>
            <h2 class="display-page mt-3">Uang tidak langsung berpindah ke penjahit.</h2>
            <p class="lead mt-3">Jahit-In menahan dana pembayaran sampai pesanan dikonfirmasi selesai. Bila ada masalah, percakapan dan riwayat pembayaran dapat ditinjau admin.</p>
            <ul class="mt-6 space-y-4">
                <li class="flex gap-3">
                    <span class="mt-0.5 grid h-9 w-9 flex-none place-items-center rounded-lg bg-maroon/5 text-maroon"><?= icon('wallet', 'h-4.5 w-4.5') ?></span>
                    <div><p class="text-[14px] font-semibold text-maroon">DP 30–50%, sisanya saat siap</p><p class="mt-0.5 text-[12.5px] leading-relaxed text-muted">Permak di bawah ambang tertentu dibayar penuh di awal. Ketentuan ditampilkan sebelum membayar.</p></div>
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 grid h-9 w-9 flex-none place-items-center rounded-lg bg-maroon/5 text-maroon"><?= icon('refresh', 'h-4.5 w-4.5') ?></span>
                    <div><p class="text-[14px] font-semibold text-maroon">Revisi 7 hari, bukan pengembalian uang otomatis</p><p class="mt-0.5 text-[12.5px] leading-relaxed text-muted">Revisi berlaku untuk kesalahan jahitan sesuai kesepakatan. Perubahan model baru dapat dihitung terpisah.</p></div>
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 grid h-9 w-9 flex-none place-items-center rounded-lg bg-maroon/5 text-maroon"><?= icon('flag', 'h-4.5 w-4.5') ?></span>
                    <div><p class="text-[14px] font-semibold text-maroon">Sengketa ditangani admin</p><p class="mt-0.5 text-[12.5px] leading-relaxed text-muted">Kedua pihak dapat melampirkan kronologi dan bukti. Keputusan dapat berupa lanjut pesanan atau pengembalian dana.</p></div>
                </li>
            </ul>
        </div>
        <div class="batik-panel card !border-line p-6 sm:p-8">
            <div class="mx-auto max-w-md">
                <div class="rounded-xl border border-line bg-surface p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Ringkasan pesanan demo</p>
                            <p class="font-display text-[20px] font-semibold text-maroon">Kemeja kerja</p>
                        </div>
                        <span class="badge badge-info">Dikerjakan</span>
                    </div>
                    <div class="mt-5 space-y-2.5 text-[12.5px]">
                        <div class="flex justify-between gap-4"><span class="text-muted">Harga disepakati</span><span class="font-semibold text-maroon">Rp60.000</span></div>
                        <div class="flex justify-between gap-4"><span class="text-muted">Pembayaran awal 30%</span><span class="font-semibold text-maroon">Rp18.000</span></div>
                        <div class="flex justify-between gap-4"><span class="text-muted">Sisa saat siap</span><span class="font-semibold text-maroon">Rp42.000</span></div>
                    </div>
                    <div class="mt-5"><?php require base_path('app/Views/partials/progress.php'); ?></div>
                    <p class="mt-4 rounded-lg bg-cream px-3 py-2 text-[11px] leading-relaxed text-muted">Dana ditahan platform. Penjahit menerima bagian bersih setelah pesanan selesai dan masa sengketa dasar terlewati.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="border-t border-line bg-maroon text-cream">
    <div class="container-page grid items-center gap-6 py-10 md:grid-cols-[1fr_auto]">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gold">Untuk penjahit lokal</p>
            <h2 class="mt-2 font-display text-[28px] font-semibold leading-tight text-cream">Punya keahlian menjahit? Buka lapak tanpa biaya pendaftaran.</h2>
            <p class="mt-2 max-w-2xl text-[13px] leading-relaxed text-cream/65">Lengkapi profil usaha, unggah dokumen verifikasi, dan atur sendiri layanan, harga, radius, serta ketersediaan kunjungan.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="<?= url('/daftar?peran=tailor') ?>" class="btn btn-primary">Daftar sebagai penjahit</a>
            <a href="<?= url('/cara-kerja#penjahit') ?>" class="btn btn-outline !border-cream/30 !text-cream hover:!bg-white/10">Pelajari verifikasi</a>
        </div>
    </div>
</section>

<section class="container-page py-10">
    <div class="notice">
        <strong class="text-maroon">Catatan demo:</strong> seluruh nama penjahit, ulasan, portofolio, pesanan, dan pembayaran pada aplikasi ini adalah data contoh. Pembayaran menggunakan gateway simulasi dan tidak memproses uang nyata. Fitur yang belum masuk Rilis 1 tidak ditampilkan sebagai fitur aktif.
    </div>
</section>
