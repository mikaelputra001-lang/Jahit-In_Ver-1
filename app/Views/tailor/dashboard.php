<?php
$reviewStats = $reviewStats ?? ['rating' => 0, 'review_count' => 0];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel penjahit</p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="display-page">Dasbor penjahit</h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Ringkasan pesanan, kunjungan, permintaan, dan pendapatan. Semua data adalah data demo Rilis 1.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?= url('/penjahit/pesanan') ?>" class="btn btn-sm btn-secondary"><?= icon('orders', 'h-4 w-4') ?> Pesanan masuk</a>
                <a href="<?= url('/penjahit/profil') ?>" class="btn btn-sm btn-outline"><?= icon('user', 'h-4 w-4') ?> Profil usaha</a>
            </div>
        </div>
    </div>
</section>

<section class="container-page py-7">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pesanan baru</p>
            <p class="stat-value mt-1"><?= (int) $stats['new'] ?></p>
            <a href="<?= url('/penjahit/pesanan?status=menunggu_konfirmasi') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Tinjau</a>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pesanan aktif</p>
            <p class="stat-value mt-1"><?= (int) $stats['active'] ?></p>
            <a href="<?= url('/penjahit/pesanan') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Pantau</a>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Siap diambil</p>
            <p class="stat-value mt-1"><?= (int) $stats['ready'] ?></p>
            <a href="<?= url('/penjahit/pesanan?status=siap') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Lihat</a>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Dana tertahan</p>
            <p class="stat-value mt-1"><?= format_rupiah((int) $stats['held']) ?></p>
            <a href="<?= url('/penjahit/pendapatan') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Rincian</a>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Cair bulan ini</p>
            <p class="stat-value mt-1"><?= format_rupiah((int) $stats['month']) ?></p>
            <a href="<?= url('/penjahit/pendapatan') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Pendapatan</a>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Permintaan sekitar</p>
            <p class="stat-value mt-1"><?= (int) $stats['requests'] ?></p>
            <a href="<?= url('/penjahit/permintaan') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Tawar</a>
        </div>
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            <div class="card card-padded">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Pesanan terbaru</h2>
                        <p class="mt-1 text-[12px] text-muted">Urutan berdasarkan status dan pembaruan terakhir.</p>
                    </div>
                    <a href="<?= url('/penjahit/pesanan') ?>" class="btn btn-sm btn-outline">Semua pesanan</a>
                </div>
                <?php if (!$orders): ?>
                    <div class="empty-state mt-4">
                        <p class="text-[13px] text-muted">Belum ada pesanan masuk.</p>
                    </div>
                <?php else: ?>
                    <div class="mt-4 space-y-3">
                        <?php foreach ($orders as $order): ?>
                            <article class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-surface px-4 py-3">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="<?= url('/penjahit/pesanan/' . $order['id']) ?>" class="font-sans text-[14px] font-semibold text-maroon hover:underline"><?= e($order['customer_name']) ?></a>
                                        <?= status_badge($order['status'], 'order') ?>
                                    </div>
                                    <p class="mt-0.5 text-[11.5px] text-muted"><?= e($order['code']) ?> · <?= e($order['service_name'] ?: 'Permintaan jahit') ?></p>
                                </div>
                                <div class="text-right">
                                    <?php if (!empty($order['agreed_price'])): ?>
                                        <p class="text-[12px] font-semibold text-maroon"><?= format_rupiah((int) $order['agreed_price']) ?></p>
                                    <?php elseif (!empty($order['proposed_price'])): ?>
                                        <p class="text-[12px] font-semibold text-maroon"><?= format_rupiah((int) $order['proposed_price']) ?></p>
                                    <?php else: ?>
                                        <p class="text-[12px] text-muted">Harga belum diajukan</p>
                                    <?php endif; ?>
                                    <a href="<?= url('/penjahit/pesanan/' . $order['id']) ?>" class="mt-1 inline-block text-[11px] font-semibold text-gold-deep hover:underline">Detail</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card card-padded">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Kunjungan terbaru</h2>
                        <p class="mt-1 text-[12px] text-muted">Jadwal yang perlu ditinjau atau dikerjakan.</p>
                    </div>
                    <a href="<?= url('/penjahit/kunjungan') ?>" class="btn btn-sm btn-outline">Semua kunjungan</a>
                </div>
                <?php if (!$visits): ?>
                    <div class="empty-state mt-4"><p class="text-[13px] text-muted">Belum ada kunjungan.</p></div>
                <?php else: ?>
                    <div class="mt-4 space-y-3">
                        <?php foreach ($visits as $visit): ?>
                            <article class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-surface px-4 py-3">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="<?= url('/penjahit/kunjungan/' . $visit['id']) ?>" class="font-sans text-[14px] font-semibold text-maroon hover:underline"><?= e($visit['customer_name']) ?></a>
                                        <?= status_badge($visit['status'], 'visit') ?>
                                    </div>
                                    <p class="mt-0.5 text-[11.5px] text-muted"><?= e($visit['code']) ?> · <?= e(format_date($visit['schedule_at'], true)) ?></p>
                                </div>
                                <a href="<?= url('/penjahit/kunjungan/' . $visit['id']) ?>" class="btn btn-sm btn-secondary">Detail</a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card card-padded">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Profil usaha</h2>
                <div class="mt-3 flex items-center gap-3">
                    <span class="avatar avatar-lg"><?= e(initials($tailor['business_name'])) ?></span>
                    <div class="min-w-0">
                        <p class="truncate font-display text-[18px] font-semibold text-maroon"><?= e($tailor['business_name']) ?></p>
                        <p class="mt-0.5 text-[11.5px] text-muted"><?= e($tailor['city']) ?> · <?= e(\App\Support\Status::label('availability', $tailor['availability'])) ?></p>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-[12px]">
                    <span class="flex text-gold-deep"><?= stars((float) ($reviewStats['rating'] ?? 0), 'h-4 w-4') ?></span>
                    <span class="font-semibold text-maroon"><?= number_format((float) ($reviewStats['rating'] ?? 0), 1, ',', '.') ?></span>
                    <span class="text-muted">(<?= (int) ($reviewStats['review_count'] ?? 0) ?> ulasan demo)</span>
                </div>
                <div class="mt-4 space-y-2 border-t border-line pt-4 text-[12.5px]">
                    <div class="flex items-center justify-between gap-3"><span class="text-muted">Status verifikasi</span><?= status_badge($tailor['verification_status'], 'verification') ?></div>
                    <div class="flex items-center justify-between gap-3"><span class="text-muted">Radius layanan</span><span class="font-semibold text-maroon"><?= e($tailor['service_radius_km']) ?> km</span></div>
                    <div class="flex items-center justify-between gap-3"><span class="text-muted">Kunjungan</span><span class="font-semibold text-maroon"><?= $tailor['visit_mode'] ? 'Aktif' : 'Tidak aktif' ?></span></div>
                </div>
                <a href="<?= url('/penjahit/profil') ?>" class="btn btn-sm btn-outline mt-4 w-full">Edit profil</a>
            </div>
            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Mode demo:</strong> pesanan, pembayaran, dan dana cair adalah data contoh. Tidak ada transaksi nyata.
            </div>
        </aside>
    </div>
</section>
