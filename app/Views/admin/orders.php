<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel admin</p>
        <h1 class="display-page mt-2">Semua pesanan</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Pantau status, pembayaran, dan sengketa. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <form method="get" action="<?= url('/admin/pesanan') ?>" class="flex flex-col gap-3 sm:flex-row">
        <input type="text" name="q" value="<?= e($q) ?>" class="input" placeholder="Cari kode, pelanggan, atau penjahit">
        <select name="status" class="select sm:w-56">
            <option value="">Semua status</option>
            <?php foreach (['menunggu_konfirmasi', 'menunggu_persetujuan', 'menunggu_dp', 'dikerjakan', 'siap', 'selesai', 'ditolak', 'dibatalkan', 'sengketa'] as $value): ?>
                <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e(\App\Support\Status::label('order', $value)) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <div class="mt-5 overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Penjahit</th><th>Status</th><th class="text-right">Dibayar</th><th>Dibuat</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="font-semibold text-maroon"><?= e($order['code']) ?></td>
                        <td><?= e($order['customer_name']) ?></td>
                        <td><?= e($order['business_name']) ?></td>
                        <td><?= status_badge($order['status'], 'order') ?></td>
                        <td class="text-right"><?= format_rupiah((int) ($order['paid_total'] ?? 0)) ?></td>
                        <td class="text-[11px] text-muted"><?= e(format_date($order['created_at'])) ?></td>
                        <td class="text-right"><a href="<?= url('/admin/pesanan/' . $order['id']) ?>" class="btn btn-sm btn-secondary">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
