<?php
$fields = [
    'chest' => 'Dada',
    'waist' => 'Pinggang',
    'hips' => 'Pinggul',
    'shoulder' => 'Bahu',
    'sleeve_length' => 'Lengan',
    'garment_length' => 'Panjang',
];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-7 lg:py-9">
        <p class="eyebrow">Akun pelanggan</p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="display-page">Ukuran badan</h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Simpan ukuran untuk dipakai saat memesan. Penjahit tetap dapat meminta pengukuran ulang bila diperlukan.</p>
            </div>
            <span class="badge badge-neutral"><?= count($measurements) ?> set ukuran</span>
        </div>
        <div class="mt-5"><?php require base_path('app/Views/partials/customer-nav.php'); ?></div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_380px]">
    <div class="space-y-4">
        <?php if (!$measurements): ?>
            <div class="empty-state">
                <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('ruler', 'h-6 w-6') ?></span>
                <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Belum ada ukuran tersimpan</h2>
                <p class="mt-2 max-w-md text-[13px] text-muted">Tambahkan satu set ukuran melalui formulir di samping. Ukuran dapat diubah kapan saja; pesanan lama tetap memakai salinan ukuran saat pesanan dibuat.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($measurements as $measurement): ?>
            <article class="card overflow-hidden">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4">
                    <div>
                        <h2 class="font-display text-[20px] font-semibold text-maroon"><?= e($measurement['label']) ?></h2>
                        <p class="mt-0.5 text-[11px] text-muted">Diperbarui <?= e(format_date($measurement['updated_at'])) ?></p>
                    </div>
                    <span class="badge badge-maroon"><?= icon('ruler', 'h-3.5 w-3.5') ?> Ukuran tersimpan</span>
                </div>
                <div class="grid grid-cols-2 gap-px bg-line sm:grid-cols-3 lg:grid-cols-6">
                    <?php foreach ($fields as $field => $label): ?>
                        <div class="bg-surface px-3 py-3 text-center">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-muted"><?= e($label) ?></p>
                            <p class="mt-1 text-[14px] font-semibold text-maroon">
                                <?= $measurement[$field] !== null && $measurement[$field] !== '' ? e(rtrim(rtrim(number_format((float) $measurement[$field], 1, ',', '.'), '0'), ',')) . ' cm' : '—' ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (!empty($measurement['notes'])): ?>
                    <div class="border-t border-line px-5 py-3">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-muted">Catatan</p>
                        <p class="mt-0.5 text-[12.5px] leading-relaxed text-ink/75"><?= nl2br(e($measurement['notes'])) ?></p>
                    </div>
                <?php endif; ?>
                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-line bg-cream/40 px-5 py-3">
                    <details class="w-full">
                        <summary class="inline-flex cursor-pointer list-none items-center gap-1.5 text-[12px] font-semibold text-maroon">
                            <?= icon('edit', 'h-3.5 w-3.5') ?> Ubah ukuran ini
                        </summary>
                        <div class="mt-4 border-t border-line pt-4">
                            <?php
                            $measurementForm = $measurement;
                            $action = '/ukuran/' . $measurement['id'];
                            $submitLabel = 'Simpan perubahan';
                            require base_path('app/Views/partials/measurement-form.php');
                            ?>
                        </div>
                    </details>
                    <form method="post" action="<?= url('/ukuran/' . $measurement['id'] . '/hapus') ?>" data-confirm="Hapus set ukuran &quot;<?= e($measurement['label']) ?>&quot;? Pesanan lama tidak terpengaruh.">
                        <?= csrf_field() ?>
                        <button type="submit" class="inline-flex items-center gap-1.5 text-[12px] font-semibold text-danger hover:underline">
                            <?= icon('trash', 'h-3.5 w-3.5') ?> Hapus
                        </button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>

        <div class="notice !text-[11.5px]">
            <strong class="text-maroon">Privasi ukuran:</strong> ukuran badan hanya dibagikan kepada penjahit yang pesanannya Anda buat. Data ini tidak tampil di profil publik.
        </div>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Tambah ukuran baru</h2>
            <p class="mt-1 text-[12px] leading-relaxed text-muted">Gunakan label berbeda untuk jenis pakaian yang berbeda, misalnya kemeja kerja atau gamis.</p>
            <div class="mt-4">
                <?php
                $measurement = null;
                $action = '/ukuran';
                $submitLabel = 'Simpan ukuran';
                require base_path('app/Views/partials/measurement-form.php');
                ?>
            </div>
        </div>
        <div class="card card-padded">
            <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Cara mengukur</h2>
            <ul class="mt-2.5 space-y-2 text-[12px] leading-relaxed text-muted">
                <li class="flex gap-2"><span class="text-gold-deep">•</span>Gunakan pita ukur yang tidak melar.</li>
                <li class="flex gap-2"><span class="text-gold-deep">•</span>Ukur di atas pakaian tipis, bukan pakaian tebal.</li>
                <li class="flex gap-2"><span class="text-gold-deep">•</span>Minta bantuan orang lain agar pita sejajar.</li>
                <li class="flex gap-2"><span class="text-gold-deep">•</span>Catat kelonggaran yang diinginkan pada kolom catatan.</li>
            </ul>
        </div>
    </aside>
</section>
