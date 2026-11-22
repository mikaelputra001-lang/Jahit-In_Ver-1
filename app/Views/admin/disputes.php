<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel admin</p>
        <h1 class="display-page mt-2">Sengketa</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Tinjau dan putuskan sengketa pesanan. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <div class="flex flex-wrap gap-2">
        <?php foreach (['' => 'Semua', 'terbuka' => 'Terbuka', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $value => $label): ?>
            <a href="<?= url('/admin/sengketa' . ($value !== '' ? '?status=' . $value : '')) ?>" class="chip <?= $status === $value ? 'chip-active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (!$disputes): ?>
        <div class="empty-state mt-5">
            <p class="text-[13px] text-muted">Tidak ada sengketa pada filter ini.</p>
        </div>
    <?php else: ?>
        <div class="mt-5 overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr><th>Pesanan</th><th>Dibuka oleh</th><th>Penjahit</th><th>Alasan</th><th>Status</th><th>Dibuat</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($disputes as $dispute): ?>
                        <tr>
                            <td class="font-semibold text-maroon"><?= e($dispute['order_code']) ?></td>
                            <td><?= e($dispute['opener_name']) ?></td>
                            <td><?= e($dispute['business_name']) ?></td>
                            <td class="text-[12px]"><?= e($dispute['reason']) ?></td>
                            <td><?= status_badge($dispute['status'], 'dispute') ?></td>
                            <td class="text-[11px] text-muted"><?= e(format_date($dispute['created_at'])) ?></td>
                            <td class="text-right"><a href="<?= url('/admin/sengketa/' . $dispute['id']) ?>" class="btn btn-sm btn-secondary">Tangani</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
