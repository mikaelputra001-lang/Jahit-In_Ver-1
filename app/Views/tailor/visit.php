<?php
$purposeLabels = [
    'ukur_badan' => 'Ukur badan',
    'ambil_pakaian' => 'Ambil pakaian',
    'permak_di_tempat' => 'Permak sederhana di tempat',
];
$accepted = $accepted ?? in_array($visit['status'], ['diterima', 'dalam_perjalanan', 'tiba', 'dikerjakan', 'menunggu_pembayaran', 'selesai'], true);
$total = $total ?? \App\Models\HomeVisit::totalAmount($visit);
$nextStatus = [
    'diterima' => 'dalam_perjalanan',
    'dalam_perjalanan' => 'tiba',
    'tiba' => 'dikerjakan',
    'dikerjakan' => 'menunggu_pembayaran',
];
$nextLabels = [
    'dalam_perjalanan' => 'Mulai perjalanan',
    'tiba' => 'Tiba di lokasi (butuh kode)',
    'dikerjakan' => 'Mulai mengerjakan',
    'menunggu_pembayaran' => 'Selesai kerja, minta pembayaran',
];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/penjahit/kunjungan') ?>" class="hover:text-maroon">Kunjungan</a>
            <span>/</span>
            <span class="text-maroon"><?= e($visit['code']) ?></span>
        </nav>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="eyebrow">Kelola kunjungan</p>
                <h1 class="display-page mt-2"><?= e($visit['customer_name']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted"><?= e($purposeLabels[$visit['purpose']] ?? $visit['purpose']) ?> · <?= e(format_date($visit['schedule_at'], true)) ?> · kode <?= e($visit['code']) ?></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <?= status_badge($visit['status'], 'visit') ?>
            </div>
        </div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_360px]">
    <div class="space-y-5">
        <?php if ($visit['status'] === 'mencari'): ?>
            <div class="card card-padded space-y-4">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Permintaan kunjungan baru</h2>
                <p class="text-[13px] leading-relaxed text-muted">Tinjau jadwal dan area. Detail lokasi lengkap baru dibuka setelah Anda menerima.</p>
                <div class="rounded-xl border border-line bg-cream/50 p-4 text-[12.5px]">
                    <p><span class="font-semibold text-maroon">Area:</span> <?= e(area_only($visit['address'])) ?></p>
                    <p class="mt-1"><span class="font-semibold text-maroon">Jadwal:</span> <?= e(format_date($visit['schedule_at'], true)) ?></p>
                    <p class="mt-1"><span class="font-semibold text-maroon">Jarak estimasi:</span> <?= $visit['distance_km'] !== null ? e($visit['distance_km']) . ' km' : '—' ?></p>
                    <p class="mt-1"><span class="font-semibold text-maroon">Biaya kunjungan:</span> <?= format_rupiah((int) $visit['visit_fee']) ?></p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <form method="post" action="<?= url('/penjahit/kunjungan/' . $visit['id'] . '/terima') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary">Terima kunjungan</button>
                    </form>
                    <form method="post" action="<?= url('/penjahit/kunjungan/' . $visit['id'] . '/tolak') ?>" data-confirm="Tolak kunjungan ini?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger">Tolak</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($accepted): ?>
            <div class="card card-padded">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Lokasi lengkap pelanggan</h2>
                        <p class="mt-1 text-[12px] text-muted">Alamat dibagikan karena kunjungan diterima. Jangan bagikan ke pihak lain.</p>
                    </div>
                    <span class="badge badge-gold"><?= icon('lock', 'h-3.5 w-3.5') ?> Hanya peserta</span>
                </div>
                <p class="mt-4 whitespace-pre-line text-[13px] leading-relaxed text-ink/80"><?= e($visit['address']) ?></p>
                <?php if (!empty($visit['latitude']) && !empty($visit['longitude'])): ?>
                    <div class="map-shell mt-4">
                        <div id="visit-location-map" class="map-canvas" style="min-height:260px" data-map data-lat="<?= e((string) $visit['latitude']) ?>" data-lng="<?= e((string) $visit['longitude']) ?>" data-zoom="15" data-markers="visit-markers"></div>
                    </div>
                    <script type="application/json" id="visit-markers">[{"lat":<?= json_encode((float) $visit['latitude']) ?>,"lng":<?= json_encode((float) $visit['longitude']) ?>,"name":"Lokasi kunjungan","meta":"<?= e($visit['code']) ?>","url":"#"}]</script>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($nextStatus[$visit['status']])): ?>
            <div class="card card-padded space-y-4">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Perbarui status kunjungan</h2>
                <form method="post" action="<?= url('/penjahit/kunjungan/' . $visit['id'] . '/status') ?>" class="space-y-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="<?= e($nextStatus[$visit['status']]) ?>">
                    <?php if ($nextStatus[$visit['status']] === 'tiba'): ?>
                        <div>
                            <label class="label" for="arrival_code">Kode kedatangan <span class="text-danger">*</span></label>
                            <input id="arrival_code" name="arrival_code" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="10" class="input" required placeholder="Minta pelanggan membacakan kode">
                            <p class="hint">Masukkan kode yang dibacakan pelanggan saat Anda tiba.</p>
                        </div>
                    <?php endif; ?>
                    <?php if ($nextStatus[$visit['status']] === 'menunggu_pembayaran'): ?>
                        <div>
                            <label class="label" for="final_service_fee">Biaya layanan final (Rp) <span class="text-danger">*</span></label>
                            <input id="final_service_fee" name="final_service_fee" type="number" min="1000" step="1000" class="input" required placeholder="150000">
                            <p class="hint">Total pembayaran = biaya kunjungan + biaya layanan final.</p>
                        </div>
                    <?php endif; ?>
                    <div>
                        <label class="label" for="visit-notes">Catatan <span class="font-normal text-muted">(opsional)</span></label>
                        <textarea id="visit-notes" name="notes" rows="2" maxlength="500" class="textarea" placeholder="Catatan singkat untuk pelanggan."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= e($nextLabels[$nextStatus[$visit['status']]]) ?></button>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($visit['status'] === 'menunggu_pembayaran'): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Menunggu pembayaran pelanggan</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-muted">Total <?= format_rupiah($total) ?>. Pembayaran dilakukan pelanggan melalui halaman kunjungan.</p>
            </div>
        <?php endif; ?>

        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Rincian kunjungan</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pelanggan</dt><dd class="mt-1 text-[13px] font-semibold text-maroon"><?= e($visit['customer_name']) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Keperluan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($purposeLabels[$visit['purpose']] ?? $visit['purpose']) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Jadwal</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(format_date($visit['schedule_at'], true)) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Jarak</dt><dd class="mt-1 text-[13px] text-ink/80"><?= $visit['distance_km'] !== null ? e($visit['distance_km']) . ' km' : '—' ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Biaya kunjungan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) $visit['visit_fee']) ?></dd></div>
                <?php if (!empty($visit['final_service_fee'])): ?>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Biaya layanan final</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) $visit['final_service_fee']) ?></dd></div>
                <?php endif; ?>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Total</dt><dd class="mt-1 text-[13px] font-semibold text-maroon"><?= format_rupiah($total) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Dibayar</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) ($visit['paid_total'] ?? 0)) ?></dd></div>
            </dl>
            <?php if (!empty($visit['notes'])): ?>
                <div class="mt-4 border-t border-line pt-4">
                    <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Catatan</p>
                    <p class="mt-1.5 whitespace-pre-line text-[12.5px] leading-relaxed text-ink/75"><?= e($visit['notes']) ?></p>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($visit['status'] === 'selesai'): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-success">Kunjungan selesai</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-muted">Pembayaran berhasil. Terima kasih.</p>
            </div>
        <?php endif; ?>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card overflow-hidden">
            <div class="h-1.5 bg-maroon"></div>
            <div class="p-5">
                <div class="flex items-center gap-3">
                    <span class="avatar avatar-lg"><?= e(initials($visit['customer_name'])) ?></span>
                    <div class="min-w-0">
                        <p class="truncate font-display text-[20px] font-semibold text-maroon"><?= e($visit['customer_name']) ?></p>
                        <p class="mt-0.5 text-[11.5px] text-muted"><?= e($visit['customer_phone'] ?? '—') ?></p>
                    </div>
                </div>
                <div class="mt-4 space-y-2 border-t border-line pt-4 text-[12.5px]">
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Dibuat</span><span class="text-right text-ink/75"><?= e(format_date($visit['created_at'], true)) ?></span></div>
                    <?php if (!empty($visit['accepted_at'])): ?><div class="flex items-start justify-between gap-3"><span class="text-muted">Diterima</span><span class="text-right text-ink/75"><?= e(format_date($visit['accepted_at'], true)) ?></span></div><?php endif; ?>
                    <?php if (!empty($visit['completed_at'])): ?><div class="flex items-start justify-between gap-3"><span class="text-muted">Selesai kerja</span><span class="text-right text-ink/75"><?= e(format_date($visit['completed_at'], true)) ?></span></div><?php endif; ?>
                </div>
            </div>
        </div>
        <?php if (in_array($visit['status'], ['mencari', 'diterima'], true)): ?>
            <form method="post" action="<?= url('/penjahit/kunjungan/' . $visit['id'] . '/tolak') ?>" data-confirm="Tolak kunjungan ini?">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-block btn-sm">Tolak kunjungan</button>
            </form>
        <?php endif; ?>
    </aside>
</section>
