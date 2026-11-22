<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Notifikasi</p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="display-page">Notifikasi</h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Pembaruan pesanan, pembayaran, kunjungan, dan verifikasi. Semua data adalah data demo.</p>
            </div>
            <?php if ($notifications): ?>
                <form method="post" action="<?= url('/notifikasi/baca-semua') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline">Tandai semua dibaca</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="container-page py-7">
    <?php if (!$notifications): ?>
        <div class="empty-state">
            <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('chat', 'h-6 w-6') ?></span>
            <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Belum ada notifikasi</h2>
            <p class="mt-2 max-w-md text-[13px] text-muted">Pembaruan pesanan dan kunjungan akan muncul di sini.</p>
        </div>
    <?php else: ?>
        <div class="space-y-2">
            <?php foreach ($notifications as $notification): ?>
                <article class="card <?= $notification['is_read'] ? 'bg-surface' : 'border-gold/40 bg-gold/5' ?> px-4 py-3">
                    <div class="flex items-start gap-3">
                        <span class="mt-1 grid h-2.5 w-2.5 flex-none rounded-full <?= $notification['is_read'] ? 'bg-line' : 'bg-gold' ?>"></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <h2 class="font-sans text-[13.5px] font-semibold text-maroon"><?= e($notification['title']) ?></h2>
                                <span class="text-[10.5px] text-muted"><?= e(time_ago($notification['created_at'])) ?></span>
                            </div>
                            <p class="mt-1 text-[12.5px] leading-relaxed text-ink/75"><?= e($notification['body']) ?></p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <?php if (!$notification['is_read']): ?>
                                    <span class="badge badge-gold">Belum dibaca</span>
                                <?php endif; ?>
                                <?php if (!empty($notification['link'])): ?>
                                    <form method="post" action="<?= url('/notifikasi/' . $notification['id'] . '/baca') ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-[11.5px] font-semibold text-gold-deep hover:underline">Buka <?= icon('chevron-right', 'h-3 w-3 inline') ?></button>
                                    </form>
                                <?php elseif (!$notification['is_read']): ?>
                                    <form method="post" action="<?= url('/notifikasi/' . $notification['id'] . '/baca') ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-[11.5px] font-semibold text-gold-deep hover:underline">Tandai dibaca</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
