<?php
$purposeLabels = [
    'ukur_badan' => 'Ukur badan',
    'ambil_pakaian' => 'Ambil pakaian',
    'permak_di_tempat' => 'Permak sederhana di tempat',
];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Akun pelanggan</p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="display-page">Kunjungan penjahit</h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Jadwalkan penjahit datang ke lokasi Anda. Detail lokasi hanya dibagikan setelah penjahit menerima. Semua data adalah data demo.</p>
            </div>
            <a href="<?= url('/cari?mode=datang') ?>" class="btn btn-primary"><?= icon('plus', 'h-4 w-4') ?> Cari penjahit yang datang</a>
        </div>
        <div class="mt-5"><?php require base_path('app/Views/partials/customer-nav.php'); ?></div>
    </div>
</section>

<section class="container-page py-7">
    <?php if (!$visits): ?>
        <div class="empty-state">
            <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('visit', 'h-6 w-6') ?></span>
            <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Belum ada kunjungan</h2>
            <p class="mt-2 max-w-md text-[13px] text-muted">Cari penjahit yang menerima kunjungan, lalu ajukan jadwal ukur atau ambil pakaian.</p>
            <a href="<?= url('/cari?mode=datang') ?>" class="btn btn-primary mt-5">Cari penjahit datang</a>
        </div>
    <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($visits as $visit): ?>
                <?php
                $paid = (int) ($visit['paid_total'] ?? 0);
                $total = (int) $visit['visit_fee'] + (int) ($visit['final_service_fee'] ?? 0);
                ?>
                <article class="card overflow-hidden">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="<?= url('/kunjungan/' . $visit['id']) ?>" class="font-sans text-[15px] font-semibold text-maroon hover:underline"><?= e($visit['business_name']) ?></a>
                                <?= status_badge($visit['status'], 'visit') ?>
                            </div>
                            <p class="mt-1 text-[12px] text-muted">
                                <?= e($visit['code']) ?> · <?= e($purposeLabels[$visit['purpose']] ?? $visit['purpose']) ?> · <?= e(format_date($visit['schedule_at'], true)) ?>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10.5px] uppercase tracking-wide text-muted">Total</p>
                            <p class="text-[13px] font-semibold text-maroon"><?= format_rupiah($total) ?></p>
                            <?php if ($paid > 0): ?><p class="text-[10px] text-success">Dibayar <?= format_rupiah($paid) ?></p><?php endif; ?>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3">
                        <p class="text-[11.5px] text-muted">
                            <?php if (in_array($visit['status'], ['diterima', 'dalam_perjalanan', 'tiba', 'dikerjakan', 'menunggu_pembayaran', 'selesai'], true)): ?>
                                Lokasi lengkap dibagikan. Kode kedatangan tersedia di detail.
                            <?php else: ?>
                                Lokasi lengkap baru dibagikan setelah penjahit menerima.
                            <?php endif; ?>
                        </p>
                        <a href="<?= url('/kunjungan/' . $visit['id']) ?>" class="btn btn-sm btn-secondary">Lihat detail</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
