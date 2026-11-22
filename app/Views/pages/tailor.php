<?php
$rating = (float) ($tailor['rating'] ?? 0);
$reviewCount = (int) ($tailor['review_count'] ?? 0);
$availabilityClass = $tailor['availability'] === 'buka' ? 'badge-success' : ($tailor['availability'] === 'penuh' ? 'badge-warning' : 'badge-neutral');
$hasVisit = !empty($tailor['visit_mode']) && !empty($tailor['visit_active']);
$categories = array_values(array_filter(explode(',', (string) ($tailor['categories'] ?? ''))));
$mapsUrl = 'https://www.openstreetmap.org/?mlat=' . urlencode((string) $tailor['latitude']) . '&mlon=' . urlencode((string) $tailor['longitude']) . '#map=15/' . urlencode((string) $tailor['latitude']) . '/' . urlencode((string) $tailor['longitude']);
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-7 lg:py-9">
        <nav class="flex flex-wrap items-center gap-1.5 text-[12px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/') ?>" class="hover:text-maroon">Beranda</a>
            <?= icon('chevron-right', 'h-3.5 w-3.5') ?>
            <a href="<?= url('/cari') ?>" class="hover:text-maroon">Cari penjahit</a>
            <?= icon('chevron-right', 'h-3.5 w-3.5') ?>
            <span class="text-maroon"><?= e($tailor['business_name']) ?></span>
        </nav>

        <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-start">
            <span class="avatar avatar-lg !h-20 !w-20 !text-[24px]"><?= e(initials($tailor['business_name'])) ?></span>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="font-display text-[30px] font-semibold leading-tight text-maroon sm:text-[36px]"><?= e($tailor['business_name']) ?></h1>
                    <?php if ($tailor['is_verified']): ?>
                        <span class="badge badge-success"><?= icon('verified', 'h-3.5 w-3.5') ?> Terverifikasi</span>
                    <?php endif; ?>
                </div>
                <p class="mt-2 text-[14px] text-muted"><?= e($tailor['owner_name']) ?> · <?= e($tailor['city']) ?><?php if ($distance !== null): ?> · <?= e((string) $distance) ?> km dari lokasi Anda<?php endif; ?></p>
                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-[12.5px]">
                    <span class="flex items-center gap-1 font-semibold text-maroon">
                        <span class="text-gold"><?= stars($rating, 'h-4 w-4') ?></span>
                        <?= $reviewCount ? number_format($rating, 1, ',', '.') : 'Belum ada rating' ?>
                        <span class="font-normal text-muted">(<?= $reviewCount ?> ulasan demo)</span>
                    </span>
                    <span class="badge <?= $availabilityClass ?>"><?= e(\App\Support\Status::label('availability', $tailor['availability'])) ?></span>
                    <span class="text-muted"><?= icon('clock', 'h-3.5 w-3.5 inline') ?> <?= e($tailor['working_hours'] ?: 'Jam kerja belum diisi') ?></span>
                </div>
                <div class="mt-4 flex flex-wrap gap-1.5">
                    <?php foreach ($categories as $category): ?>
                        <span class="chip"><?= e(\App\Support\Status::serviceCategory($category)) ?></span>
                    <?php endforeach; ?>
                    <?php if ($hasVisit): ?>
                        <span class="chip !border-gold/40 !bg-gold/10"><?= icon('visit', 'h-3.5 w-3.5') ?> Menerima kunjungan</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex flex-none flex-col gap-2 sm:w-56">
                <a href="#layanan" class="btn btn-primary"><?= icon('needle', 'h-4 w-4') ?> Pesan layanan</a>
                <?php if ($hasVisit): ?>
                    <a href="<?= url('/kunjungan/baru/' . $tailor['id']) ?>" class="btn btn-outline"><?= icon('visit', 'h-4 w-4') ?> Ajukan kunjungan</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="container-page grid gap-6 py-8 lg:grid-cols-[1fr_340px]">
    <div class="space-y-6">
        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Tentang penjahit</h2>
            <p class="mt-3 text-[14px] leading-relaxed text-ink/75"><?= nl2br(e($tailor['description'] ?: 'Profil usaha belum dilengkapi.')) ?></p>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl bg-cream px-4 py-3">
                    <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Area layanan</p>
                    <p class="mt-1 text-[13.5px] font-semibold text-maroon"><?= e(area_only($tailor['address'], $tailor['city'])) ?></p>
                    <p class="mt-0.5 text-[11.5px] text-muted">Radius hingga <?= e(rtrim(rtrim((string) $tailor['service_radius_km'], '0'), '.')) ?> km</p>
                </div>
                <div class="rounded-xl bg-cream px-4 py-3">
                    <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Bahan & lingkup</p>
                    <p class="mt-1 text-[13.5px] font-semibold text-maroon">Bahan pelanggan atau penjahit</p>
                    <p class="mt-0.5 text-[11.5px] text-muted">Sumber bahan tetap dikonfirmasi saat memesan.</p>
                </div>
            </div>
            <p class="mt-4 text-[11.5px] leading-relaxed text-muted">Alamat lengkap tidak ditampilkan di halaman publik. Untuk layanan kunjungan, detail lokasi pelanggan hanya dibagikan kepada penjahit setelah kunjungan diterima.</p>
        </div>

        <div id="layanan" class="card overflow-hidden">
            <div class="border-b border-line px-5 py-4">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Layanan & rentang harga</h2>
                <p class="text-[12px] text-muted">Rentang adalah perkiraan awal. Penjahit mengajukan harga final setelah detail pesanan dikonfirmasi.</p>
            </div>
            <div class="divide-y divide-line">
                <?php if (!$services): ?>
                    <div class="p-6 text-[13px] text-muted">Penjahit ini belum menambahkan layanan aktif.</div>
                <?php endif; ?>
                <?php foreach ($services as $service): ?>
                    <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-sans text-[15px] font-semibold text-maroon"><?= e($service['name']) ?></h3>
                                <span class="badge <?= $service['category'] === 'permak' ? 'badge-gold' : 'badge-maroon' ?>"><?= e(\App\Support\Status::serviceCategory($service['category'])) ?></span>
                            </div>
                            <p class="mt-1 text-[12.5px] leading-relaxed text-ink/65"><?= e($service['description'] ?: 'Detail layanan dapat ditanyakan langsung kepada penjahit.') ?></p>
                            <p class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-muted">
                                <span class="font-semibold text-maroon"><?= format_rupiah_range((int) $service['price_min'], (int) $service['price_max']) ?></span>
                                <span><?= icon('clock', 'h-3.5 w-3.5 inline') ?> estimasi <?= (int) $service['estimated_days'] ?> hari</span>
                                <?php $fabricSchemes = \App\Models\Service::schemeList($service['fabric_schemes'] ?? null) ?: ['pelanggan']; ?>
                                <span><?= e(implode(' / ', array_map(fn(string $scheme): string => \App\Support\Status::fabricSource($scheme), $fabricSchemes))) ?></span>
                            </p>
                        </div>
                        <a href="<?= url('/pesan/layanan/' . $service['id']) ?>" class="btn btn-sm btn-secondary flex-none">Pesan</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($portfolios): ?>
            <div class="card card-padded">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Portofolio</h2>
                        <p class="text-[12px] text-muted">Ilustrasi hasil kerja demo, bukan foto pelanggan nyata.</p>
                    </div>
                    <span class="badge badge-neutral">Demo</span>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($portfolios as $portfolio): ?>
                        <figure class="overflow-hidden rounded-xl border border-line bg-cream">
                            <img src="<?= e(media_url($portfolio['image_path'])) ?>" alt="Ilustrasi <?= e($portfolio['title']) ?>" class="aspect-[4/3] w-full object-cover" loading="lazy">
                            <figcaption class="px-3 py-2.5">
                                <p class="text-[12.5px] font-semibold text-maroon"><?= e($portfolio['title']) ?></p>
                                <p class="text-[10.5px] text-muted">Contoh hasil kerja demo</p>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div id="ulasan" class="card card-padded">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Ulasan pelanggan</h2>
                    <p class="text-[12px] text-muted">Ulasan berikut berasal dari data demo aplikasi.</p>
                </div>
                <span class="flex items-center gap-1.5 text-[13px] font-semibold text-maroon">
                    <span class="text-gold"><?= stars($rating, 'h-4 w-4') ?></span>
                    <?= $reviewCount ? number_format($rating, 1, ',', '.') : '—' ?>
                </span>
            </div>
            <?php if (!$reviews): ?>
                <div class="mt-4 rounded-xl border border-dashed border-line bg-cream/60 p-5 text-center text-[13px] text-muted">Belum ada ulasan pada data demo untuk penjahit ini.</div>
            <?php else: ?>
                <div class="mt-4 space-y-3">
                    <?php foreach ($reviews as $review): ?>
                        <article class="rounded-xl border border-line bg-cream/50 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="avatar !h-8 !w-8 !text-[10px]"><?= e(initials($review['reviewer_name'])) ?></span>
                                    <div>
                                        <p class="text-[12.5px] font-semibold text-maroon"><?= e($review['reviewer_name']) ?></p>
                                        <p class="text-[10.5px] text-muted"><?= e($review['service_name'] ?: 'Layanan jahit') ?> · <?= e(format_date($review['created_at'])) ?></p>
                                    </div>
                                </div>
                                <span class="text-gold"><?= stars((float) $review['rating'], 'h-3.5 w-3.5') ?></span>
                            </div>
                            <p class="mt-2.5 text-[13px] leading-relaxed text-ink/75"><?= nl2br(e($review['comment'] ?: 'Pelanggan tidak menulis komentar.')) ?></p>
                            <p class="mt-2 text-[10px] text-muted">Ulasan demo · pesanan <?= e($review['order_code']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card overflow-hidden">
            <div class="h-1.5 bg-maroon"></div>
            <div class="p-5">
                <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Mulai dari</p>
                <p class="price mt-1 !text-[28px]"><?= format_rupiah((int) ($tailor['min_price'] ?? 0)) ?></p>
                <p class="mt-1 text-[11.5px] text-muted">Harga awal layanan aktif termurah.</p>
                <div class="mt-4 space-y-2.5 text-[12.5px]">
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Kota</span><span class="font-semibold text-maroon"><?= e($tailor['city']) ?></span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Radius layanan</span><span class="font-semibold text-maroon"><?= e(rtrim(rtrim((string) $tailor['service_radius_km'], '0'), '.')) ?> km</span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Ketersediaan</span><span class="font-semibold text-maroon"><?= e(\App\Support\Status::label('availability', $tailor['availability'])) ?></span></div>
                    <?php if ($hasVisit): ?>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Kunjungan</span><span class="font-semibold text-maroon">Radius <?= e(rtrim(rtrim((string) $tailor['visit_radius_km'], '0'), '.')) ?> km</span></div>
                    <?php endif; ?>
                </div>
                <div class="mt-5 grid gap-2">
                    <a href="#layanan" class="btn btn-primary btn-block">Pilih layanan</a>
                    <?php if ($hasVisit): ?>
                        <a href="<?= url('/kunjungan/baru/' . $tailor['id']) ?>" class="btn btn-outline btn-block">Minta penjahit datang</a>
                    <?php endif; ?>
                </div>
                <div class="notice mt-4 !text-[11px]">
                    <?= icon('shield', 'h-4 w-4 inline text-gold-deep') ?>
                    Dana ditahan platform. Penjahit menerima bagian bersih setelah pesanan selesai.
                </div>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-line px-4 py-3">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Lokasi area</h2>
                <p class="text-[11px] text-muted">Perkiraan area, bukan titik rumah.</p>
            </div>
            <?php if (!empty($tailor['latitude']) && !empty($tailor['longitude'])): ?>
                <div class="map-shell !rounded-none !border-0 !border-b !border-line">
                    <div id="map" class="map-canvas" style="min-height:230px"
                         data-map
                         data-lat="<?= e((string) $tailor['latitude']) ?>"
                         data-lng="<?= e((string) $tailor['longitude']) ?>"
                         data-zoom="14"
                         data-markers="profile-map-markers"></div>
                </div>
                <div class="p-4">
                    <a href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener noreferrer" class="text-[12px] font-semibold text-maroon hover:underline">Buka di OpenStreetMap <?= icon('arrow-right', 'h-3.5 w-3.5 inline') ?></a>
                </div>
            <?php else: ?>
                <div class="p-4 text-[12px] text-muted">Titik peta belum diatur oleh penjahit.</div>
            <?php endif; ?>
        </div>

        <?php if ($hasVisit && $tailor['visit_tools']): ?>
            <div class="card card-padded">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Perlengkapan kunjungan</h2>
                <p class="mt-1.5 text-[12px] leading-relaxed text-muted"><?= e($tailor['visit_tools']) ?></p>
            </div>
        <?php endif; ?>
    </aside>
</section>

<script type="application/json" id="profile-map-markers"><?= $markerJson ?></script>
