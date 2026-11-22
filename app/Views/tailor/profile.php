<?php
$lat = $tailor['latitude'] ?? '';
$lng = $tailor['longitude'] ?? '';
$mapLat = $lat !== '' && $lat !== null ? (string) $lat : '-7.7956';
$mapLng = $lng !== '' && $lng !== null ? (string) $lng : '110.3695';
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel penjahit</p>
        <h1 class="display-page mt-2">Profil usaha</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Kelola data usaha, radius, ketersediaan, dan layanan kunjungan. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <form method="post" action="<?= url('/penjahit/profil') ?>" class="grid gap-5 lg:grid-cols-[1fr_360px]">
        <?= csrf_field() ?>
        <div class="space-y-5">
            <div class="card card-padded space-y-4">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Identitas usaha</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label" for="business_name">Nama usaha <span class="text-danger">*</span></label>
                        <input id="business_name" name="business_name" type="text" class="input" value="<?= e($tailor['business_name']) ?>" required maxlength="150">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" for="description">Deskripsi usaha</label>
                        <textarea id="description" name="description" rows="4" maxlength="3000" class="textarea" placeholder="Jelaskan keahlian, layanan, dan pengalaman."><?= e($tailor['description'] ?? '') ?></textarea>
                    </div>
                    <div>
                        <label class="label" for="city">Kota <span class="text-danger">*</span></label>
                        <input id="city" name="city" type="text" class="input" value="<?= e($tailor['city']) ?>" required maxlength="120">
                    </div>
                    <div>
                        <label class="label" for="address">Alamat usaha</label>
                        <input id="address" name="address" type="text" class="input" value="<?= e($tailor['address'] ?? '') ?>" maxlength="255">
                    </div>
                    <div>
                        <label class="label" for="working_hours">Jam kerja</label>
                        <input id="working_hours" name="working_hours" type="text" class="input" value="<?= e($tailor['working_hours'] ?? '') ?>" maxlength="150" placeholder="Senin–Sabtu, 08.00–17.00">
                    </div>
                    <div>
                        <label class="label" for="availability">Ketersediaan <span class="text-danger">*</span></label>
                        <select id="availability" name="availability" class="select" required>
                            <?php foreach (['buka' => 'Buka', 'penuh' => 'Penuh', 'tutup' => 'Tutup'] as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= $tailor['availability'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="service_radius_km">Radius layanan (km) <span class="text-danger">*</span></label>
                        <input id="service_radius_km" name="service_radius_km" type="number" min="1" max="50" step="0.5" class="input" value="<?= e($tailor['service_radius_km']) ?>" required>
                    </div>
                </div>
            </div>

            <div class="card card-padded space-y-4">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Lokasi usaha</h2>
                    <p class="mt-1 text-[12px] text-muted">Titik lokasi dipakai untuk pencarian berbasis jarak. Alamat lengkap tetap tampil pada profil publik sesuai kebijakan platform.</p>
                </div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="label !mb-0">Titik lokasi</span>
                        <button type="button" class="btn btn-sm btn-outline" data-geolocate><?= icon('location', 'h-3.5 w-3.5') ?> <span data-geo-label>Gunakan lokasi saya</span></button>
                    </div>
                    <div class="map-shell mt-2">
                        <div id="profile-map" class="map-canvas" style="min-height:260px"
                             data-map-picker
                             data-lat="<?= e($mapLat) ?>"
                             data-lng="<?= e($mapLng) ?>"></div>
                    </div>
                    <input type="hidden" name="latitude" value="<?= e((string) $lat) ?>" data-latitude>
                    <input type="hidden" name="longitude" value="<?= e((string) $lng) ?>" data-longitude>
                </div>
            </div>

            <div class="card card-padded space-y-4">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Layanan kunjungan</h2>
                    <p class="mt-1 text-[12px] text-muted">Aktifkan bila Anda bersedia datang ke lokasi pelanggan.</p>
                </div>
                <label class="flex items-start gap-3 rounded-xl border border-line bg-surface px-4 py-3">
                    <input type="checkbox" name="visit_mode" value="1" class="mt-0.5 accent-maroon" <?= $tailor['visit_mode'] ? 'checked' : '' ?>>
                    <span>
                        <span class="block text-[13px] font-semibold text-maroon">Aktifkan layanan kunjungan</span>
                        <span class="mt-0.5 block text-[11.5px] leading-relaxed text-muted">Bila aktif, pelanggan dapat menjadwalkan kunjungan ukur atau ambil pakaian.</span>
                    </span>
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="visit_radius_km">Radius kunjungan (km)</label>
                        <input id="visit_radius_km" name="visit_radius_km" type="number" min="0" max="50" step="0.5" class="input" value="<?= e($tailor['visit_radius_km']) ?>">
                    </div>
                    <div>
                        <label class="label" for="visit_tools">Alat yang dibawa</label>
                        <input id="visit_tools" name="visit_tools" type="text" class="input" value="<?= e($tailor['visit_tools'] ?? '') ?>" maxlength="255" placeholder="Meteran, kapur jahit, jarum">
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-[11px] text-muted">Perubahan profil langsung tampil pada profil publik.</p>
                <button type="submit" class="btn btn-primary btn-lg">Simpan profil <?= icon('check', 'h-4 w-4') ?></button>
            </div>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card card-padded">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Status verifikasi</h2>
                <div class="mt-3"><?= status_badge($tailor['verification_status'], 'verification') ?></div>
                <?php if (!empty($tailor['verification_note'])): ?>
                    <p class="mt-3 text-[12px] leading-relaxed text-muted"><?= e($tailor['verification_note']) ?></p>
                <?php endif; ?>
                <a href="<?= url('/penjahit/verifikasi') ?>" class="btn btn-sm btn-outline mt-4 w-full">Kelola dokumen verifikasi</a>
            </div>
            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Tips:</strong> isi radius layanan dan kunjungan dengan realistis agar permintaan yang masuk sesuai kapasitas.
            </div>
        </aside>
    </form>
</section>
