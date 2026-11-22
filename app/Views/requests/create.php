<?php
$mapLat = '-7.7956';
$mapLng = '110.3695';
$profile = null;
try {
    $profile = \App\Core\Database::fetch('SELECT * FROM customer_profiles WHERE user_id = ?', [\App\Core\Auth::user()['id'] ?? 0]);
} catch (Throwable) {
    $profile = null;
}
if ($profile && $profile['latitude'] && $profile['longitude']) {
    $mapLat = (string) $profile['latitude'];
    $mapLng = (string) $profile['longitude'];
}
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Permintaan jahit</p>
        <h1 class="display-page mt-2">Buat permintaan jahit</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Jelaskan kebutuhan Anda. Penjahit terverifikasi di sekitar lokasi dapat mengirim penawaran. Alamat lengkap tidak tampil, hanya area umum.</p>
    </div>
</section>

<section class="container-page py-7">
    <form method="post" action="<?= url('/permintaan/baru') ?>" class="grid gap-5 lg:grid-cols-[1fr_360px]">
        <?= csrf_field() ?>
        <div class="space-y-5">
            <div class="card card-padded space-y-4">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Kebutuhan jahitan</h2>
                    <p class="mt-1 text-[12px] text-muted">Semakin jelas deskripsi, semakin tepat penawaran yang masuk.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label" for="title">Judul permintaan <span class="text-danger">*</span></label>
                        <input id="title" name="title" type="text" class="input" value="<?= e(old('title')) ?>" maxlength="150" required placeholder="Contoh: Kemeja kerja lengan panjang dari bahan sendiri">
                    </div>
                    <div>
                        <label class="label" for="category">Kategori <span class="text-danger">*</span></label>
                        <select id="category" name="category" class="select" required>
                            <option value="jahit_baru" <?= old('category', 'jahit_baru') === 'jahit_baru' ? 'selected' : '' ?>>Jahit baru</option>
                            <option value="permak" <?= old('category') === 'permak' ? 'selected' : '' ?>>Permak pakaian</option>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="measurement_id">Ukuran tersimpan</label>
                        <select id="measurement_id" name="measurement_id" class="select">
                            <option value="">Belum memilih</option>
                            <?php foreach ($measurements as $measurement): ?>
                                <option value="<?= (int) $measurement['id'] ?>" <?= old('measurement_id') === (string) $measurement['id'] ? 'selected' : '' ?>>
                                    <?= e($measurement['label']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" for="description">Deskripsi kebutuhan <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" rows="5" minlength="20" maxlength="3000" class="textarea" required placeholder="Jelaskan model, bahan, ukuran, dan preferensi Anda."><?= e(old('description')) ?></textarea>
                        <p class="hint">Minimal 20 karakter.</p>
                    </div>
                </div>
            </div>

            <div class="card card-padded space-y-4">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Sumber bahan dan lingkup kerja</h2>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="fabric_source">Sumber bahan <span class="text-danger">*</span></label>
                        <select id="fabric_source" name="fabric_source" class="select" required>
                            <option value="pelanggan" <?= old('fabric_source', 'pelanggan') === 'pelanggan' ? 'selected' : '' ?>>Bahan dari pelanggan</option>
                            <option value="penjahit" <?= old('fabric_source') === 'penjahit' ? 'selected' : '' ?>>Bahan dari penjahit</option>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="work_scope">Lingkup pekerjaan <span class="text-danger">*</span></label>
                        <select id="work_scope" name="work_scope" class="select" required>
                            <option value="pola_potong_jahit" <?= old('work_scope', 'pola_potong_jahit') === 'pola_potong_jahit' ? 'selected' : '' ?>>Pola, potong, dan jahit</option>
                            <option value="jahit_saja" <?= old('work_scope') === 'jahit_saja' ? 'selected' : '' ?>>Jahit saja</option>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="budget_min">Anggaran minimum <span class="font-normal text-muted">(opsional)</span></label>
                        <input id="budget_min" name="budget_min" type="number" min="1000" step="1000" class="input" value="<?= e(old('budget_min')) ?>" placeholder="50000">
                    </div>
                    <div>
                        <label class="label" for="budget_max">Anggaran maksimum <span class="font-normal text-muted">(opsional)</span></label>
                        <input id="budget_max" name="budget_max" type="number" min="1000" step="1000" class="input" value="<?= e(old('budget_max')) ?>" placeholder="150000">
                    </div>
                    <div>
                        <label class="label" for="deadline">Tenggat <span class="font-normal text-muted">(opsional)</span></label>
                        <input id="deadline" name="deadline" type="date" class="input" value="<?= e(old('deadline')) ?>">
                    </div>
                </div>
            </div>

            <div class="card card-padded space-y-4">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Lokasi umum</h2>
                    <p class="mt-1 text-[12px] text-muted">Gunakan area, bukan alamat lengkap. Penjahit melihat jarak perkiraan dari titik ini.</p>
                </div>
                <div>
                    <label class="label" for="general_location">Area / kelurahan / kecamatan <span class="text-danger">*</span></label>
                    <input id="general_location" name="general_location" type="text" class="input" value="<?= e(old('general_location')) ?>" maxlength="190" required placeholder="Contoh: Condongcatur, Sleman">
                </div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="label !mb-0">Titik lokasi <span class="font-normal text-muted">(opsional)</span></span>
                        <button type="button" class="btn btn-sm btn-outline" data-geolocate><?= icon('location', 'h-3.5 w-3.5') ?> <span data-geo-label>Gunakan lokasi saya</span></button>
                    </div>
                    <div class="map-shell mt-2">
                        <div id="request-map" class="map-canvas" style="min-height:240px"
                             data-map-picker
                             data-lat="<?= e($mapLat) ?>"
                             data-lng="<?= e($mapLng) ?>"></div>
                    </div>
                    <input type="hidden" name="latitude" value="<?= e($mapLat) ?>" data-latitude>
                    <input type="hidden" name="longitude" value="<?= e($mapLng) ?>" data-longitude>
                    <p class="hint" data-pin-note>Titik ini dipakai untuk menghitung jarak dan radius, bukan alamat publik.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-[11px] text-muted">Data permintaan ini adalah data demo Rilis 1.</p>
                <button type="submit" class="btn btn-primary btn-lg">Buka permintaan <?= icon('arrow-right', 'h-4 w-4') ?></button>
            </div>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card card-padded">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Tips penawaran yang baik</h2>
                <ul class="mt-3 space-y-2 text-[12px] leading-relaxed text-muted">
                    <li class="flex gap-2"><span class="text-gold-deep">•</span>Sebutkan model, bahan, dan batas waktu.</li>
                    <li class="flex gap-2"><span class="text-gold-deep">•</span>Tentukan sumber bahan dengan jelas.</li>
                    <li class="flex gap-2"><span class="text-gold-deep">•</span>Gunakan anggaran yang realistis.</li>
                    <li class="flex gap-2"><span class="text-gold-deep">•</span>Penjahit terverifikasi akan mengirim penawaran.</li>
                </ul>
            </div>
            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Privasi:</strong> alamat lengkap hanya dibagikan setelah pesanan dibuat dan diterima.
            </div>
        </aside>
    </form>
</section>
