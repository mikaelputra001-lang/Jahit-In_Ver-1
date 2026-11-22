<?php
$fabricOptions = ['pelanggan' => 'Bahan dari pelanggan', 'penjahit' => 'Bahan dari penjahit'];
$workOptions = ['jahit_saja' => 'Jahit saja', 'pola_potong_jahit' => 'Pola, potong, dan jahit'];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel penjahit</p>
        <h1 class="display-page mt-2">Layanan & harga</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Kelola layanan, rentang harga, sumber bahan, dan lingkup pekerjaan yang diterima. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <div class="grid gap-5 lg:grid-cols-[1fr_380px]">
        <div class="space-y-4">
            <?php if (!$services): ?>
                <div class="empty-state">
                    <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('services', 'h-6 w-6') ?></span>
                    <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Belum ada layanan</h2>
                    <p class="mt-2 max-w-md text-[13px] text-muted">Tambahkan layanan pertama agar pelanggan dapat memesan.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($services as $service): ?>
                <?php
                $fabrics = \App\Models\Service::schemeList($service['fabric_schemes']);
                $works = \App\Models\Service::schemeList($service['work_schemes']);
                ?>
                <article class="card card-padded">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-display text-[20px] font-semibold text-maroon"><?= e($service['name']) ?></h2>
                                <span class="badge <?= $service['is_active'] ? 'badge-success' : 'badge-neutral' ?>"><?= $service['is_active'] ? 'Aktif' : 'Nonaktif' ?></span>
                                <span class="badge badge-maroon"><?= e(\App\Support\Status::serviceCategory($service['category'])) ?></span>
                            </div>
                            <p class="mt-1 text-[12px] leading-relaxed text-muted"><?= e($service['description'] ?: 'Tanpa deskripsi') ?></p>
                        </div>
                        <form method="post" action="<?= url('/penjahit/layanan/' . $service['id'] . '/status') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm <?= $service['is_active'] ? 'btn-outline' : 'btn-secondary' ?>"><?= $service['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                        </form>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-xl border border-line bg-cream/40 p-3">
                            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Rentang harga</p>
                            <p class="mt-1 text-[14px] font-semibold text-maroon"><?= format_rupiah_range($service['price_min'], $service['price_max']) ?></p>
                            <p class="mt-1 text-[11px] text-muted">Estimasi <?= (int) $service['estimated_days'] ?> hari</p>
                        </div>
                        <div class="rounded-xl border border-line bg-cream/40 p-3">
                            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sumber bahan</p>
                            <p class="mt-1 text-[12px] text-ink/80"><?= e(implode(', ', array_map(fn($s) => $fabricOptions[$s] ?? $s, $fabrics))) ?></p>
                            <p class="mt-2 text-[10.5px] font-semibold uppercase tracking-wide text-muted">Lingkup pekerjaan</p>
                            <p class="mt-1 text-[12px] text-ink/80"><?= e(implode(', ', array_map(fn($s) => $workOptions[$s] ?? $s, $works))) ?></p>
                        </div>
                    </div>

                    <details class="mt-4 border-t border-line pt-4">
                        <summary class="inline-flex cursor-pointer list-none items-center gap-1.5 text-[12px] font-semibold text-maroon"><?= icon('edit', 'h-3.5 w-3.5') ?> Ubah layanan</summary>
                        <form method="post" action="<?= url('/penjahit/layanan/' . $service['id']) ?>" class="mt-4 space-y-4">
                            <?= csrf_field() ?>
                            <?php
                            $serviceForm = $service;
                            require base_path('app/Views/partials/service-form.php');
                            ?>
                        </form>
                    </details>
                </article>
            <?php endforeach; ?>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Tambah layanan baru</h2>
                <p class="mt-1 text-[12px] leading-relaxed text-muted">Layanan baru langsung tampil di profil publik.</p>
                <form method="post" action="<?= url('/penjahit/layanan') ?>" class="mt-4 space-y-4">
                    <?= csrf_field() ?>
                    <?php
                    $serviceForm = null;
                    require base_path('app/Views/partials/service-form.php');
                    ?>
                </form>
            </div>
            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Wajib:</strong> pilih minimal satu sumber bahan dan satu lingkup pekerjaan. Pelanggan harus menentukan sumber bahan saat memesan.
            </div>
        </aside>
    </div>
</section>
