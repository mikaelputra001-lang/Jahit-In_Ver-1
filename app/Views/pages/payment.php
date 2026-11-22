<?php
$isVisit = !empty($payment['visit_id']);
$backUrl = $isVisit ? '/kunjungan/' . $payment['visit_id'] : '/pesanan/' . $payment['order_id'];
$total = $isVisit && $visit ? \App\Models\HomeVisit::totalAmount($visit) : (int) ($order['agreed_price'] ?? 0);
$paidBefore = $isVisit ? (int) ($visit['paid_total'] ?? 0) : max(0, (int) ($order['paid_total'] ?? 0));
$remainingAfter = max(0, $total - $paidBefore - (int) $payment['amount']);
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6">
        <a href="<?= url($backUrl) ?>" class="inline-flex items-center gap-1.5 text-[12.5px] font-medium text-muted hover:text-maroon">
            <?= icon('arrow-left', 'h-4 w-4') ?> Kembali ke <?= $isVisit ? 'detail kunjungan' : 'detail pesanan' ?>
        </a>
        <div class="mt-3 flex flex-wrap items-center gap-2">
            <h1 class="font-display text-[28px] font-semibold text-maroon">Pembayaran <?= e(payment_type_label($payment['type'])) ?></h1>
            <span class="badge badge-warning"><?= e(status_label($payment['status'], 'payment')) ?></span>
            <span class="badge badge-neutral"><?= icon('lock', 'h-3.5 w-3.5') ?> Gateway simulasi</span>
        </div>
        <p class="mt-1 text-[13px] text-muted">Rilis 1 menggunakan gateway mock. Tidak ada uang nyata yang diproses.</p>
    </div>
</section>

