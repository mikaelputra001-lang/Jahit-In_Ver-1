<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel admin</p>
        <h1 class="display-page mt-2">Pembayaran</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Ringkasan pembayaran mock. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <div class="grid gap-3 sm:grid-cols-3">
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Berhasil</p><p class="stat-value mt-1"><?= format_rupiah((int) $totals['success']) ?></p></div>
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Menunggu</p><p class="stat-value mt-1"><?= format_rupiah((int) $totals['pending']) ?></p></div>
        <div class="stat-card"><p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Dikembalikan</p><p class="stat-value mt-1"><?= format_rupiah((int) $totals['refunded']) ?></p></div>
    </div>

    <form method="get" action="<?= url('/admin/pembayaran') ?>" class="mt-5 flex flex-col gap-3 sm:flex-row">
        <input type="text" name="q" value="<?= e($q) ?>" class="input" placeholder="Cari kode pesanan, kunjungan, nama, atau ref">
        <select name="status" class="select sm:w-48">
            <option value="">Semua status</option>
            <?php foreach (['menunggu', 'berhasil', 'gagal', 'dikembalikan'] as $value): ?>
                <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e(\App\Support\Status::label('payment', $value)) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <div class="mt-5 overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr><th>Ref</th><th>Pelanggan</th><th>Pesanan/Kunjungan</th><th>Jenis</th><th>Metode</th><th>Status</th><th class="text-right">Nominal</th><th>Waktu</th></tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td class="text-[12px] font-semibold text-maroon"><?= e($payment['provider_ref'] ?: '#' . $payment['id']) ?></td>
                        <td><?= e($payment['customer_name'] ?? '—') ?></td>
                        <td class="text-[12px]"><?= e($payment['order_code'] ?: ($payment['visit_code'] ?: '—')) ?></td>
                        <td><?= e(payment_type_label($payment['type'])) ?></td>
                        <td class="uppercase text-[11px]"><?= e($payment['method']) ?></td>
                        <td><?= status_badge($payment['status'], 'payment') ?></td>
                        <td class="text-right font-semibold"><?= format_rupiah((int) $payment['amount']) ?></td>
                        <td class="text-[11px] text-muted"><?= e(format_date($payment['paid_at'] ?: $payment['created_at'], true)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
