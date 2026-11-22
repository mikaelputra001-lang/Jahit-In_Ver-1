<?php
$activeFilters = 0;
foreach (['q', 'category', 'location', 'availability', 'mode', 'max_price', 'min_rating'] as $key) {
    if (!empty($filters[$key])) {
        $activeFilters++;
    }
}
$hasLocation = !empty($filters['latitude']) && !empty($filters['longitude']);
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-8 lg:py-10">
        <nav class="flex items-center gap-1.5 text-[12px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/') ?>" class="hover:text-maroon">Beranda</a>
            <?= icon('chevron-right', 'h-3.5 w-3.5') ?>
            <span class="text-maroon">Cari penjahit</span>
        </nav>
        <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Direktori penjahit</p>
                <h1 class="display-page mt-2">Temukan penjahit yang tepat</h1>
                <p class="lead mt-2 max-w-2xl">Bandingkan layanan, rentang harga, ketersediaan, dan ulasan demo. Semua profil penjahit pada Rilis 1 adalah data contoh.</p>
            </div>
            <span class="badge badge-gold"><?= count($tailors) ?> penjahit ditemukan</span>
        </div>

        <form method="get" action="<?= url('/cari') ?>" class="mt-6" id="filter-form">
            <input type="hidden" name="urutkan" value="<?= e($filters['sort']) ?>">
            <div class="flex flex-col gap-2 sm:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><?= icon('search', 'h-4.5 w-4.5') ?></span>
                    <label class="sr-only" for="q">Kata kunci</label>
                    <input id="q" name="q" type="search" value="<?= e($filters['q']) ?>" class="input !pl-11" placeholder="Cari layanan, nama penjahit, atau area…">
                </div>
                <label class="sr-only" for="lokasi">Lokasi</label>
                <select id="lokasi" name="lokasi" class="select sm:w-48">
                    <option value="">Semua kota</option>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?= e($city['city']) ?>" <?= $filters['location'] === $city['city'] ? 'selected' : '' ?>><?= e($city['city']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-secondary"><?= icon('search', 'h-4 w-4') ?> Cari</button>
                <button type="button" class="btn btn-outline lg:hidden" data-filter-toggle aria-expanded="false"><?= icon('filter', 'h-4 w-4') ?> Filter<?= $activeFilters ? ' (' . $activeFilters . ')' : '' ?></button>
            </div>

            <div class="mt-3 hidden lg:block" data-filter-panel>
                <div class="card grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div>
                        <label class="label" for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" class="select">
                            <option value="">Semua kategori</option>
                            <option value="permak" <?= $filters['category'] === 'permak' ? 'selected' : '' ?>>Permak pakaian</option>
                            <option value="jahit_baru" <?= $filters['category'] === 'jahit_baru' ? 'selected' : '' ?>>Jahit baru</option>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="ketersediaan">Ketersediaan</label>
                        <select id="ketersediaan" name="ketersediaan" class="select">
                            <option value="">Semua status</option>
                            <option value="buka" <?= $filters['availability'] === 'buka' ? 'selected' : '' ?>>Menerima pesanan</option>
                            <option value="penuh" <?= $filters['availability'] === 'penuh' ? 'selected' : '' ?>>Sedang penuh</option>
                            <option value="tutup" <?= $filters['availability'] === 'tutup' ? 'selected' : '' ?>>Tutup sementara</option>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="mode">Layanan</label>
                        <select id="mode" name="mode" class="select">
                            <option value="">Semua layanan</option>
                            <option value="datang" <?= $filters['mode'] === 'datang' ? 'selected' : '' ?>>Bisa kunjungan</option>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="harga_maks">Harga mulai maksimal</label>
                        <select id="harga_maks" name="harga_maks" class="select">
                            <option value="">Tanpa batas</option>
                            <?php foreach ([25000, 50000, 75000, 100000, 150000] as $price): ?>
                                <option value="<?= $price ?>" <?= (string) $filters['max_price'] === (string) $price ? 'selected' : '' ?>>≤ <?= format_rupiah($price) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="rating">Rating minimum</label>
                        <select id="rating" name="rating" class="select">
                            <option value="">Semua rating</option>
                            <option value="4.8" <?= (string) $filters['min_rating'] === '4.8' ? 'selected' : '' ?>>4,8 ke atas</option>
                            <option value="4.5" <?= (string) $filters['min_rating'] === '4.5' ? 'selected' : '' ?>>4,5 ke atas</option>
                            <option value="4" <?= (string) $filters['min_rating'] === '4' ? 'selected' : '' ?>>4,0 ke atas</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" class="btn btn-sm btn-outline" data-geolocate>
                            <?= icon('location', 'h-4 w-4') ?> <span data-geo-label><?= $hasLocation ? 'Lokasi terdeteksi' : 'Gunakan lokasi saya' ?></span>
                        </button>
                        <select name="jarak" class="select !min-h-[36px] !w-auto !py-1.5 text-[12.5px]" aria-label="Jarak maksimum">
                            <option value="">Jarak berapa pun</option>
                            <?php foreach ([3, 5, 10, 20] as $distance): ?>
                                <option value="<?= $distance ?>" <?= (string) ($filters['max_distance'] ?? '') === (string) $distance ? 'selected' : '' ?>><?= $distance ?> km</option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="lat" value="<?= e($filters['latitude'] ?? '') ?>" data-latitude>
                        <input type="hidden" name="lng" value="<?= e($filters['longitude'] ?? '') ?>" data-longitude>
                        <span class="hidden text-[11.5px] text-muted" data-geo-note>Urutkan berdasarkan jarak untuk memakai lokasi ini.</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="<?= url('/cari') ?>" class="btn btn-sm btn-ghost">Reset</a>
                        <button type="submit" class="btn btn-sm btn-secondary">Terapkan filter</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="container-page py-8">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" class="chip chip-active" data-view-list><?= icon('list', 'h-4 w-4') ?> Daftar</button>
            <button type="button" class="chip" data-view-map><?= icon('map', 'h-4 w-4') ?> Peta</button>
            <?php if ($activeFilters): ?>
                <span class="text-[12px] text-muted"><?= $activeFilters ?> filter aktif</span>
            <?php endif; ?>
        </div>
        <form method="get" action="<?= url('/cari') ?>" class="flex items-center gap-2">
            <?php
            $sortParams = [
                'q' => $filters['q'],
                'kategori' => $filters['category'],
                'lokasi' => $filters['location'],
                'ketersediaan' => $filters['availability'],
                'mode' => $filters['mode'],
                'harga_maks' => $filters['max_price'],
                'rating' => $filters['min_rating'],
                'jarak' => $filters['max_distance'],
                'lat' => $filters['latitude'],
                'lng' => $filters['longitude'],
            ];
            ?>
            <?php foreach ($sortParams as $key => $value): ?>
                <?php if ($value !== null && $value !== ''): ?>
                    <input type="hidden" name="<?= e($key) ?>" value="<?= e((string) $value) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
            <label for="urutkan" class="text-[12px] font-medium text-muted">Urutkan</label>
            <select id="urutkan" name="urutkan" class="select !min-h-[36px] !w-auto !py-1.5 text-[12.5px]" onchange="this.form.submit()">
                <option value="recommended" <?= $filters['sort'] === 'recommended' ? 'selected' : '' ?>>Rekomendasi</option>
                <option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>Rating tertinggi</option>
                <option value="price_low" <?= $filters['sort'] === 'price_low' ? 'selected' : '' ?>>Harga terendah</option>
                <option value="distance" <?= $filters['sort'] === 'distance' ? 'selected' : '' ?>>Jarak terdekat</option>
            </select>
        </form>
    </div>

    <div data-results-list class="mt-6">
        <?php if (!$tailors): ?>
            <div class="empty-state">
                <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('search', 'h-6 w-6') ?></span>
                <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Belum ada penjahit yang cocok</h2>
                <p class="mt-2 max-w-md text-[13.5px] text-muted">Coba longgarkan filter, ubah kata kunci, atau buat permintaan jahit agar penjahit di sekitar dapat mengirim penawaran.</p>
                <div class="mt-5 flex flex-wrap justify-center gap-2">
                    <a href="<?= url('/cari') ?>" class="btn btn-outline">Reset filter</a>
                    <a href="<?= url('/permintaan/baru') ?>" class="btn btn-secondary">Buat permintaan</a>
                </div>
            </div>
        <?php else: ?>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($tailors as $tailor): ?>
                    <?php require base_path('app/Views/partials/tailor-card.php'); ?>
                <?php endforeach; ?>
            </div>
            <p class="mt-6 text-center text-[11.5px] text-muted">Semua profil, ulasan, dan harga di atas adalah data demo Rilis 1. Bukan penjahit atau transaksi nyata.</p>
        <?php endif; ?>
    </div>

    <div data-results-map class="mt-6 hidden">
        <div class="grid gap-4 lg:grid-cols-[1fr_320px]">
            <div class="map-shell">
                <div id="map" class="map-canvas"
                     data-map
                     data-lat="<?= e($filters['latitude'] ?: '-7.7956') ?>"
                     data-lng="<?= e($filters['longitude'] ?: '110.3695') ?>"
                     data-zoom="12"
                     data-markers="map-markers"></div>
            </div>
            <div class="space-y-2">
                <div class="notice">
                    Pin menampilkan area penjahit pada data demo, bukan alamat rumah lengkap. Detail lokasi hanya dibagikan setelah pesanan atau kunjungan diterima.
                </div>
                <?php foreach (array_slice($tailors, 0, 8) as $tailor): ?>
                    <a href="<?= url('/penjahit/' . $tailor['id']) ?>" class="card flex items-center justify-between gap-3 p-3.5 hover:border-maroon/30">
                        <span class="min-w-0">
                            <span class="block truncate text-[13px] font-semibold text-maroon"><?= e($tailor['business_name']) ?></span>
                            <span class="block text-[11.5px] text-muted"><?= e($tailor['city']) ?><?= $tailor['distance_km'] !== null ? ' · ' . e((string) $tailor['distance_km']) . ' km' : '' ?></span>
                        </span>
                        <?= icon('chevron-right', 'h-4 w-4 flex-none text-muted') ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script type="application/json" id="map-markers"><?= $markersJson ?></script>
