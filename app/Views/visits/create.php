<?php
$profile = null;
$estimate = null;
try {
    $profile = \App\Core\Database::fetch('SELECT * FROM customer_profiles WHERE user_id = ?', [\App\Core\Auth::user()['id'] ?? 0]);
    $estimate = \App\Services\VisitService::estimate($tailor, (float) ($profile['latitude'] ?? 0) ?: null, (float) ($profile['longitude'] ?? 0) ?: null);
} catch (Throwable) {
    $estimate = null;
}
$mapLat = $profile['latitude'] ?? $tailor['latitude'];
$mapLng = $profile['longitude'] ?? $tailor['longitude'];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/cari?mode=datang') ?>" class="hover:text-maroon">Cari penjahit</a>
            <span>/</span>
            <a href="<?= url('/penjahit/' . $tailor['id']) ?>" class="hover:text-maroon"><?= e($tailor['business_name']) ?></a>
            <span>/</span>
            <span class="text-maroon">Ajukan kunjungan</span>
        </nav>
        <div class="mt-4">
            <p class="eyebrow">Kunjungan penjahit</p>
            <h1 class="display-page mt-2">Ajukan kunjungan ke <?= e($tailor['business_name']) ?></h1>
            <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Isi keperluan, jadwal, dan lokasi. Detail alamat lengkap hanya dibagikan setelah penjahit menerima. Estimasi biaya kunjungan dihitung dari jarak.</p>
        </div>
    </div>
</section>

<section class="container-page py-7">
    <form method="post" action="<?= url('/kunjungan/baru/' . $tailor['id']) ?>" class="grid gap-5 lg:grid-cols-[1fr_360px]">
        <?= csrf_field() ?>
        <div class="space-y-5">
            <div class="card card-padded space-y-4">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Keperluan kunjungan</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label" for="purpose">Keperluan <span class="text-danger">*</span></label>
                        <select id="purpose" name="purpose" class="select" required>
                            <option value="ukur_badan">Ukur badan</option>
                            <option value="ambil_pakaian">Ambil pakaian</option>
                            <option value="permak_di_tempat">Permak sederhana di tempat</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" for="schedule_at">Jadwal kunjungan <span class="text-danger">*</span></label>
                        <input id="schedule_at" name="schedule_at" type="datetime-local" class="input" required min="<?= date('Y-m-d\TH:i', time() + 1800) ?>">
                        <p class="hint">Minimal 30 menit dari sekarang.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" for="address">Alamat kunjungan <span class="text-danger">*</span></label>
                        <textarea id="address" name="address" rows="3" maxlength="255" class="textarea" required placeholder="Alamat lengkap tempat penjahit akan datang."><?= e(old('address', $profile['address'] ?? '')) ?></textarea>
                        <p class="hint">Alamat ini baru dibagikan ke penjahit setelah kunjungan diterima.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" for="notes">Catatan <span class="font-normal text-muted">(opsional)</span></label>
                        <textarea id="notes" name="notes" rows="2" maxlength="500" class="textarea" placeholder="Contoh: bawa contoh model, jadwal fleksibel pagi hari."><?= e(old('notes')) ?></textarea>
                    </div>
                </div>
            </div>

            <div class="card card-padded space-y-4">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Lokasi kunjungan</h2>
                    <p class="mt-1 text-[12px] text-muted">Geser pin untuk menentukan titik yang akurat. Titik ini dipakai untuk menghitung jarak dan biaya kunjungan.</p>
                </div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="label !mb-0">Titik lokasi</span>
                        <button type="button" class="btn btn-sm btn-outline" data-geolocate><?= icon('location', 'h-3.5 w-3.5') ?> <span data-geo-label>Gunakan lokasi saya</span></button>
                    </div>
                    <div class="map-shell mt-2">
                        <div id="visit-map" class="map-canvas" style="min-height:260px"
                             data-map-picker
                             data-lat="<?= e((string) $mapLat) ?>"
                             data-lng="<?= e((string) $mapLng) ?>"></div>
                    </div>
                    <input type="hidden" name="latitude" value="<?= e((string) $mapLat) ?>" data-latitude>
                    <input type="hidden" name="longitude" value="<?= e((string) $mapLng) ?>" data-longitude>
                    <p class="hint" data-pin-note>Titik lokasi dipakai untuk biaya kunjungan, bukan alamat publik.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-[11px] text-muted">Data kunjungan ini adalah data demo Rilis 1.</p>
                <button type="submit" class="btn btn-primary btn-lg">Kirim permintaan kunjungan <?= icon('arrow-right', 'h-4 w-4') ?></button>
            </div>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card overflow-hidden">
                <div class="h-1.5 bg-maroon"></div>
                <div class="p-5">
                    <div class="flex items-center gap-3">
                        <span class="avatar"><?= e(initials($tailor['business_name'])) ?></span>
                        <div class="min-w-0">
                            <p class="truncate font-display text-[20px] font-semibold text-maroon"><?= e($tailor['business_name']) ?></p>
                            <p class="mt-0.5 text-[11.5px] text-muted"><?= e($tailor['city']) ?> · <?= e($tailor['working_hours'] ?: 'Jam kerja fleksibel') ?></p>
                        </div>
                    </div>
                    <div class="mt-4 space-y-2 border-t border-line pt-4 text-[12.5px]">
                        <div class="flex items-center justify-between gap-3"><span class="text-muted">Radius kunjungan</span><span class="font-semibold text-maroon"><?= (int) $tailor['visit_radius_km'] ?> km</span></div>
                        <div class="flex items-center justify-between gap-3"><span class="text-muted">Estimasi jarak</span><span class="font-semibold text-maroon"><?= $estimate['distance_km'] !== null ? e($estimate['distance_km']) . ' km' : 'Tidak dapat dihitung' ?></span></div>
                        <div class="flex items-center justify-between gap-3"><span class="text-muted">Biaya kunjungan</span><span class="font-semibold text-maroon"><?= $estimate ? format_rupiah($estimate['visit_fee']) : 'Dihitung saat dikirim' ?></span></div>
                        <?php if ($estimate && ($estimate['service_min'] !== null)): ?>
                            <div class="flex items-center justify-between gap-3"><span class="text-muted">Estimasi layanan</span><span class="font-semibold text-maroon"><?= format_rupiah_range($estimate['service_min'], $estimate['service_max']) ?></span></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Pembayaran:</strong> biaya kunjungan dan layanan final dibayar setelah penjahit selesai mengerjakan di lokasi. Dana ditahan platform sampai pesanan selesai.
            </div>
            <div class="card card-padded">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Yang dibawa penjahit</h2>
                <p class="mt-2 text-[12px] leading-relaxed text-muted"><?= e($tailor['visit_tools'] ?: 'Alat ukur dan perlengkapan jahit dasar.') ?></p>
            </div>
        </aside>
    </form>
</section>
