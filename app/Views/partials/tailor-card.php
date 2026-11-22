<?php
$rating = (float) ($tailor['rating'] ?? 0);
$reviewCount = (int) ($tailor['review_count'] ?? 0);
$categories = array_filter(explode(',', (string) ($tailor['categories'] ?? '')));
$availability = $tailor['availability'] ?? 'buka';
$availabilityClass = $availability === 'buka' ? 'badge-success' : ($availability === 'penuh' ? 'badge-warning' : 'badge-neutral');
$availabilityLabel = $availability === 'buka' ? 'Menerima pesanan' : ($availability === 'penuh' ? 'Sedang penuh' : 'Tutup sementara');
?>
<article class="card card-hover flex h-full flex-col overflow-hidden">
    <div class="h-1.5 bg-maroon"></div>
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start gap-3">
            <span class="avatar avatar-lg"><?= e(initials($tailor['business_name'])) ?></span>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-1.5">
                    <h3 class="truncate font-display text-[19px] font-semibold leading-tight text-maroon">
                        <a href="<?= url('/penjahit/' . $tailor['id']) ?>" class="hover:underline"><?= e($tailor['business_name']) ?></a>
                    </h3>
                    <?php if (!empty($tailor['is_verified'])): ?>
                        <span class="text-gold" title="Terverifikasi admin"><?= icon('verified', 'h-4 w-4') ?></span>
                    <?php endif; ?>
                </div>
                <p class="mt-1 flex items-center gap-1 text-[12px] text-muted">
                    <?= icon('location', 'h-3.5 w-3.5 flex-none') ?>
                    <?= e($tailor['city']) ?><?php if (($tailor['distance_km'] ?? null) !== null): ?> · <?= e((string) $tailor['distance_km']) ?> km<?php endif; ?>
                </p>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1.5">
            <span class="flex items-center gap-1 text-[12px] font-semibold text-maroon">
                <span class="text-gold"><?= stars($rating, 'h-3.5 w-3.5') ?></span>
                <?= $reviewCount ? number_format($rating, 1, ',', '.') : 'Baru' ?>
            </span>
            <span class="text-[11.5px] text-muted"><?= $reviewCount ?> ulasan demo</span>
            <span class="badge <?= $availabilityClass ?>"><?= e($availabilityLabel) ?></span>
        </div>

        <p class="mt-3 line-clamp-2 text-[13px] leading-relaxed text-ink/70"><?= e($tailor['description'] ?: 'Penjahit lokal terverifikasi di ' . $tailor['city'] . '.') ?></p>

        <div class="mt-3 flex flex-wrap gap-1.5">
            <?php foreach ($categories as $category): ?>
                <span class="chip"><?= e(\App\Support\Status::serviceCategory($category)) ?></span>
            <?php endforeach; ?>
            <?php if (!empty($tailor['visit_mode'])): ?>
                <span class="chip !border-gold/40 !bg-gold/10"><?= icon('visit', 'h-3.5 w-3.5') ?> Bisa kunjungan</span>
            <?php endif; ?>
        </div>

        <div class="mt-auto flex items-end justify-between gap-3 pt-5">
            <div>
                <p class="text-[10.5px] font-medium uppercase tracking-wide text-muted">Mulai dari</p>
                <p class="price"><?= format_rupiah((int) ($tailor['min_price'] ?? 0)) ?></p>
            </div>
            <a href="<?= url('/penjahit/' . $tailor['id']) ?>" class="btn btn-sm btn-secondary">Lihat profil <?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>
    </div>
</article>
