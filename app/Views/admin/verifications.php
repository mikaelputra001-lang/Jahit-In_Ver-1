<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel admin</p>
        <h1 class="display-page mt-2">Verifikasi penjahit</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Tinjau dokumen dan status verifikasi. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <div class="flex flex-wrap gap-2">
        <?php foreach (['pending' => 'Menunggu', 'approved' => 'Terverifikasi', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $value => $label): ?>
            <a href="<?= url('/admin/verifikasi?status=' . $value) ?>" class="chip <?= $status === $value ? 'chip-active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (!$tailors): ?>
        <div class="empty-state mt-5">
            <p class="text-[13px] text-muted">Tidak ada penjahit pada filter ini.</p>
        </div>
    <?php else: ?>
        <div class="mt-5 overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr><th>Usaha</th><th>Pemilik</th><th>Kota</th><th>Layanan</th><th>Pesanan</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($tailors as $tailor): ?>
                        <tr>
                            <td class="font-semibold text-maroon"><?= e($tailor['business_name']) ?></td>
                            <td><?= e($tailor['owner_name']) ?></td>
                            <td><?= e($tailor['city']) ?></td>
                            <td><?= (int) ($tailor['service_count'] ?? 0) ?></td>
                            <td><?= (int) ($tailor['order_count'] ?? 0) ?></td>
                            <td><?= status_badge($tailor['verification_status'], 'verification') ?></td>
                            <td class="text-right"><a href="<?= url('/admin/verifikasi/' . $tailor['id']) ?>" class="btn btn-sm btn-secondary">Tinjau</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
