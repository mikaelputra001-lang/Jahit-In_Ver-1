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
        <h1 class="display-page mt-2">Permintaan di sekitar</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Permintaan jahit terbuka dari pelanggan dalam radius layanan Anda. Kirim penawaran harga. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <?php if (!$requests): ?>
        <div class="empty-state">
            <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('request', 'h-6 w-6') ?></span>
            <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Tidak ada permintaan di sekitar</h2>
            <p class="mt-2 max-w-md text-[13px] text-muted">Perluas radius layanan atau periksa kembali nanti.</p>
            <a href="<?= url('/penjahit/profil') ?>" class="btn btn-primary mt-5">Edit profil</a>
        </div>
    <?php else: ?>
        <div class="grid gap-4 md:grid-cols-2">
            <?php foreach ($requests as $request): ?>
                <article class="card card-padded hover:border-maroon/35">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <a href="<?= url('/penjahit/permintaan/' . $request['id']) ?>" class="font-display text-[19px] font-semibold text-maroon hover:underline"><?= e($request['title']) ?></a>
                            <p class="mt-0.5 text-[11.5px] text-muted"><?= e(\App\Support\Status::serviceCategory($request['category'])) ?> · <?= e($request['general_location']) ?></p>
                        </div>
                        <span class="badge badge-maroon"><?= $request['distance_km'] !== null ? e($request['distance_km']) . ' km' : '—' ?></span>
                    </div>
                    <p class="mt-3 line-clamp-3 text-[12.5px] leading-relaxed text-ink/75"><?= e($request['description']) ?></p>
                    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11.5px] text-muted">
                        <span>Sumber bahan: <span class="font-semibold text-maroon"><?= e(\App\Support\Status::fabricSource($request['fabric_source'])) ?></span></span>
                        <span>Lingkup: <span class="font-semibold text-maroon"><?= e(\App\Support\Status::workScope($request['work_scope'])) ?></span></span>
                        <?php if ($request['budget_min'] || $request['budget_max']): ?>
                            <span>Anggaran: <span class="font-semibold text-maroon"><?= format_rupiah_range($request['budget_min'], $request['budget_max']) ?></span></span>
                        <?php endif; ?>
                        <?php if (!empty($request['deadline'])): ?>
                            <span>Tenggat: <span class="font-semibold text-maroon"><?= e(format_date($request['deadline'])) ?></span></span>
                        <?php endif; ?>
                        <?php if ($request['quote']): ?>
                            <span class="font-semibold text-success">Sudah ditawar</span>
                        <?php endif; ?>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-line pt-3">
                        <span class="text-[10.5px] text-muted">Dibuat <?= e(format_date($request['created_at'])) ?></span>
                        <a href="<?= url('/penjahit/permintaan/' . $request['id']) ?>" class="text-[12px] font-semibold text-gold-deep hover:underline">Lihat detail <?= icon('chevron-right', 'h-3.5 w-3.5 inline') ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
