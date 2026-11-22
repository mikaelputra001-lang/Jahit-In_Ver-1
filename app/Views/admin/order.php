<?php
$stageIndex = $stageIndex ?? -1;
$progress = $order['progress'] ?? [];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/admin/pesanan') ?>" class="hover:text-maroon">Pesanan</a>
            <span>/</span>
            <span class="text-maroon"><?= e($order['code']) ?></span>
        </nav>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="eyebrow">Detail pesanan</p>
                <h1 class="display-page mt-2"><?= e($order['code']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted"><?= e($order['customer_name']) ?> · <?= e($order['business_name']) ?> · <?= e(\App\Support\Status::serviceCategory($order['category'])) ?></p>
            </div>
            <?= status_badge($order['status'], 'order') ?>
        </div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_360px]">
    <div class="space-y-5">
        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Ringkasan</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pelanggan</dt><dd class="mt-1 text-[13px] font-semibold text-maroon"><?= e($order['customer_name']) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Penjahit</dt><dd class="mt-1 text-[13px] font-semibold text-maroon"><?= e($order['business_name']) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Layanan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($order['service_name'] ?: 'Permintaan jahit') ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Kategori</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::serviceCategory($order['category'])) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sumber bahan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::fabricSource($order['fabric_source'])) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Lingkup</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::workScope($order['work_scope'])) ?></dd></div>
                <?php if (!empty($order['proposed_price'])): ?>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Harga diajukan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) $order['proposed_price']) ?></dd></div>
                <?php endif; ?>
                <?php if (!empty($order['agreed_price'])): ?>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Harga final</dt><dd class="mt-1 text-[13px] font-semibold text-maroon"><?= format_rupiah((int) $order['agreed_price']) ?></dd></div>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pembayaran awal</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) $order['deposit_amount']) ?></dd></div>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sudah dibayar</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) ($order['paid_total'] ?? 0)) ?></dd></div>
                <?php endif; ?>
            </dl>
            <?php if (!empty($order['notes'])): ?>
                <div class="mt-4 border-t border-line pt-4">
                    <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Catatan kebutuhan</p>
                    <p class="mt-1.5 whitespace-pre-line text-[13px] leading-relaxed text-ink/80"><?= e($order['notes']) ?></p>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($progress): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Progres</h2>
                <div class="mt-4"><?php require base_path('app/Views/partials/progress.php'); ?></div>
                <div class="mt-4 space-y-2">
                    <?php foreach ($progress as $entry): ?>
                        <div class="rounded-xl border border-line bg-surface px-3 py-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-sans text-[13px] font-semibold text-maroon"><?= e(\App\Support\Status::label('progress', $entry['stage'])) ?></span>
                                <span class="text-[10px] text-muted"><?= e(format_date($entry['created_at'], true)) ?></span>
                            </div>
                            <p class="mt-1 text-[11.5px] text-ink/75"><?= e($entry['notes']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($order['payments']): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Pembayaran</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="data-table">
                        <thead><tr><th>Jenis</th><th>Metode</th><th>Status</th><th class="text-right">Nominal</th><th>Waktu</th></tr></thead>
                        <tbody>
                            <?php foreach ($order['payments'] as $payment): ?>
                                <tr>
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
            </div>
        <?php endif; ?>

        <?php if ($order['dispute']): ?>
            <div class="card card-padded border-danger/30">
                <h2 class="font-display text-[22px] font-semibold text-danger">Sengketa</h2>
                <p class="mt-2 text-[12px] text-muted">Status <?= e(\App\Support\Status::label('dispute', $order['dispute']['status'])) ?> · dibuka oleh <?= e($order['dispute']['opener_name'] ?? '') ?></p>
                <p class="mt-3 whitespace-pre-line text-[13px] text-ink/80"><?= e($order['dispute']['description']) ?></p>
                <a href="<?= url('/admin/sengketa/' . $order['dispute']['id']) ?>" class="btn btn-sm btn-secondary mt-3">Tangani sengketa</a>
            </div>
        <?php endif; ?>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card overflow-hidden">
            <div class="h-1.5 bg-maroon"></div>
            <div class="p-5 space-y-2 text-[12.5px]">
                <div class="flex items-start justify-between gap-3"><span class="text-muted">Dibuat</span><span class="text-right text-ink/75"><?= e(format_date($order['created_at'], true)) ?></span></div>
                <?php if (!empty($order['accepted_at'])): ?><div class="flex items-start justify-between gap-3"><span class="text-muted">Diterima</span><span class="text-right text-ink/75"><?= e(format_date($order['accepted_at'], true)) ?></span></div><?php endif; ?>
                <?php if (!empty($order['approved_at'])): ?><div class="flex items-start justify-between gap-3"><span class="text-muted">Harga disetujui</span><span class="text-right text-ink/75"><?= e(format_date($order['approved_at'], true)) ?></span></div><?php endif; ?>
                <?php if (!empty($order['completed_at'])): ?><div class="flex items-start justify-between gap-3"><span class="text-muted">Selesai</span><span class="text-right text-ink/75"><?= e(format_date($order['completed_at'], true)) ?></span></div><?php endif; ?>
            </div>
        </div>
        <div class="notice !text-[11.5px]">
            <strong class="text-maroon">Admin:</strong> keputusan sengketa dilakukan dari halaman sengketa. Dana cair sesuai aturan platform.
        </div>
    </aside>
</section>
