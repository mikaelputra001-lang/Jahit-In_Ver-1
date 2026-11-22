<?php
$meId = (int) $order['customer_id'];
$paid = (int) ($order['paid_total'] ?? 0);
$agreed = (int) ($order['agreed_price'] ?? 0);
$revision = $order['revision'] ?? null;
$openRevision = $revision && in_array($revision['status'], ['diminta', 'dikerjakan'], true);
$review = $order['customer_review'] ?? null;
$dispute = $order['dispute'] ?? null;
$progress = $order['progress'] ?? [];
$measurements = $order['measurements'] ?? [];
$depositAmount = (int) ($order['deposit_amount'] ?? 0);
$remaining = $remaining ?? 0;
$depositRemaining = $depositRemaining ?? max(0, $depositAmount - $paid);
$warrantyDays = setting_int('revision_days', config('fees.revision_days', 7));
$warrantyEnds = !empty($order['completed_at']) ? date('Y-m-d', strtotime((string) $order['completed_at'] . ' +' . $warrantyDays . ' days')) : null;
$reasons = ['Ukuran tidak sesuai', 'Hasil jahitan tidak rapi', 'Bahan rusak atau hilang', 'Keterlambatan pengerjaan', 'Lainnya'];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/pesanan') ?>" class="hover:text-maroon">Pesanan saya</a>
            <span>/</span>
            <span class="text-maroon"><?= e($order['code']) ?></span>
        </nav>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="eyebrow">Detail pesanan</p>
                <h1 class="display-page mt-2"><?= e($order['business_name']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">
                    <?= e($order['service_name'] ?: 'Permintaan jahit') ?> · <?= e(\App\Support\Status::serviceCategory($order['category'])) ?> · kode <?= e($order['code']) ?>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <?= status_badge($order['status'], 'order') ?>
                <?php if ($dispute): ?>
                    <span class="badge badge-danger"><?= icon('flag', 'h-3.5 w-3.5') ?> Sengketa <?= e(\App\Support\Status::label('dispute', $dispute['status'])) ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_360px]">
    <div class="space-y-5">
        <?php if ($canApprove): ?>
            <div class="card overflow-hidden border-gold/40">
                <div class="border-l-4 border-gold bg-gold/10 px-5 py-4">
                    <h2 class="font-display text-[20px] font-semibold text-maroon">Harga final menunggu persetujuan Anda</h2>
                    <p class="mt-1 text-[12.5px] leading-relaxed text-ink/75">Tinjau nominal, estimasi waktu, dan catatan penjahit sebelum melanjutkan pembayaran.</p>
                </div>
                <div class="grid gap-4 px-5 py-5 sm:grid-cols-3">
                    <div class="stat-card">
                        <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Harga final</p>
                        <p class="price mt-1"><?= format_rupiah((int) $order['proposed_price']) ?></p>
                    </div>
                    <div class="stat-card">
                        <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Estimasi</p>
                        <p class="price mt-1"><?= (int) $order['proposed_days'] ?> hari</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pembayaran awal</p>
                        <p class="price mt-1"><?= format_rupiah(\App\Services\OrderPolicy::depositAmount((int) $order['proposed_price'], (string) $order['category'])) ?></p>
                    </div>
                </div>
                <?php if (!empty($order['proposed_note'])): ?>
                    <div class="mx-5 mb-5 rounded-xl border border-line bg-surface px-4 py-3 text-[12.5px] leading-relaxed text-ink/75">
                        <span class="font-semibold text-maroon">Catatan penjahit:</span> <?= nl2br(e($order['proposed_note'])) ?>
                    </div>
                <?php endif; ?>
                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-line px-5 py-4">
                    <form method="post" action="<?= url('/pesanan/' . $order['id'] . '/batal') ?>" data-confirm="Batalkan pesanan ini? Dana belum dibayarkan, jadi tidak ada pengembalian.">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">Tolak dan batalkan</button>
                    </form>
                    <form method="post" action="<?= url('/pesanan/' . $order['id'] . '/setujui') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary">Setujui harga dan lanjut bayar <?= icon('arrow-right', 'h-4 w-4') ?></button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($order['status'] === 'menunggu_dp' || $order['status'] === 'dikerjakan' || $order['status'] === 'siap' || $order['status'] === 'selesai' || $order['status'] === 'sengketa'): ?>
            <div class="card card-padded">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Ringkasan harga dan pembayaran</h2>
                        <p class="mt-1 text-[12px] text-muted">Dana yang sudah dibayar ditahan platform sampai pesanan selesai.</p>
                    </div>
                    <?= status_badge($order['status'], 'order') ?>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="stat-card">
                        <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Harga final</p>
                        <p class="price mt-1"><?= format_rupiah($agreed) ?></p>
                    </div>
                    <div class="stat-card">
                        <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sudah dibayar</p>
                        <p class="price mt-1"><?= format_rupiah($paid) ?></p>
                    </div>
                    <div class="stat-card">
                        <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Pembayaran awal</p>
                        <p class="price mt-1"><?= format_rupiah($depositAmount) ?></p>
                    </div>
                    <div class="stat-card">
                        <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sisa pelunasan</p>
                        <p class="price mt-1 <?= $remaining > 0 ? 'text-danger' : 'text-success' ?>"><?= format_rupiah($remaining) ?></p>
                    </div>
                </div>

                <?php if ($canPayDeposit): ?>
                    <div class="mt-5 rounded-xl border border-info/20 bg-info/5 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-[13px] font-semibold text-maroon">Pembayaran awal belum dilakukan</p>
                                <p class="mt-0.5 text-[12px] text-muted">Bayar <?= format_rupiah($depositRemaining) ?> agar penjahit mulai mengerjakan. Mock gateway dulu, Midtrans dapat menggantikan nanti.</p>
                            </div>
                            <?php if ($pendingPayment): ?>
                                <a href="<?= url('/pembayaran/' . $pendingPayment['id']) ?>" class="btn btn-primary">Lanjutkan pembayaran <?= icon('arrow-right', 'h-4 w-4') ?></a>
                            <?php else: ?>
                                <a href="<?= url('/pesanan/' . $order['id'] . '/bayar/dp') ?>" class="btn btn-primary">Bayar awal <?= icon('arrow-right', 'h-4 w-4') ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($canPayFinal): ?>
                    <div class="mt-5 rounded-xl border border-gold/30 bg-gold/10 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-[13px] font-semibold text-maroon">Pesanan siap diambil, pelunasan tersedia</p>
                                <p class="mt-0.5 text-[12px] text-muted">Lunasi <?= format_rupiah($remaining) ?> agar pesanan selesai dan dana penjahit dicairkan.</p>
                            </div>
                            <?php if ($pendingPayment): ?>
                                <a href="<?= url('/pembayaran/' . $pendingPayment['id']) ?>" class="btn btn-primary">Lanjutkan pelunasan <?= icon('arrow-right', 'h-4 w-4') ?></a>
                            <?php else: ?>
                                <a href="<?= url('/pesanan/' . $order['id'] . '/bayar/pelunasan') ?>" class="btn btn-primary">Lunasi pesanan <?= icon('arrow-right', 'h-4 w-4') ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($canConfirmComplete): ?>
                    <div class="mt-5 rounded-xl border border-success/20 bg-success/5 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-[13px] font-semibold text-maroon">Pesanan sudah lunas dan siap</p>
                                <p class="mt-0.5 text-[12px] text-muted">Konfirmasi selesai untuk memulai masa revisi <?= $warrantyDays ?> hari.</p>
                            </div>
                            <form method="post" action="<?= url('/pesanan/' . $order['id'] . '/selesai') ?>" data-confirm="Konfirmasi pesanan selesai? Dana penjahit akan dicairkan.">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-primary">Konfirmasi selesai <?= icon('check', 'h-4 w-4') ?></button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($order['status'] === 'menunggu_konfirmasi' && !$canApprove): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Menunggu konfirmasi penjahit</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-muted">Penjahit sedang meninjau kebutuhan Anda. Harga final akan muncul di halaman ini setelah diajukan. Anda dapat membatalkan pesanan selama belum dibayar.</p>
                <?php if ($canCancel): ?>
                    <form method="post" action="<?= url('/pesanan/' . $order['id'] . '/batal') ?>" class="mt-4" data-confirm="Batalkan pesanan ini?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">Batalkan pesanan</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($order['status'] === 'ditolak'): ?>
            <div class="card card-padded border-danger/30">
                <h2 class="font-display text-[22px] font-semibold text-danger">Pesanan ditolak penjahit</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-muted"><?= e($order['rejection_reason'] ?: 'Penjahit tidak dapat menerima pesanan ini.') ?></p>
            </div>
        <?php endif; ?>

        <?php if ($order['status'] === 'dibatalkan'): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-muted">Pesanan dibatalkan</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-muted">Pesanan ini dibatalkan sebelum pembayaran.</p>
            </div>
        <?php endif; ?>

        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Rincian kebutuhan</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Layanan</dt>
                    <dd class="mt-1 text-[13px] font-semibold text-maroon"><?= e($order['service_name'] ?: 'Permintaan jahit') ?></dd>
                </div>
                <div>
                    <dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Kategori</dt>
                    <dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::serviceCategory($order['category'])) ?></dd>
                </div>
                <div>
                    <dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Sumber bahan</dt>
                    <dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::fabricSource($order['fabric_source'])) ?></dd>
                </div>
                <div>
                    <dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Lingkup pekerjaan</dt>
                    <dd class="mt-1 text-[13px] text-ink/80"><?= e(\App\Support\Status::workScope($order['work_scope'])) ?></dd>
                </div>
                <?php if (!empty($order['proposed_days']) && $order['status'] !== 'menunggu_konfirmasi'): ?>
                    <div>
                        <dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Estimasi pengerjaan</dt>
                        <dd class="mt-1 text-[13px] text-ink/80"><?= (int) $order['proposed_days'] ?> hari kerja</dd>
                    </div>
                <?php endif; ?>
                <?php if (!empty($order['due_date'])): ?>
                    <div>
                        <dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Tenggat</dt>
                        <dd class="mt-1 text-[13px] text-ink/80"><?= e(format_date($order['due_date'])) ?></dd>
                    </div>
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
                            <img src="<?= media_url($order['reference_image']) ?>" alt="Foto referensi model" class="mt-2 h-40 w-full rounded-xl border border-line object-cover">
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

        <?php if ($measurements): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Ukuran yang tersimpan pada pesanan</h2>
                <p class="mt-1 text-[12px] text-muted">Salinan ukuran saat pesanan dibuat. Perubahan ukuran badan Anda tidak memengaruhi pesanan ini.</p>
                <div class="mt-4 grid grid-cols-2 gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-3">
                    <?php foreach (['chest' => 'Dada', 'waist' => 'Pinggang', 'hips' => 'Pinggul', 'shoulder' => 'Bahu', 'sleeve_length' => 'Lengan', 'garment_length' => 'Panjang'] as $field => $label): ?>
                        <?php if (isset($measurements[$field]) && $measurements[$field] !== null && $measurements[$field] !== ''): ?>
                            <div class="bg-surface px-3 py-3">
                                <p class="text-[10px] font-semibold uppercase tracking-wide text-muted"><?= e($label) ?></p>
                                <p class="mt-1 text-[14px] font-semibold text-maroon"><?= e(rtrim(rtrim(number_format((float) $measurements[$field], 1, ',', '.'), '0'), ',')) ?> cm</p>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php if (!empty($measurements['notes'])): ?>
                    <p class="mt-3 text-[12px] leading-relaxed text-muted"><span class="font-semibold text-maroon">Catatan ukuran:</span> <?= e($measurements['notes']) ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (in_array($order['status'], ['dikerjakan', 'siap', 'selesai', 'sengketa'], true)): ?>
            <div class="card card-padded">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Progres jahitan</h2>
                        <p class="mt-1 text-[12px] text-muted">Tahap jahitan diperbarui oleh penjahit dan disertai catatan atau foto.</p>
                    </div>
                    <span class="badge badge-maroon"><?= e(\App\Support\Status::label('progress', $order['latest_stage'] ?: 'diukur')) ?></span>
                </div>
                <div class="mt-4">
                    <?php require base_path('app/Views/partials/progress.php'); ?>
                </div>
                <?php if ($progress): ?>
                    <div class="mt-5 space-y-3">
                        <?php foreach ($progress as $entry): ?>
                            <article class="timeline-step">
                                <span class="timeline-dot <?= $entry['stage'] === $order['latest_stage'] ? 'timeline-dot-current' : 'timeline-dot-done' ?>"><?= icon('check', 'h-3 w-3') ?></span>
                                <div class="rounded-xl border border-line bg-surface px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <h3 class="font-sans text-[13.5px] font-semibold text-maroon"><?= e(\App\Support\Status::label('progress', $entry['stage'])) ?></h3>
                                        <span class="text-[10.5px] text-muted"><?= e(format_date($entry['created_at'], true)) ?></span>
                                    </div>
                                    <p class="mt-1.5 whitespace-pre-line text-[12px] leading-relaxed text-ink/75"><?= e($entry['notes']) ?></p>
                                    <?php if (!empty($entry['photo_path'])): ?>
                                        <img src="<?= media_url($entry['photo_path']) ?>" alt="Foto progres" class="mt-3 h-32 w-full rounded-lg border border-line object-cover sm:w-48">
                                    <?php endif; ?>
                                    <p class="mt-2 text-[10px] text-muted">Diperbarui oleh <?= e($entry['creator_name']) ?></p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php require base_path('app/Views/partials/chat.php'); ?>

        <?php if ($order['payments']): ?>
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Riwayat pembayaran</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr><th>Kode</th><th>Jenis</th><th>Metode</th><th>Status</th><th class="text-right">Nominal</th><th>Waktu</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['payments'] as $payment): ?>
                                <tr>
                                    <td class="text-[12px] font-semibold text-maroon"><?= e($payment['provider_ref'] ?: '#' . $payment['id']) ?></td>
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
            <div class="card card-padded" id="ulasan">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Ulasan</h2>
                <?php if ($review): ?>
                    <div class="mt-4 rounded-xl border border-line bg-cream/50 p-4">
                        <div class="flex items-center gap-2 text-gold-deep"><?= stars((float) $review['rating'], 'h-5 w-5') ?></div>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/80"><?= nl2br(e($review['comment'])) ?></p>
                        <p class="mt-2 text-[11px] text-muted">Dikirim <?= e(format_date($review['created_at'], true)) ?></p>
                    </div>
                <?php elseif ($canReview): ?>
                    <form method="post" action="<?= url('/pesanan/' . $order['id'] . '/ulasan') ?>" enctype="multipart/form-data" class="mt-4 space-y-4">
                        <?= csrf_field() ?>
                        <div>
                            <span class="label">Rating</span>
                            <select name="rating" class="select" required>
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?> — <?= $i === 5 ? 'Sangat puas' : ($i === 4 ? 'Puas' : ($i === 3 ? 'Cukup' : ($i === 2 ? 'Kurang' : 'Buruk'))) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label class="label" for="comment">Komentar</label>
                            <textarea id="comment" name="comment" rows="3" maxlength="1000" class="textarea" placeholder="Ceritakan pengalaman Anda dengan hasil jahitan."></textarea>
                        </div>
                        <div>
                            <label class="label" for="photo">Foto hasil <span class="font-normal text-muted">(opsional)</span></label>
                            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="input !py-2.5" data-preview="#review-preview">
                            <div id="review-preview"></div>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim ulasan</button>
                    </form>
                <?php else: ?>
                    <p class="mt-3 text-[13px] text-muted">Ulasan belum tersedia untuk pesanan ini.</p>
                <?php endif; ?>
            </div>

            <div class="card card-padded" id="garansi">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Garansi revisi <?= $warrantyDays ?> hari</h2>
                <p class="mt-1 text-[12px] text-muted">
                    <?php if ($warrantyActive): ?>
                        Masa revisi aktif sampai <?= e(format_date($warrantyEnds)) ?>. Laporkan bagian yang perlu diperbaiki bila hasil jahitan tidak sesuai.
                    <?php else: ?>
                        Masa revisi sudah berakhir pada <?= e(format_date($warrantyEnds)) ?>.
                    <?php endif; ?>
                </p>
                <?php if ($revision): ?>
                    <div class="mt-4 rounded-xl border border-line bg-cream/50 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="badge <?= $revision['status'] === 'selesai' ? 'badge-success' : 'badge-warning' ?>"><?= e(\App\Support\Status::label('quote', $revision['status'] === 'selesai' ? 'dipilih' : 'diajukan')) ?></span>
                            <span class="text-[10.5px] text-muted"><?= e(format_date($revision['created_at'], true)) ?></span>
                        </div>
                        <p class="mt-2 whitespace-pre-line text-[13px] leading-relaxed text-ink/80"><?= e($revision['notes']) ?></p>
                        <?php if (!empty($revision['photo_path'])): ?>
                            <img src="<?= media_url($revision['photo_path']) ?>" alt="Foto revisi" class="mt-3 h-32 w-full rounded-lg border border-line object-cover sm:w-48">
                        <?php endif; ?>
                        <?php if ($revision['status'] === 'selesai' && !empty($revision['resolved_at'])): ?>
                            <p class="mt-2 text-[11px] text-success">Ditandai selesai <?= e(format_date($revision['resolved_at'], true)) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($warrantyActive && !$openRevision): ?>
                    <form method="post" action="<?= url('/pesanan/' . $order['id'] . '/revisi') ?>" enctype="multipart/form-data" class="mt-4 space-y-3">
                        <?= csrf_field() ?>
                        <label class="label" for="revision-notes">Bagian yang perlu direvisi</label>
                        <textarea id="revision-notes" name="notes" rows="3" maxlength="1000" class="textarea" required placeholder="Contoh: bahu kiri terasa lebih sempit 1 cm."></textarea>
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="input !py-2.5" data-preview="#revision-preview">
                        <div id="revision-preview"></div>
                        <button type="submit" class="btn btn-secondary btn-sm">Kirim permintaan revisi</button>
                    </form>
                <?php elseif ($openRevision): ?>
                    <p class="mt-3 text-[12px] text-muted">Permintaan revisi Anda sedang diproses penjahit.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (in_array($order['status'], ['dikerjakan', 'siap', 'selesai', 'sengketa'], true)): ?>
            <div class="card card-padded" id="sengketa">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Lapor masalah / sengketa</h2>
                <p class="mt-1 text-[12px] text-muted">Admin akan meninjau bukti dan memberi keputusan: pengembalian dana atau lanjutkan pesanan.</p>
                <?php if ($dispute): ?>
                    <div class="mt-4 rounded-xl border border-danger/20 bg-danger/5 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-semibold text-maroon"><?= e($dispute['reason']) ?></span>
                            <?= status_badge($dispute['status'], 'dispute') ?>
                        </div>
                        <p class="mt-2 whitespace-pre-line text-[12.5px] leading-relaxed text-ink/75"><?= e($dispute['description']) ?></p>
                        <?php if (!empty($dispute['evidence_path'])): ?>
                            <img src="<?= media_url($dispute['evidence_path']) ?>" alt="Bukti sengketa" class="mt-3 h-32 w-full rounded-lg border border-line object-cover sm:w-48">
                        <?php endif; ?>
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
                <?php else: ?>
                    <form method="post" action="<?= url('/pesanan/' . $order['id'] . '/sengketa') ?>" enctype="multipart/form-data" class="mt-4 space-y-3">
                        <?= csrf_field() ?>
                        <div>
                            <label class="label" for="reason">Alasan</label>
                            <select id="reason" name="reason" class="select" required>
                                <?php foreach ($reasons as $reason): ?>
                                    <option value="<?= e($reason) ?>"><?= e($reason) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="label" for="description">Kronologi</label>
                            <textarea id="description" name="description" rows="4" maxlength="2000" class="textarea" required placeholder="Jelaskan kronologi, komunikasi yang sudah dilakukan, dan hasil yang diharapkan."></textarea>
                        </div>
                        <div>
                            <label class="label" for="evidence">Bukti foto <span class="font-normal text-muted">(opsional)</span></label>
                            <input id="evidence" name="evidence" type="file" accept="image/jpeg,image/png,image/webp" class="input !py-2.5" data-preview="#dispute-preview">
                            <div id="dispute-preview"></div>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm">Kirim laporan sengketa</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card overflow-hidden">
            <div class="h-1.5 bg-maroon"></div>
            <div class="p-5">
                <div class="flex items-center gap-3">
                    <span class="avatar avatar-lg"><?= e(initials($order['business_name'])) ?></span>
                    <div class="min-w-0">
                        <p class="truncate font-display text-[20px] font-semibold text-maroon"><?= e($order['business_name']) ?></p>
                        <p class="mt-0.5 text-[11.5px] text-muted"><?= e($order['tailor_city'] ?? $order['city'] ?? '') ?></p>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-[12px]">
                    <span class="flex text-gold-deep"><?= stars((float) ($order['rating'] ?? 0), 'h-4 w-4') ?></span>
                    <span class="font-semibold text-maroon"><?= number_format((float) ($order['rating'] ?? 0), 1, ',', '.') ?></span>
                </div>
                <div class="mt-4 space-y-2 border-t border-line pt-4 text-[12.5px]">
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Pelanggan</span><span class="text-right font-semibold text-maroon"><?= e($order['customer_name']) ?></span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Kontak penjahit</span><span class="text-right text-ink/75"><?= e($order['tailor_phone'] ?? '—') ?></span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Dibuat</span><span class="text-right text-ink/75"><?= e(format_date($order['created_at'], true)) ?></span></div>
                    <?php if (!empty($order['accepted_at'])): ?>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Diterima</span><span class="text-right text-ink/75"><?= e(format_date($order['accepted_at'], true)) ?></span></div>
                    <?php endif; ?>
                    <?php if (!empty($order['approved_at'])): ?>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Harga disetujui</span><span class="text-right text-ink/75"><?= e(format_date($order['approved_at'], true)) ?></span></div>
                    <?php endif; ?>
                    <?php if (!empty($order['completed_at'])): ?>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Selesai</span><span class="text-right text-ink/75"><?= e(format_date($order['completed_at'], true)) ?></span></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($canCancel): ?>
            <form method="post" action="<?= url('/pesanan/' . $order['id'] . '/batal') ?>" data-confirm="Batalkan pesanan ini?">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-block btn-sm">Batalkan pesanan</button>
            </form>
        <?php endif; ?>

        <div class="notice !text-[11.5px]">
            <strong class="text-maroon">Privasi:</strong> alamat lengkap Anda hanya dibagikan kepada penjahit setelah pesanan diterima. Diskusi pesanan tidak menampilkan alamat.
        </div>
    </aside>
</section>


