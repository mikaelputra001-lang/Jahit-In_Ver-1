<?php
$purposeLabels = [
    'ukur_badan' => 'Ukur badan',
    'ambil_pakaian' => 'Ambil pakaian',
    'permak_di_tempat' => 'Permak sederhana di tempat',
];
$payments = $visit['payments'] ?? [];
$paid = (int) ($visit['paid_total'] ?? 0);
$total = $total ?? \App\Models\HomeVisit::totalAmount($visit);
$accepted = $accepted ?? in_array($visit['status'], ['diterima', 'dalam_perjalanan', 'tiba', 'dikerjakan', 'menunggu_pembayaran', 'selesai'], true);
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
            <a href="<?= url('/kunjungan') ?>" class="hover:text-maroon">Kunjungan</a>
            <span>/</span>
            <span class="text-maroon"><?= e($visit['code']) ?></span>
        </nav>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="eyebrow">Detail kunjungan</p>
                <h1 class="display-page mt-2"><?= e($visit['business_name']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">
                    <?= e($purposeLabels[$visit['purpose']] ?? $visit['purpose']) ?> · <?= e(format_date($visit['schedule_at'], true)) ?> · kode <?= e($visit['code']) ?>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <?= status_badge($visit['status'], 'visit') ?>
            </div>
        </div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_360px]">
    <div class="space-y-5">
        <?php if (!$accepted): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Menunggu konfirmasi penjahit</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-muted">Detail lokasi lengkap dan kode kedatangan akan dibagikan setelah penjahit menerima jadwal. Anda dapat membatalkan kunjungan selama tahap ini.</p>
                <div class="mt-4 rounded-xl border border-line bg-cream/50 p-4 text-[12.5px]">
                    <p><span class="font-semibold text-maroon">Area:</span> <?= e(area_only($visit['address'])) ?></p>
                    <p class="mt-1"><span class="font-semibold text-maroon">Jadwal:</span> <?= e(format_date($visit['schedule_at'], true)) ?></p>
                </div>
                <form method="post" action="<?= url('/kunjungan/' . $visit['id'] . '/batal') ?>" class="mt-4" data-confirm="Batalkan kunjungan ini?">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-danger">Batalkan kunjungan</button>
                </form>
            </div>
        <?php else: ?>
            <div class="card card-padded">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Lokasi kunjungan</h2>
                        <p class="mt-1 text-[12px] text-muted">Alamat lengkap dibagikan karena kunjungan sudah diterima. Jangan bagikan ke pihak lain.</p>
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

                <div class="mt-5 rounded-xl border border-gold/30 bg-gold/10 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-gold-deep">Kode kedatangan</p>
                            <p class="mt-1 font-display text-[26px] font-semibold tracking-[0.2em] text-maroon"><?= e($visit['arrival_code']) ?></p>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline" data-copy="<?= e($visit['arrival_code']) ?>"><?= icon('copy', 'h-4 w-4') ?> Salin</button>
                    </div>
                    <p class="mt-2 text-[11.5px] leading-relaxed text-maroon">Bacakan kode ini kepada penjahit saat tiba. Penjahit memasukkan kode untuk melanjutkan pengerjaan.</p>
                </div>
            </div>

            <?php if (in_array($visit['status'], ['mencari', 'diterima'], true)): ?>
                <form method="post" action="<?= url('/kunjungan/' . $visit['id'] . '/batal') ?>" data-confirm="Batalkan kunjungan ini?">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-danger">Batalkan kunjungan</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>

        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Rincian kunjungan</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Keperluan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($purposeLabels[$visit['purpose']] ?? $visit['purpose']) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Jadwal</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(format_date($visit['schedule_at'], true)) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Jarak</dt><dd class="mt-1 text-[13px] text-ink/80"><?= $visit['distance_km'] !== null ? e($visit['distance_km']) . ' km' : '—' ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Biaya kunjungan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) $visit['visit_fee']) ?></dd></div>
                <?php if (!empty($visit['service_estimate_min'])): ?>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Estimasi layanan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah_range($visit['service_estimate_min'], $visit['service_estimate_max']) ?></dd></div>
                <?php endif; ?>
                <?php if (!empty($visit['final_service_fee'])): ?>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Biaya layanan final</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) $visit['final_service_fee']) ?></dd></div>
                <?php endif; ?>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Total</dt><dd class="mt-1 text-[13px] font-semibold text-maroon"><?= format_rupiah($total) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Dibayar</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah($paid) ?></dd></div>
            </dl>
            <?php if (!empty($visit['notes'])): ?>
                <div class="mt-4 border-t border-line pt-4">
                    <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Catatan</p>
                    <p class="mt-1.5 whitespace-pre-line text-[12.5px] leading-relaxed text-ink/75"><?= e($visit['notes']) ?></p>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($visit['status'] === 'menunggu_pembayaran'): ?>
            <div class="card card-padded border-gold/30 bg-gold/10">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-[13px] font-semibold text-maroon">Kunjungan selesai, menunggu pembayaran</p>
                        <p class="mt-0.5 text-[12px] text-muted">Total <?= format_rupiah($total) ?>. Bayar untuk menyelesaikan kunjungan.</p>
                    </div>
                    <a href="<?= url('/kunjungan/' . $visit['id'] . '/bayar') ?>" class="btn btn-primary">Bayar kunjungan <?= icon('arrow-right', 'h-4 w-4') ?></a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($payments): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Riwayat pembayaran</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="data-table">
                        <thead><tr><th>Jenis</th><th>Metode</th><th>Status</th><th class="text-right">Nominal</th><th>Waktu</th></tr></thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?= e(payment_type_label($payment['type'])) ?></td>
                                    <td class="uppercase text-[11px]"><?= e($payment['method']) ?></td>
                                    <td><?= status_badge($payment['status'], 'payment') ?></td>
                                    <td class="text-right font-semibold"><?= format_rupiah((int) $payment['amount']) ?></td>
                                    <td class="text-[11px] text-muted"><?= e(format_date($payment['paid_at'] ?: $payment['created_at'], true)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card overflow-hidden">
            <div class="h-1.5 bg-maroon"></div>
            <div class="p-5">
                <div class="flex items-center gap-3">
                    <span class="avatar avatar-lg"><?= e(initials($visit['business_name'])) ?></span>
                    <div class="min-w-0">
                        <p class="truncate font-display text-[20px] font-semibold text-maroon"><?= e($visit['business_name']) ?></p>
                        <p class="mt-0.5 text-[11.5px] text-muted"><?= e($visit['tailor_city'] ?? $visit['city'] ?? '') ?></p>
                    </div>
                </div>
                <div class="mt-4 space-y-2 border-t border-line pt-4 text-[12.5px]">
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Pelanggan</span><span class="text-right font-semibold text-maroon"><?= e($visit['customer_name']) ?></span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Kontak penjahit</span><span class="text-right text-ink/75"><?= e($visit['tailor_phone'] ?? '—') ?></span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Dibuat</span><span class="text-right text-ink/75"><?= e(format_date($visit['created_at'], true)) ?></span></div>
                    <?php if (!empty($visit['accepted_at'])): ?>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Diterima</span><span class="text-right text-ink/75"><?= e(format_date($visit['accepted_at'], true)) ?></span></div>
                    <?php endif; ?>
                    <?php if (!empty($visit['completed_at'])): ?>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Selesai kerja</span><span class="text-right text-ink/75"><?= e(format_date($visit['completed_at'], true)) ?></span></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="notice !text-[11.5px]">
            <strong class="text-maroon">Privasi:</strong> alamat lengkap Anda hanya dibagikan kepada penjahit yang menerima kunjungan. Kode kedatangan jangan dibagikan sebelum penjahit tiba.
        </div>
    </aside>
</section>
