<?php
$settings = $settings ?? [];
$city = $settings['city'] ?? 'Yogyakarta';
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel admin</p>
        <h1 class="display-page mt-2">Pengaturan platform</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Atur kota demo, komisi, biaya kunjungan, DP, dan batas garansi. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <form method="post" action="<?= url('/admin/pengaturan') ?>" class="grid gap-5 lg:grid-cols-[1fr_360px]">
        <?= csrf_field() ?>
        <div class="space-y-5">
            <div class="card card-padded space-y-4">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Umum</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="city">Kota demo</label>
                        <input id="city" name="city" type="text" class="input" value="<?= e($city) ?>" required maxlength="120">
                    </div>
                    <div>
                        <label class="label" for="commission_percent">Komisi platform (%)</label>
                        <input id="commission_percent" name="commission_percent" type="number" min="0" max="30" class="input" value="<?= e($settings['commission_percent'] ?? 10) ?>" required>
                        <p class="hint">Antara 0% dan 30%.</p>
                    </div>
                </div>
            </div>

            <div class="card card-padded space-y-4">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Kunjungan</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="visit_base_fee">Biaya kunjungan dasar (Rp)</label>
                        <input id="visit_base_fee" name="visit_base_fee" type="number" min="0" step="1000" class="input" value="<?= e($settings['visit_base_fee'] ?? 10000) ?>" required>
                    </div>
                    <div>
                        <label class="label" for="visit_per_km">Biaya per km (Rp)</label>
                        <input id="visit_per_km" name="visit_per_km" type="number" min="0" step="1000" class="input" value="<?= e($settings['visit_per_km'] ?? 3000) ?>" required>
                    </div>
                </div>
            </div>

            <div class="card card-padded space-y-4">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Pembayaran</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="dp_percent">Persentase DP (%)</label>
                        <input id="dp_percent" name="dp_percent" type="number" min="30" max="50" class="input" value="<?= e($settings['dp_percent'] ?? 30) ?>" required>
                        <p class="hint">Antara 30% dan 50%.</p>
                    </div>
                    <div>
                        <label class="label" for="permak_full_payment_threshold">Ambang pembayaran penuh permak (Rp)</label>
                        <input id="permak_full_payment_threshold" name="permak_full_payment_threshold" type="number" min="0" step="1000" class="input" value="<?= e($settings['permak_full_payment_threshold'] ?? 100000) ?>" required>
                        <p class="hint">Permak dengan total di bawah nilai ini dibayar penuh.</p>
                    </div>
                </div>
            </div>

            <div class="card card-padded space-y-4">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Garansi dan konfirmasi</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="auto_confirm_days">Batas konfirmasi otomatis (hari)</label>
                        <input id="auto_confirm_days" name="auto_confirm_days" type="number" min="1" max="14" class="input" value="<?= e($settings['auto_confirm_days'] ?? 3) ?>" required>
                    </div>
                    <div>
                        <label class="label" for="revision_days">Masa garansi revisi (hari)</label>
                        <input id="revision_days" name="revision_days" type="number" min="1" max="30" class="input" value="<?= e($settings['revision_days'] ?? 7) ?>" required>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-[11px] text-muted">Perubahan berlaku untuk transaksi berikutnya.</p>
                <button type="submit" class="btn btn-primary btn-lg">Simpan pengaturan <?= icon('check', 'h-4 w-4') ?></button>
            </div>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card card-padded">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Semua pengaturan</h2>
                <div class="mt-3 space-y-2 text-[12px]">
                    <?php foreach ($settings as $key => $value): ?>
                        <div class="flex items-start justify-between gap-3 border-b border-line/60 pb-2 last:border-0">
                            <span class="text-muted"><?= e($key) ?></span>
                            <span class="font-semibold text-maroon"><?= e($value) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Demo:</strong> pengaturan ini disimpan di database demo dan tidak memengaruhi transaksi nyata.
            </div>
        </aside>
    </form>
</section>
