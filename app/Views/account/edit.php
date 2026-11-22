<?php
$lat = $profile['latitude'] ?? '';
$lng = $profile['longitude'] ?? '';
$mapLat = $lat !== '' && $lat !== null ? (string) $lat : '-7.7956';
$mapLng = $lng !== '' && $lng !== null ? (string) $lng : '110.3695';
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-7 lg:py-9">
        <p class="eyebrow">Akun pelanggan</p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="display-page">Akun saya</h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Kelola data kontak, alamat area, titik lokasi, dan kata sandi. Data pada aplikasi ini adalah data demo Rilis 1.</p>
            </div>
            <span class="badge badge-gold"><?= icon('info', 'h-3.5 w-3.5') ?> Mode demo</span>
        </div>
        <div class="mt-5"><?php require base_path('app/Views/partials/customer-nav.php'); ?></div>
    </div>
</section>

<section class="container-page py-7">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Total pesanan</p>
            <p class="stat-value mt-1"><?= (int) $stats['orders'] ?></p>
            <a href="<?= url('/pesanan') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Lihat riwayat</a>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pesanan aktif</p>
            <p class="stat-value mt-1"><?= (int) $stats['active'] ?></p>
            <a href="<?= url('/pesanan?status=aktif') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Pantau progres</a>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Permintaan jahit</p>
            <p class="stat-value mt-1"><?= (int) $stats['requests'] ?></p>
            <a href="<?= url('/permintaan') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Buka permintaan</a>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Kunjungan aktif</p>
            <p class="stat-value mt-1"><?= (int) $stats['visits'] ?></p>
            <a href="<?= url('/kunjungan') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Lihat jadwal</a>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            <form method="post" action="<?= url('/akun') ?>" class="card card-padded space-y-4">
                <?= csrf_field() ?>
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Profil & lokasi</h2>
                    <p class="mt-1 text-[12px] text-muted">Alamat area membantu menghitung jarak. Titik lokasi hanya dipakai untuk kunjungan dan tidak tampil di halaman publik.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="<?= e($user['name']) ?>" class="input" required>
                    </div>
                    <div>
                        <label class="label" for="phone">Nomor HP</label>
                        <input id="phone" name="phone" type="tel" value="<?= e($user['phone'] ?? '') ?>" class="input" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" for="address">Alamat area</label>
                        <input id="address" name="address" type="text" value="<?= e($profile['address'] ?? '') ?>" class="input" placeholder="Nama jalan, kelurahan, kecamatan">
                        <p class="hint">Halaman publik dan profil penjahit tidak menampilkan alamat lengkap Anda.</p>
                    </div>
                    <div>
                        <label class="label" for="city">Kota</label>
                        <select id="city" name="city" class="select">
                            <?php foreach (['Yogyakarta', 'Sleman', 'Bantul', 'Kulon Progo', 'Gunungkidul'] as $city): ?>
                                <option value="<?= e($city) ?>" <?= ($profile['city'] ?? 'Yogyakarta') === $city ? 'selected' : '' ?>><?= e($city) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <div class="notice w-full !py-2.5 !text-[11.5px]">
                            <?= icon('shield', 'h-3.5 w-3.5 inline text-gold-deep') ?>
                            Pin peta adalah perkiraan area. Jangan menandai lokasi yang bukan milik Anda.
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="label !mb-0">Titik lokasi</span>
                        <button type="button" class="btn btn-sm btn-outline" data-geolocate>
                            <?= icon('location', 'h-3.5 w-3.5') ?> <span data-geo-label>Gunakan lokasi saya</span>
                        </button>
                    </div>
                    <div class="map-shell mt-2">
                        <div id="account-map" class="map-canvas" style="min-height:240px"
                             data-map-picker
                             data-lat="<?= e($mapLat) ?>"
                             data-lng="<?= e($mapLng) ?>"></div>
                    </div>
                    <input type="hidden" name="latitude" value="<?= e((string) $lat) ?>" data-latitude>
                    <input type="hidden" name="longitude" value="<?= e((string) $lng) ?>" data-longitude>
                    <p class="hint" data-pin-note>Titik lokasi dipakai untuk memperkirakan jarak kunjungan, bukan alamat publik.</p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-line pt-4">
                    <p class="text-[11px] text-muted">Email akun: <span class="font-semibold text-maroon"><?= e($user['email']) ?></span></p>
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                </div>
            </form>

            <form method="post" action="<?= url('/akun/sandi') ?>" class="card card-padded space-y-4">
                <?= csrf_field() ?>
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Ganti kata sandi</h2>
                    <p class="mt-1 text-[12px] text-muted">Minimal 8 karakter. Gunakan kata sandi unik, walaupun ini aplikasi demo.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="label" for="current_password">Kata sandi saat ini</label>
                        <input id="current_password" name="current_password" type="password" class="input" autocomplete="current-password" required>
                    </div>
                    <div>
                        <label class="label" for="password">Kata sandi baru</label>
                        <input id="password" name="password" type="password" class="input" autocomplete="new-password" required>
                    </div>
                    <div>
                        <label class="label" for="password_confirmation">Ulangi kata sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password" required>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="btn btn-secondary">Perbarui kata sandi</button>
                </div>
            </form>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card overflow-hidden">
                <div class="h-1.5 bg-maroon"></div>
                <div class="p-5">
                    <div class="flex items-center gap-3">
                        <span class="avatar avatar-lg"><?= e(initials($user['name'])) ?></span>
                        <div class="min-w-0">
                            <p class="truncate font-display text-[20px] font-semibold text-maroon"><?= e($user['name']) ?></p>
                            <p class="truncate text-[11.5px] text-muted"><?= e($user['email']) ?></p>
                        </div>
                    </div>
                    <div class="mt-4 space-y-2 border-t border-line pt-4 text-[12.5px]">
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Peran</span><span class="badge badge-maroon">Pelanggan</span></div>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Kota</span><span class="font-semibold text-maroon"><?= e($profile['city'] ?? 'Belum diisi') ?></span></div>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Titik lokasi</span><span class="font-semibold text-maroon"><?= $lat !== '' && $lat !== null ? 'Sudah ditandai' : 'Belum ditandai' ?></span></div>
                    </div>
                    <p class="mt-4 text-[10.5px] leading-relaxed text-muted">Data profil tersimpan di database demo. Jangan memasukkan alamat atau nomor telepon nyata.</p>
                </div>
            </div>

            <div class="card card-padded">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Ukuran badan tersimpan</h2>
                <p class="mt-1.5 text-[12px] leading-relaxed text-muted">Simpan beberapa set ukuran untuk pesanan berbeda. Pesanan lama tetap memiliki salinan ukuran saat pesanan dibuat.</p>
                <a href="<?= url('/ukuran') ?>" class="btn btn-sm btn-outline mt-3">Kelola ukuran badan</a>
            </div>

            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Catatan demo:</strong> profil ini tidak diverifikasi dengan identitas nyata dan tidak digunakan untuk transaksi sungguhan.
            </div>
        </aside>
    </div>
</section>
