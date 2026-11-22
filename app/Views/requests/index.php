<?php
$tabs = [
    '' => 'Semua',
    'terbuka' => 'Terbuka',
    'ditutup' => 'Ditutup',
    'selesai' => 'Selesai',
];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Akun pelanggan</p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="display-page">Permintaan jahit</h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Buat permintaan jahit agar penjahit terverifikasi di sekitar lokasi dapat mengirim penawaran. Semua data pada halaman ini adalah data demo.</p>
            </div>
            <a href="<?= url('/permintaan/baru') ?>" class="btn btn-primary"><?= icon('plus', 'h-4 w-4') ?> Buat permintaan</a>
        </div>
        <div class="mt-5"><?php require base_path('app/Views/partials/customer-nav.php'); ?></div>
    </div>
</section>

<section class="container-page py-7">
    <div class="scroll-x -mx-1 flex gap-1.5 pb-1">
        <?php foreach ($tabs as $value => $label): ?>
            <a href="<?= url('/permintaan' . ($value !== '' ? '?status=' . $value : '')) ?>" class="chip whitespace-nowrap <?= ($filter ?? '') === $value ? 'chip-active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (!$requests): ?>
        <div class="empty-state mt-5">
            <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('request', 'h-6 w-6') ?></span>
            <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Belum ada permintaan jahit</h2>
            <p class="mt-2 max-w-md text-[13px] text-muted">Buat permintaan pertama agar penjahit di sekitar dapat mengirim penawaran harga.</p>
            <a href="<?= url('/permintaan/baru') ?>" class="btn btn-primary mt-5">Buat permintaan</a>
        </div>
    <?php else: ?>
        <div class="mt-5 grid gap-4 md:grid-cols-2">
            <?php foreach ($requests as $request): ?>
                <article class="card card-padded hover:border-maroon/35">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <a href="<?= url('/permintaan/' . $request['id']) ?>" class="font-display text-[19px] font-semibold text-maroon hover:underline"><?= e($request['title']) ?></a>
                            <p class="mt-0.5 text-[11.5px] text-muted"><?= e(\App\Support\Status::serviceCategory($request['category'])) ?> · <?= e($request['general_location']) ?></p>
                        </div>
                        <?= status_badge($request['status'] ?? 'terbuka', 'request') ?>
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
                        <span class="font-semibold text-gold-deep"><?= (int) ($request['quote_count'] ?? 0) ?> penawaran</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-line pt-3">
                        <span class="text-[10.5px] text-muted">Dibuat <?= e(format_date($request['created_at'])) ?></span>
                        <a href="<?= url('/permintaan/' . $request['id']) ?>" class="text-[12px] font-semibold text-gold-deep hover:underline">Lihat detail <?= icon('chevron-right', 'h-3.5 w-3.5 inline') ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
