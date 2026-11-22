<?php
$paidTotal = (int) ($dispute['paid_total'] ?? 0);
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/admin/sengketa') ?>" class="hover:text-maroon">Sengketa</a>
            <span>/</span>
            <span class="text-maroon"><?= e($dispute['order_code']) ?></span>
        </nav>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="eyebrow">Detail sengketa</p>
                <h1 class="display-page mt-2"><?= e($dispute['order_code']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted"><?= e($dispute['reason']) ?> · dibuka oleh <?= e($dispute['opener_name']) ?></p>
            </div>
            <?= status_badge($dispute['status'], 'dispute') ?>
        </div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_360px]">
    <div class="space-y-5">
        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Laporan sengketa</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pesanan</dt><dd class="mt-1 text-[13px] font-semibold text-maroon"><?= e($dispute['order_code']) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Status pesanan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::label('order', $order['status'] ?? '')) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Dibuka oleh</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($dispute['opener_name']) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Penjahit</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($dispute['business_name']) ?> (<?= e($dispute['tailor_name']) ?>)</dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Total dibayar</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah($paidTotal) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Harga final</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) ($order['agreed_price'] ?? 0)) ?></dd></div>
            </dl>
            <div class="mt-4 border-t border-line pt-4">
                <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Kronologi</p>
                <p class="mt-1.5 whitespace-pre-line text-[13px] leading-relaxed text-ink/80"><?= e($dispute['description']) ?></p>
            </div>
            <?php if (!empty($dispute['evidence_path'])): ?>
                <div class="mt-4">
                    <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Bukti</p>
                    <img src="<?= media_url($dispute['evidence_path']) ?>" alt="Bukti sengketa" class="mt-2 h-48 w-full rounded-xl border border-line object-cover sm:w-64">
                </div>
            <?php endif; ?>
        </div>

        <?php if ($dispute['status'] !== 'selesai'): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Putuskan sengketa</h2>
                <form method="post" action="<?= url('/admin/sengketa/' . $dispute['id'] . '/selesai') ?>" class="mt-4 space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="label" for="decision">Keputusan <span class="text-danger">*</span></label>
                        <select id="decision" name="decision" class="select" required>
                            <option value="refund">Kembalikan dana (refund)</option>
                            <option value="continue">Lanjutkan pesanan</option>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="refund_amount">Nominal pengembalian (Rp)</label>
                        <input id="refund_amount" name="refund_amount" type="number" min="0" max="<?= $paidTotal ?>" step="1000" class="input" value="0">
                        <p class="hint">Maksimal <?= format_rupiah($paidTotal) ?>. Isi 0 bila lanjutkan pesanan.</p>
                    </div>
                    <div>
                        <label class="label" for="resolution">Alasan keputusan <span class="text-danger">*</span></label>
                        <textarea id="resolution" name="resolution" rows="3" maxlength="2000" class="textarea" required placeholder="Jelaskan keputusan dan tindak lanjut."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan keputusan</button>
                </form>
            </div>
        <?php else: ?>
            <div class="card card-padded border-success/20 bg-success/5">
                <h2 class="font-display text-[22px] font-semibold text-success">Sengketa selesai</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-ink/80"><?= nl2br(e($dispute['resolution'] ?: '—')) ?></p>
                <?php if ($dispute['refund_amount'] !== null): ?>
                    <p class="mt-2 font-semibold text-danger">Pengembalian <?= format_rupiah((int) $dispute['refund_amount']) ?></p>
                <?php endif; ?>
                <?php if (!empty($dispute['resolved_at'])): ?>
                    <p class="mt-2 text-[11px] text-muted">Diselesaikan <?= e(format_date($dispute['resolved_at'], true)) ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card overflow-hidden">
            <div class="h-1.5 bg-maroon"></div>
            <div class="p-5 space-y-2 text-[12.5px]">
                <div class="flex items-start justify-between gap-3"><span class="text-muted">Dibuat</span><span class="text-right text-ink/75"><?= e(format_date($dispute['created_at'], true)) ?></span></div>
                <?php if (!empty($dispute['resolved_at'])): ?><div class="flex items-start justify-between gap-3"><span class="text-muted">Selesai</span><span class="text-right text-ink/75"><?= e(format_date($dispute['resolved_at'], true)) ?></span></div><?php endif; ?>
            </div>
        </div>
        <div class="notice !text-[11.5px]">
            <strong class="text-maroon">Aturan:</strong> pengembalian tidak boleh melebihi total pembayaran. Keputusan dikirim ke kedua pihak.
        </div>
    </aside>
</section>
