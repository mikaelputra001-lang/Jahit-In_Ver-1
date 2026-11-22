<?php
$paid = (int) ($order['paid_total'] ?? 0);
$agreed = (int) ($order['agreed_price'] ?? 0);
$remaining = max(0, $agreed - $paid);
$progress = $order['progress'] ?? [];
$revision = $order['revision'] ?? null;
$dispute = $order['dispute'] ?? null;
$customerReview = $order['customer_review'] ?? null;
$tailorReview = $order['tailor_review'] ?? null;
$meId = (int) $tailor['user_id'];
$stages = \App\Support\Status::orderStages();
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/penjahit/pesanan') ?>" class="hover:text-maroon">Pesanan masuk</a>
            <span>/</span>
            <span class="text-maroon"><?= e($order['code']) ?></span>
        </nav>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="eyebrow">Kelola pesanan</p>
                <h1 class="display-page mt-2"><?= e($order['customer_name']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted"><?= e($order['service_name'] ?: 'Permintaan jahit') ?> · <?= e(\App\Support\Status::serviceCategory($order['category'])) ?> · kode <?= e($order['code']) ?></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <?= status_badge($order['status'], 'order') ?>
            </div>
        </div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_360px]">
    <div class="space-y-5">
        <?php if ($canAccept): ?>
            <div class="card card-padded space-y-4">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Konfirmasi pesanan dan ajukan harga final</h2>
                    <p class="mt-1 text-[12px] text-muted">Tentukan harga final, estimasi pengerjaan, dan catatan. Pelanggan akan menyetujui sebelum membayar.</p>
                </div>
                <form method="post" action="<?= url('/penjahit/pesanan/' . $order['id'] . '/terima') ?>" class="space-y-4">
                    <?= csrf_field() ?>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="proposed_price">Harga final (Rp) <span class="text-danger">*</span></label>
                            <input id="proposed_price" name="proposed_price" type="number" min="1000" step="1000" class="input" required placeholder="150000">
                        </div>
                        <div>
                            <label class="label" for="proposed_days">Estimasi pengerjaan (hari) <span class="text-danger">*</span></label>
                            <input id="proposed_days" name="proposed_days" type="number" min="1" max="60" class="input" value="7" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label" for="proposed_note">Catatan untuk pelanggan</label>
                            <textarea id="proposed_note" name="proposed_note" rows="3" maxlength="500" class="textarea" placeholder="Contoh: bahan disediakan penjahit, termasuk kancing dan benang."></textarea>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <button type="submit" class="btn btn-primary">Ajukan harga final</button>
                    </div>
                </form>
                <form method="post" action="<?= url('/penjahit/pesanan/' . $order['id'] . '/tolak') ?>" class="space-y-3 border-t border-line pt-4" data-confirm="Tolak pesanan ini?">
                    <?= csrf_field() ?>
                    <label class="label" for="reject-reason">Alasan penolakan <span class="text-danger">*</span></label>
                    <textarea id="reject-reason" name="reason" rows="2" maxlength="500" class="textarea" required placeholder="Jelaskan alasan penolakan."></textarea>
                    <button type="submit" class="btn btn-sm btn-danger">Tolak pesanan</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($order['status'] === 'menunggu_persetujuan'): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Menunggu persetujuan pelanggan</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-muted">Harga final <?= format_rupiah((int) $order['proposed_price']) ?> dengan estimasi <?= (int) $order['proposed_days'] ?> hari telah diajukan. Pelanggan akan menyetujui atau membatalkan.</p>
                <?php if (!empty($order['proposed_note'])): ?>
                    <div class="mt-3 rounded-xl border border-line bg-cream/50 p-3 text-[12.5px] text-ink/75"><?= nl2br(e($order['proposed_note'])) ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($order['status'] === 'menunggu_dp'): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Menunggu pembayaran awal</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-muted">Harga final <?= format_rupiah($agreed) ?> disetujui. Pembayaran awal <?= format_rupiah((int) $order['deposit_amount']) ?> belum dilakukan pelanggan. Pengerjaan dimulai setelah pembayaran berhasil.</p>
            </div>
        <?php endif; ?>

        <?php if ($canProgress): ?>
            <div class="card card-padded space-y-4">
                <div>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Perbarui progres jahitan</h2>
                    <p class="mt-1 text-[12px] text-muted">Pilih tahap terbaru, tambahkan catatan, dan opsional foto. Tahap tidak boleh mundur.</p>
                </div>
                <form method="post" action="<?= url('/penjahit/pesanan/' . $order['id'] . '/progres') ?>" enctype="multipart/form-data" class="space-y-4">
                    <?= csrf_field() ?>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="stage">Tahap progres <span class="text-danger">*</span></label>
                            <select id="stage" name="stage" class="select" required>
                                <?php foreach ($stages as $stage): ?>
                                    <?php $idx = array_search($stage, $stages, true); ?>
                                    <?php if ($stageIndex >= 0 && $idx < $stageIndex) continue; ?>
                                    <option value="<?= e($stage) ?>"><?= e(\App\Support\Status::label('progress', $stage)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="label" for="progress-photo">Foto progres <span class="font-normal text-muted">(opsional)</span></label>
                            <input id="progress-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="input !py-2.5" data-preview="#progress-preview">
                            <div id="progress-preview"></div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label" for="progress-notes">Catatan progres <span class="text-danger">*</span></label>
                            <textarea id="progress-notes" name="notes" rows="3" maxlength="500" class="textarea" required placeholder="Contoh: kain sudah dipotong, mulai menjahit bagian badan."></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan progres dan beri tahu pelanggan</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (in_array($order['status'], ['dikerjakan', 'siap', 'selesai', 'sengketa'], true)): ?>
            <div class="card card-padded">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Progres jahitan</h2>
                        <p class="mt-1 text-[12px] text-muted">Tahap yang sudah dikerjakan.</p>
                    </div>
                    <span class="badge badge-maroon"><?= e(\App\Support\Status::label('progress', $order['latest_stage'] ?: 'diukur')) ?></span>
                </div>
                <div class="mt-4"><?php require base_path('app/Views/partials/progress.php'); ?></div>
                <?php if ($progress): ?>
                    <div class="mt-5 space-y-3">
                        <?php foreach ($progress as $entry): ?>
                            <div class="rounded-xl border border-line bg-surface px-4 py-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h3 class="font-sans text-[13.5px] font-semibold text-maroon"><?= e(\App\Support\Status::label('progress', $entry['stage'])) ?></h3>
                                    <span class="text-[10.5px] text-muted"><?= e(format_date($entry['created_at'], true)) ?></span>
                                </div>
                                <p class="mt-1.5 whitespace-pre-line text-[12px] leading-relaxed text-ink/75"><?= e($entry['notes']) ?></p>
                                <?php if (!empty($entry['photo_path'])): ?>
                                    <img src="<?= media_url($entry['photo_path']) ?>" alt="Foto progres" class="mt-3 h-32 w-full rounded-lg border border-line object-cover sm:w-48">
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Rincian kebutuhan</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pelanggan</dt><dd class="mt-1 text-[13px] font-semibold text-maroon"><?= e($order['customer_name']) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Layanan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($order['service_name'] ?: 'Permintaan jahit') ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Kategori</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::serviceCategory($order['category'])) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sumber bahan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::fabricSource($order['fabric_source'])) ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Lingkup pekerjaan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::workScope($order['work_scope'])) ?></dd></div>
                <?php if (!empty($order['proposed_price'])): ?>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Harga diajukan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) $order['proposed_price']) ?></dd></div>
                <?php endif; ?>
                <?php if ($agreed > 0): ?>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Harga final</dt><dd class="mt-1 text-[13px] font-semibold text-maroon"><?= format_rupiah($agreed) ?></dd></div>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pembayaran awal</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah((int) $order['deposit_amount']) ?></dd></div>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sudah dibayar</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah($paid) ?></dd></div>
                    <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sisa</dt><dd class="mt-1 text-[13px] text-ink/80"><?= format_rupiah($remaining) ?></dd></div>
                <?php endif; ?>
            </dl>
            <?php if (!empty($order['notes'])): ?>
                <div class="mt-4 border-t border-line pt-4">
                    <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Catatan kebutuhan</p>
                    <p class="mt-1.5 whitespace-pre-line text-[13px] leading-relaxed text-ink/80"><?= e($order['notes']) ?></p>
                </div>
            <?php endif; ?>
            <?php if (!empty($order['reference_image']) || !empty($order['fabric_photo'])): ?>
                <div class="mt-4 grid gap-3 border-t border-line pt-4 sm:grid-cols-2">
                    <?php if (!empty($order['reference_image'])): ?>
                        <div>
                            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Foto referensi</p>
                            <img src="<?= media_url($order['reference_image']) ?>" alt="Foto referensi" class="mt-2 h-40 w-full rounded-xl border border-line object-cover">
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($order['fabric_photo'])): ?>
                        <div>
                            <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Foto bahan</p>
                            <img src="<?= media_url($order['fabric_photo']) ?>" alt="Foto bahan" class="mt-2 h-40 w-full rounded-xl border border-line object-cover">
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php require base_path('app/Views/partials/chat.php'); ?>

        <?php if ($order['payments']): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Riwayat pembayaran</h2>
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

        <?php if ($order['status'] === 'selesai'): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Ulasan</h2>
                <?php if ($customerReview): ?>
                    <div class="mt-3 rounded-xl border border-line bg-cream/50 p-4">
                        <div class="flex items-center gap-2 text-gold-deep"><?= stars((float) $customerReview['rating'], 'h-5 w-5') ?></div>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/80"><?= nl2br(e($customerReview['comment'])) ?></p>
                        <p class="mt-2 text-[11px] text-muted">Dari pelanggan · <?= e(format_date($customerReview['created_at'], true)) ?></p>
                    </div>
                <?php else: ?>
                    <p class="mt-3 text-[12px] text-muted">Pelanggan belum memberi ulasan.</p>
                <?php endif; ?>

                <div class="mt-4 border-t border-line pt-4">
                    <h3 class="font-sans text-[13.5px] font-semibold text-maroon">Ulasan Anda untuk pelanggan</h3>
                    <?php if ($tailorReview): ?>
                        <div class="mt-3 rounded-xl border border-line bg-cream/50 p-4">
                            <div class="flex items-center gap-2 text-gold-deep"><?= stars((float) $tailorReview['rating'], 'h-5 w-5') ?></div>
                            <p class="mt-2 text-[13px] leading-relaxed text-ink/80"><?= nl2br(e($tailorReview['comment'])) ?></p>
                        </div>
                    <?php else: ?>
                        <form method="post" action="<?= url('/penjahit/pesanan/' . $order['id'] . '/ulasan') ?>" class="mt-3 space-y-3">
                            <?= csrf_field() ?>
                            <select name="rating" class="select" required>
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                            <textarea name="comment" rows="2" maxlength="1000" class="textarea" placeholder="Catatan singkat tentang pelanggan."></textarea>
                            <button type="submit" class="btn btn-sm btn-secondary">Kirim ulasan</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card card-padded" id="garansi">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Garansi revisi</h2>
                <p class="mt-1 text-[12px] text-muted">
                    <?php if ($warrantyActive): ?>
                        Masa revisi aktif. Pelanggan dapat meminta revisi bila hasil jahitan tidak sesuai.
                    <?php else: ?>
                        Masa revisi sudah berakhir.
                    <?php endif; ?>
                </p>
                <?php if ($revision): ?>
                    <div class="mt-4 rounded-xl border border-line bg-cream/50 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="badge <?= $revision['status'] === 'selesai' ? 'badge-success' : 'badge-warning' ?>"><?= e($revision['status']) ?></span>
                            <span class="text-[10.5px] text-muted"><?= e(format_date($revision['created_at'], true)) ?></span>
                        </div>
                        <p class="mt-2 whitespace-pre-line text-[13px] leading-relaxed text-ink/80"><?= e($revision['notes']) ?></p>
                        <?php if (!empty($revision['photo_path'])): ?>
                            <img src="<?= media_url($revision['photo_path']) ?>" alt="Foto revisi" class="mt-3 h-32 w-full rounded-lg border border-line object-cover sm:w-48">
                        <?php endif; ?>
                        <?php if ($revision['status'] !== 'selesai'): ?>
                            <form method="post" action="<?= url('/penjahit/pesanan/' . $order['id'] . '/revisi/' . $revision['id'] . '/selesai') ?>" class="mt-3">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-secondary">Tandai revisi selesai</button>
                            </form>
                        <?php else: ?>
                            <p class="mt-2 text-[11px] text-success">Ditandai selesai <?= e(format_date($revision['resolved_at'], true)) ?></p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p class="mt-3 text-[12px] text-muted">Belum ada permintaan revisi.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($dispute): ?>
            <div class="card card-padded border-danger/30">
                <h2 class="font-display text-[22px] font-semibold text-danger">Sengketa pesanan</h2>
                <p class="mt-2 text-[12px] text-muted">Dibuka oleh <?= e($dispute['opener_name']) ?>. Status <?= e(\App\Support\Status::label('dispute', $dispute['status'])) ?>. Admin akan menangani dari panel admin.</p>
                <p class="mt-3 whitespace-pre-line text-[13px] leading-relaxed text-ink/80"><?= e($dispute['description']) ?></p>
                <?php if ($dispute['status'] === 'selesai'): ?>
                    <div class="mt-3 rounded-lg border border-line bg-surface p-3 text-[12px]">
                        <p class="font-semibold text-maroon">Keputusan admin:</p>
                        <p class="mt-1 text-ink/80"><?= e($dispute['resolution'] ?: '—') ?></p>
                        <?php if ($dispute['refund_amount'] !== null): ?>
                            <p class="mt-1 font-semibold text-danger">Pengembalian <?= format_rupiah((int) $dispute['refund_amount']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card overflow-hidden">
            <div class="h-1.5 bg-maroon"></div>
            <div class="p-5">
                <div class="flex items-center gap-3">
                    <span class="avatar avatar-lg"><?= e(initials($order['customer_name'])) ?></span>
                    <div class="min-w-0">
                        <p class="truncate font-display text-[20px] font-semibold text-maroon"><?= e($order['customer_name']) ?></p>
                        <p class="mt-0.5 text-[11.5px] text-muted"><?= e($order['customer_phone'] ?? '—') ?></p>
                    </div>
                </div>
                <div class="mt-4 space-y-2 border-t border-line pt-4 text-[12.5px]">
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Dibuat</span><span class="text-right text-ink/75"><?= e(format_date($order['created_at'], true)) ?></span></div>
                    <?php if (!empty($order['accepted_at'])): ?><div class="flex items-start justify-between gap-3"><span class="text-muted">Diterima</span><span class="text-right text-ink/75"><?= e(format_date($order['accepted_at'], true)) ?></span></div><?php endif; ?>
                    <?php if (!empty($order['approved_at'])): ?><div class="flex items-start justify-between gap-3"><span class="text-muted">Harga disetujui</span><span class="text-right text-ink/75"><?= e(format_date($order['approved_at'], true)) ?></span></div><?php endif; ?>
                    <?php if (!empty($order['completed_at'])): ?><div class="flex items-start justify-between gap-3"><span class="text-muted">Selesai</span><span class="text-right text-ink/75"><?= e(format_date($order['completed_at'], true)) ?></span></div><?php endif; ?>
                </div>
            </div>
        </div>
        <div class="notice !text-[11.5px]">
            <strong class="text-maroon">Privasi:</strong> jangan meminta alamat lengkap melalui chat. Lokasi pasti hanya dibuka setelah pesanan diterima.
        </div>
    </aside>
</section>
