<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel admin</p>
        <h1 class="display-page mt-2">Dasbor admin</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Ringkasan pengguna, pesanan, sengketa, dan dana platform. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pelanggan</p><p class="stat-value mt-1"><?= (int) $stats['customers'] ?></p></div>
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Penjahit</p><p class="stat-value mt-1"><?= (int) $stats['tailors'] ?></p></div>
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Menunggu verifikasi</p><p class="stat-value mt-1"><?= (int) $stats['pending_tailors'] ?></p><a href="<?= url('/admin/verifikasi') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Tinjau</a></div>
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pesanan aktif</p><p class="stat-value mt-1"><?= (int) $stats['active_orders'] ?></p></div>
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Permintaan terbuka</p><p class="stat-value mt-1"><?= (int) $stats['open_requests'] ?></p></div>
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sengketa terbuka</p><p class="stat-value mt-1"><?= (int) $stats['open_disputes'] ?></p><a href="<?= url('/admin/sengketa') ?>" class="mt-1 inline-block text-[11.5px] font-semibold text-gold-deep hover:underline">Tangani</a></div>
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Dana tertahan</p><p class="stat-value mt-1"><?= format_rupiah((int) $stats['held']) ?></p></div>
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Komisi cair</p><p class="stat-value mt-1"><?= format_rupiah((int) $stats['revenue']) ?></p></div>
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-2">
        <div class="card card-padded">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Pesanan terbaru</h2>
                <a href="<?= url('/admin/pesanan') ?>" class="btn btn-sm btn-outline">Semua</a>
            </div>
            <?php if (!$recentOrders): ?>
                <div class="empty-state mt-4"><p class="text-[13px] text-muted">Belum ada pesanan.</p></div>
            <?php else: ?>
                <div class="mt-4 space-y-2">
                    <?php foreach ($recentOrders as $order): ?>
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-line bg-surface px-3 py-2.5">
                            <div class="min-w-0">
                                <a href="<?= url('/admin/pesanan/' . $order['id']) ?>" class="font-sans text-[13px] font-semibold text-maroon hover:underline"><?= e($order['code']) ?></a>
                                <p class="text-[11px] text-muted"><?= e($order['customer_name']) ?> · <?= e($order['business_name']) ?></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <?= status_badge($order['status'], 'order') ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="card card-padded">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Menunggu verifikasi</h2>
                <a href="<?= url('/admin/verifikasi') ?>" class="btn btn-sm btn-outline">Semua</a>
            </div>
            <?php if (!$pendingTailors): ?>
                <div class="empty-state mt-4"><p class="text-[13px] text-muted">Tidak ada penjahit menunggu verifikasi.</p></div>
            <?php else: ?>
                <div class="mt-4 space-y-2">
                    <?php foreach ($pendingTailors as $tailor): ?>
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-line bg-surface px-3 py-2.5">
                            <div class="min-w-0">
                                <p class="font-sans text-[13px] font-semibold text-maroon"><?= e($tailor['business_name']) ?></p>
                                <p class="text-[11px] text-muted"><?= e($tailor['owner_name']) ?> · <?= e($tailor['city']) ?></p>
                            </div>
                            <a href="<?= url('/admin/verifikasi/' . $tailor['id']) ?>" class="btn btn-sm btn-secondary">Tinjau</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="card card-padded lg:col-span-2">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Sengketa terbuka</h2>
                <a href="<?= url('/admin/sengketa') ?>" class="btn btn-sm btn-outline">Semua</a>
            </div>
            <?php if (!$openDisputes): ?>
                <div class="empty-state mt-4"><p class="text-[13px] text-muted">Tidak ada sengketa terbuka.</p></div>
            <?php else: ?>
                <div class="mt-4 space-y-2">
                    <?php foreach ($openDisputes as $dispute): ?>
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-line bg-surface px-3 py-2.5">
                            <div class="min-w-0">
                                <p class="font-sans text-[13px] font-semibold text-maroon"><?= e($dispute['order_code']) ?> · <?= e($dispute['reason']) ?></p>
                                <p class="text-[11px] text-muted">Dibuka oleh <?= e($dispute['opener_name']) ?> · <?= e($dispute['business_name']) ?></p>
                            </div>
                            <a href="<?= url('/admin/sengketa/' . $dispute['id']) ?>" class="btn btn-sm btn-secondary">Tangani</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
