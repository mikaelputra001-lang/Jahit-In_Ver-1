<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel penjahit</p>
        <h1 class="display-page mt-2">Pendapatan</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Ringkasan dana cair dan tertahan. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <div class="grid gap-3 sm:grid-cols-3">
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Dana cair</p>
            <p class="stat-value mt-1"><?= format_rupiah((int) $totals['paid']) ?></p>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Dana tertahan</p>
            <p class="stat-value mt-1"><?= format_rupiah((int) $totals['held']) ?></p>
        </div>
        <div class="stat-card">
            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Komisi platform</p>
            <p class="stat-value mt-1"><?= format_rupiah((int) $totals['commission']) ?></p>
        </div>
    </div>

    <div class="mt-5 card overflow-hidden">
        <div class="border-b border-line px-5 py-4">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Riwayat payout</h2>
        </div>
        <?php if (!$payouts): ?>
            <div class="empty-state">
                <p class="text-[13px] text-muted">Belum ada payout. Dana dicairkan setelah pesanan selesai.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr><th>Pesanan</th><th>Pelanggan</th><th>Status</th><th class="text-right">Nominal</th><th class="text-right">Komisi</th><th>Waktu</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payouts as $payout): ?>
                            <tr>
                                <td class="text-[12px] font-semibold text-maroon"><?= e($payout['order_code']) ?></td>
                                <td><?= e($payout['customer_name']) ?></td>
                                <td>
                                    <span class="badge <?= $payout['status'] === 'dicairkan' ? 'badge-success' : 'badge-warning' ?>"><?= e($payout['status'] === 'dicairkan' ? 'Dicairkan' : 'Tertahan') ?></span>
                                </td>
                                <td class="text-right font-semibold"><?= format_rupiah((int) $payout['amount']) ?></td>
                                <td class="text-right text-[11px] text-muted"><?= format_rupiah((int) $payout['commission']) ?></td>
                                <td class="text-[11px] text-muted"><?= e(format_date($payout['paid_at'] ?: $payout['created_at'], true)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
