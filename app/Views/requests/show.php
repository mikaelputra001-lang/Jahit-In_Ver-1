<?php
$quoteList = $quotes ?? [];
$isOpen = ($request['status'] ?? '') === 'terbuka';
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/permintaan') ?>" class="hover:text-maroon">Permintaan jahit</a>
            <span>/</span>
            <span class="text-maroon"><?= e($request['title']) ?></span>
        </nav>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="eyebrow">Detail permintaan</p>
                <h1 class="display-page mt-2"><?= e($request['title']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted"><?= e(\App\Support\Status::serviceCategory($request['category'])) ?> · <?= e($request['general_location']) ?> · dibuat <?= e(format_date($request['created_at'])) ?></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <?= status_badge($request['status'] ?? 'terbuka', 'request') ?>
                <?php if ($isOpen): ?>
                    <form method="post" action="<?= url('/permintaan/' . $request['id'] . '/tutup') ?>" data-confirm="Tutup permintaan ini? Penawaran yang belum dipilih tidak dapat diterima.">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">Tutup permintaan</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_320px]">
    <div class="space-y-5">
        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Detail kebutuhan</h2>
            <p class="mt-3 whitespace-pre-line text-[13px] leading-relaxed text-ink/80"><?= e($request['description']) ?></p>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sumber bahan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::fabricSource($request['fabric_source'])) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Lingkup pekerjaan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::workScope($request['work_scope'])) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Anggaran</dt><dd class="mt-1 text-[13px] text-ink/80"><?= $request['budget_min'] || $request['budget_max'] ? format_rupiah_range($request['budget_min'], $request['budget_max']) : 'Tidak ditentukan' ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Tenggat</dt><dd class="mt-1 text-[13px] text-ink/80"><?= !empty($request['deadline']) ? e(format_date($request['deadline'])) : 'Fleksibel' ?></dd></div>
                <?php if (!empty($request['measurement_label'])): ?>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Ukuran tersimpan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($request['measurement_label']) ?></dd></div>
                <?php endif; ?>
            </dl>
        </div>

        <div class="card card-padded">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Penawaran dari penjahit</h2>
                    <p class="mt-1 text-[12px] text-muted">Bandingkan harga, estimasi, dan catatan. Memilih penawaran akan membuat pesanan baru.</p>
                </div>
                <span class="badge badge-maroon"><?= count($quoteList) ?> penawaran</span>
            </div>
            <?php if (!$quoteList): ?>
                <div class="empty-state mt-4">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('request', 'h-5 w-5') ?></span>
                    <p class="mt-3 text-[13px] text-muted">Belum ada penawaran. Penjahit terverifikasi di sekitar lokasi dapat mengirim penawaran kapan saja.</p>
                </div>
            <?php else: ?>
                <div class="mt-4 space-y-3">
                    <?php foreach ($quoteList as $quote): ?>
                        <article class="rounded-xl border border-line bg-surface p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <a href="<?= url('/penjahit/' . $quote['tailor_id']) ?>" class="font-display text-[18px] font-semibold text-maroon hover:underline"><?= e($quote['business_name']) ?></a>
                                    <p class="mt-0.5 text-[11.5px] text-muted"><?= e($quote['city']) ?> · <?= icon('location', 'h-3.5 w-3.5 inline') ?> <?= $quote['distance_km'] !== null ? e($quote['distance_km']) . ' km' : 'jarak tidak diketahui' ?></p>
                                    <div class="mt-1 flex items-center gap-1.5 text-[11.5px]">
                                        <span class="flex text-gold-deep"><?= stars((float) ($quote['rating'] ?? 0), 'h-3.5 w-3.5') ?></span>
                                        <span class="font-semibold text-maroon"><?= number_format((float) ($quote['rating'] ?? 0), 1, ',', '.') ?></span>
                                        <span class="text-muted">(<?= (int) ($quote['review_count'] ?? 0) ?>)</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="price"><?= format_rupiah((int) $quote['price']) ?></p>
                                    <p class="text-[10.5px] text-muted">Estimasi <?= (int) $quote['estimated_days'] ?> hari</p>
                                    <?= status_badge($quote['status'], 'quote') ?>
                                </div>
                            </div>
                            <?php if (!empty($quote['notes'])): ?>
                                <p class="mt-3 whitespace-pre-line text-[12px] leading-relaxed text-ink/75"><?= e($quote['notes']) ?></p>
                            <?php endif; ?>
                            <?php if ($isOpen && $quote['status'] === 'diajukan'): ?>
                                <form method="post" action="<?= url('/permintaan/' . $request['id'] . '/pilih/' . $quote['id']) ?>" class="mt-3 flex justify-end" data-confirm="Pilih penawaran ini? Pesanan baru akan dibuat.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-primary btn-sm">Pilih penawaran ini</button>
                                </form>
                            <?php elseif ($quote['status'] === 'dipilih'): ?>
                                <p class="mt-3 text-[11.5px] font-semibold text-success">Penawaran ini sudah dipilih.</p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card card-padded">
            <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Lokasi</h2>
            <p class="mt-2 text-[12px] leading-relaxed text-muted"><?= e($request['general_location']) ?></p>
            <p class="mt-2 text-[10.5px] text-muted">Alamat lengkap tidak ditampilkan di halaman ini.</p>
        </div>
        <div class="notice !text-[11.5px]">
            <strong class="text-maroon">Catatan:</strong> memilih penawaran membuat pesanan dengan harga final yang diajukan penjahit. Pembayaran awal mengikuti aturan DP platform.
        </div>
    </aside>
</section>
