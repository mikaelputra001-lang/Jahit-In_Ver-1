<?php
$quote = $quote ?? null;
$distance = $distance ?? null;
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/penjahit/permintaan') ?>" class="hover:text-maroon">Permintaan di sekitar</a>
            <span>/</span>
            <span class="text-maroon"><?= e($request['title']) ?></span>
        </nav>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="eyebrow">Detail permintaan</p>
                <h1 class="display-page mt-2"><?= e($request['title']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted"><?= e(\App\Support\Status::serviceCategory($request['category'])) ?> · <?= e($request['general_location']) ?> · jarak <?= $distance !== null ? e($distance) . ' km' : 'tidak diketahui' ?></p>
            </div>
            <?= status_badge($request['status'] ?? 'terbuka', 'request') ?>
        </div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_360px]">
    <div class="space-y-5">
        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Detail kebutuhan</h2>
            <p class="mt-3 whitespace-pre-line text-[13px] leading-relaxed text-ink/80"><?= e($request['description']) ?></p>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sumber bahan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::fabricSource($request['fabric_source'])) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Lingkup pekerjaan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::workScope($request['work_scope'])) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Anggaran</dt><dd class="mt-1 text-[13px] text-ink/80"><?= $request['budget_min'] || $request['budget_max'] ? format_rupiah_range($request['budget_min'], $request['budget_max']) : 'Tidak ditentukan' ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Tenggat</dt><dd class="mt-1 text-[13px] text-ink/80"><?= !empty($request['deadline']) ? e(format_date($request['deadline'])) : 'Fleksibel' ?></dd></div>
            </dl>
        </div>

        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Kirim penawaran</h2>
            <?php if ($request['status'] !== 'terbuka'): ?>
                <p class="mt-3 text-[13px] text-muted">Permintaan ini sudah ditutup. Penawaran tidak dapat dikirim.</p>
            <?php elseif ($quote): ?>
                <div class="mt-3 rounded-xl border border-success/20 bg-success/5 p-4">
                    <p class="text-[13px] font-semibold text-maroon">Anda sudah mengirim penawaran</p>
                    <p class="mt-1 text-[12px] text-muted">Harga <?= format_rupiah((int) $quote['price']) ?> · estimasi <?= (int) $quote['estimated_days'] ?> hari · status <?= e(\App\Support\Status::label('quote', $quote['status'])) ?></p>
                    <?php if (!empty($quote['notes'])): ?>
                        <p class="mt-2 text-[12px] text-ink/75"><?= nl2br(e($quote['notes'])) ?></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <form method="post" action="<?= url('/penjahit/permintaan/' . $request['id'] . '/tawar') ?>" class="mt-4 space-y-4">
                    <?= csrf_field() ?>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="price">Harga penawaran (Rp) <span class="text-danger">*</span></label>
                            <input id="price" name="price" type="number" min="1000" step="1000" class="input" required>
                        </div>
                        <div>
                            <label class="label" for="estimated_days">Estimasi hari <span class="text-danger">*</span></label>
                            <input id="estimated_days" name="estimated_days" type="number" min="1" max="90" class="input" value="7" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label" for="notes">Catatan penawaran</label>
                            <textarea id="notes" name="notes" rows="3" maxlength="500" class="textarea" placeholder="Jelaskan bahan, model, dan syarat."></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim penawaran</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card card-padded">
            <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Pelanggan</h2>
            <p class="mt-2 text-[13px] font-semibold text-maroon"><?= e($request['customer_name']) ?></p>
            <p class="mt-1 text-[11.5px] text-muted"><?= e($request['general_location']) ?></p>
            <p class="mt-2 text-[10.5px] text-muted">Alamat lengkap hanya dibagikan setelah pesanan dibuat.</p>
        </div>
        <div class="notice !text-[11.5px]">
            <strong class="text-maroon">Catatan:</strong> penawaran yang dipilih pelanggan akan menjadi pesanan dengan harga final yang Anda ajukan.
        </div>
    </aside>
</section>