<section class="container-page grid gap-6 py-8 lg:grid-cols-[1fr_360px]">
    <div class="space-y-4">
        <div class="notice notice-danger">
            <strong class="text-maroon">Simulasi pembayaran:</strong> halaman ini tidak terhubung ke penyedia pembayaran. Pilih metode dan tekan tombol simulasi untuk menguji alur. Data pembayaran hanya dicatat di database demo.
        </div>

        <form method="post" action="<?= url('/pembayaran/' . $payment['id'] . '/proses') ?>" class="card card-padded space-y-5" data-payment-form>
            <?= csrf_field() ?>

            <div>
                <p class="label">Metode pembayaran (simulasi)</p>
                <div class="mt-2 grid gap-2.5 sm:grid-cols-3">
                    <?php
                    $methods = [
                        ['value' => 'qris', 'title' => 'QRIS', 'text' => 'Pindai kode QR simulasi', 'icon' => 'sparkle'],
                        ['value' => 'ewallet', 'title' => 'E-wallet', 'text' => 'Dompet digital simulasi', 'icon' => 'wallet'],
                        ['value' => 'va', 'title' => 'Virtual account', 'text' => 'Nomor VA simulasi', 'icon' => 'document'],
                    ];
                    ?>
                    <?php foreach ($methods as $index => $method): ?>
                        <label class="cursor-pointer rounded-xl border border-line bg-surface p-3.5 transition has-[:checked]:border-maroon has-[:checked]:bg-cream" data-method-card>
                            <span class="flex items-start gap-2.5">
                                <input type="radio" name="method" value="<?= $method['value'] ?>" class="mt-0.5 h-4 w-4 accent-maroon" <?= $index === 0 ? 'checked' : '' ?>>
                                <span>
                                    <span class="flex items-center gap-1.5 text-[12.5px] font-semibold text-maroon"><?= icon($method['icon'], 'h-4 w-4') ?> <?= e($method['title']) ?></span>
                                    <span class="mt-0.5 block text-[10.5px] text-muted"><?= e($method['text']) ?></span>
                                </span>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="rounded-xl border border-dashed border-line bg-cream/60 p-5">
                <div class="mx-auto grid max-w-[190px] grid-cols-7 gap-1 rounded-lg bg-surface p-3" aria-hidden="true">
                    <?php for ($i = 0; $i < 49; $i++): ?>
                        <?php $filled = in_array($i % 7, [0, 6], true) || in_array(intdiv($i, 7), [0, 6], true) || ($i % 5 === 0) || in_array($i, [8, 12, 16, 24, 32, 40, 22, 26, 38], true); ?>
                        <span class="aspect-square rounded-[2px] <?= $filled ? 'bg-maroon' : 'bg-cream-deep' ?>"></span>
                    <?php endfor; ?>
                </div>
                <p class="mt-3 text-center text-[11.5px] font-semibold text-maroon">QR simulasi — tidak dapat dipindai untuk pembayaran nyata</p>
                <p class="mt-1 text-center text-[10.5px] text-muted">Referensi: <?= e($payment['provider_ref'] ?: 'MOCK-DEMO') ?></p>
            </div>

            <div class="grid gap-2 sm:grid-cols-2">
                <button type="submit" name="result" value="success" class="btn btn-primary btn-lg"><?= icon('check', 'h-4.5 w-4.5') ?> Simulasikan berhasil</button>
                <button type="submit" name="result" value="fail" class="btn btn-danger btn-lg"><?= icon('x', 'h-4.5 w-4.5') ?> Simulasikan gagal</button>
            </div>
            <p class="text-center text-[10.5px] text-muted">Pembayaran berhasil akan mencatat dana sebagai ditahan platform sampai pesanan selesai. Pembayaran gagal tidak mengubah status pesanan.</p>
        </form>

        <div class="card card-padded">
            <h2 class="font-display text-[20px] font-semibold text-maroon">Yang terjadi setelah pembayaran</h2>
            <ul class="mt-3 space-y-2.5 text-[12.5px] leading-relaxed text-ink/70">
                <li class="flex gap-2.5"><span class="mt-0.5 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span>Status pembayaran berubah menjadi berhasil atau gagal dan tercatat pada riwayat pesanan.</li>
                <li class="flex gap-2.5"><span class="mt-0.5 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span>Pada pembayaran awal atau pelunasan, penjahit menerima notifikasi bahwa pembayaran telah diterima.</li>
                <li class="flex gap-2.5"><span class="mt-0.5 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span>Dana tampil sebagai ditahan. Penjahit belum dapat mencairkan sebelum pesanan selesai sesuai aturan.</li>
                <li class="flex gap-2.5"><span class="mt-0.5 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span>Anda tetap dapat membuka detail pesanan untuk melihat progres dan berdiskusi.</li>
            </ul>
        </div>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card overflow-hidden">
            <div class="h-1.5 bg-maroon"></div>
            <div class="p-5">
                <p class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Ringkasan pembayaran</p>
                <p class="mt-1 font-display text-[21px] font-semibold text-maroon"><?= $isVisit ? 'Kunjungan penjahit' : e($order['service_name'] ?: 'Pesanan jahit') ?></p>
                <p class="mt-0.5 text-[11.5px] text-muted">
                    <?= $isVisit ? e($visit['code']) : e($order['code']) ?>
                    · <?= e($isVisit ? ($visit['business_name'] ?? '') : ($order['business_name'] ?? '')) ?>
                </p>

                <div class="mt-4 space-y-2 border-t border-line pt-4 text-[12.5px]">
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Jenis</span><span class="text-right font-semibold text-maroon"><?= e(payment_type_label($payment['type'])) ?></span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-muted">Jumlah tagihan</span><span class="text-right font-semibold text-maroon"><?= format_rupiah((int) $payment['amount']) ?></span></div>
                    <?php if ($isVisit && $visit): ?>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Biaya kunjungan</span><span class="text-right text-ink"><?= format_rupiah((int) $visit['visit_fee']) ?></span></div>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Biaya layanan</span><span class="text-right text-ink"><?= format_rupiah((int) ($visit['final_service_fee'] ?? 0)) ?></span></div>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Jadwal</span><span class="text-right text-ink"><?= e(format_date($visit['schedule_at'], true)) ?></span></div>
                    <?php else: ?>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Harga disepakati</span><span class="text-right text-ink"><?= format_rupiah((int) ($order['agreed_price'] ?? 0)) ?></span></div>
                        <div class="flex items-start justify-between gap-3"><span class="text-muted">Sudah dibayar</span><span class="text-right text-ink"><?= format_rupiah($paidBefore) ?></span></div>
                    <?php endif; ?>
                    <div class="flex items-start justify-between gap-3 border-t border-line pt-2.5"><span class="font-semibold text-maroon">Sisa setelah ini</span><span class="text-right font-display text-[18px] font-semibold text-maroon"><?= format_rupiah($remainingAfter) ?></span></div>
                </div>

                <p class="mt-4 rounded-lg bg-cream px-3 py-2 text-[10.5px] leading-relaxed text-muted">
                    Pembayaran simulasi tidak mengubah saldo atau metode pembayaran asli Anda.
                </p>
            </div>
        </div>

        <div class="card card-padded">
            <p class="flex items-center gap-1.5 text-[12px] font-semibold text-maroon"><?= icon('shield', 'h-4 w-4 text-gold-deep') ?> Perlindungan dana</p>
            <p class="mt-1.5 text-[11.5px] leading-relaxed text-muted">Dana ditahan platform setelah pembayaran berhasil. Jika terjadi masalah, riwayat pembayaran dan diskusi dapat ditinjau admin melalui sengketa.</p>
        </div>
    </aside>
</section>
