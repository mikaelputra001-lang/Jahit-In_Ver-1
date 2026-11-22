<?php
$purposeLabels = [
    'ukur_badan' => 'Ukur badan',
    'ambil_pakaian' => 'Ambil pakaian',
    'permak_di_tempat' => 'Permak sederhana di tempat',
];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel penjahit</p>
        <h1 class="display-page mt-2">Kunjungan</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Permintaan kunjungan dari pelanggan. Detail lokasi hanya dibuka setelah Anda menerima. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <?php if (!$visits): ?>
        <div class="empty-state">
            <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('visit', 'h-6 w-6') ?></span>
            <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Belum ada kunjungan</h2>
            <p class="mt-2 max-w-md text-[13px] text-muted">Aktifkan layanan kunjungan pada profil usaha agar pelanggan dapat menjadwalkan.</p>
            <a href="<?= url('/penjahit/profil') ?>" class="btn btn-primary mt-5">Edit profil</a>
        </div>
    <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($visits as $visit): ?>
                <article class="card overflow-hidden">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="<?= url('/penjahit/kunjungan/' . $visit['id']) ?>" class="font-sans text-[15px] font-semibold text-maroon hover:underline"><?= e($visit['customer_name']) ?></a>
                                <?= status_badge($visit['status'], 'visit') ?>
                            </div>
                            <p class="mt-1 text-[12px] text-muted"><?= e($visit['code']) ?> · <?= e($purposeLabels[$visit['purpose']] ?? $visit['purpose']) ?> · <?= e(format_date($visit['schedule_at'], true)) ?></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10.5px] uppercase tracking-wide text-muted">Total</p>
                            <p class="text-[13px] font-semibold text-maroon"><?= format_rupiah((int) $visit['visit_fee'] + (int) ($visit['final_service_fee'] ?? 0)) ?></p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3">
                        <p class="text-[11.5px] text-muted">
                            <?= in_array($visit['status'], ['diterima', 'dalam_perjalanan', 'tiba', 'dikerjakan', 'menunggu_pembayaran', 'selesai'], true) ? 'Lokasi lengkap sudah dibuka.' : 'Lokasi lengkap baru dibuka setelah Anda menerima.' ?>
                        </p>
                        <a href="<?= url('/penjahit/kunjungan/' . $visit['id']) ?>" class="btn btn-sm btn-secondary">Kelola</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
