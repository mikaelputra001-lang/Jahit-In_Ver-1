<?php
$tabs = [
    '' => 'Semua',
    'aktif' => 'Aktif',
    'menunggu_konfirmasi' => 'Menunggu konfirmasi',
    'menunggu_persetujuan' => 'Persetujuan harga',
    'menunggu_dp' => 'Menunggu pembayaran',
    'dikerjakan' => 'Dikerjakan',
    'siap' => 'Siap',
    'selesai' => 'Selesai',
    'sengketa' => 'Sengketa',
    'dibatalkan' => 'Dibatalkan',
];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-7 lg:py-9">
        <p class="eyebrow">Akun pelanggan</p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="display-page">Pesanan saya</h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Pantau harga final, pembayaran, progres jahitan, dan masa revisi. Semua pesanan berikut adalah data demo.</p>
            </div>
            <a href="<?= url('/cari') ?>" class="btn btn-primary"><?= icon('search', 'h-4 w-4') ?> Cari penjahit</a>
        </div>
        <div class="mt-5"><?php require base_path('app/Views/partials/customer-nav.php'); ?></div>
    </div>
</section>

<section class="container-page py-7">
    <div class="scroll-x -mx-1 flex gap-1.5 pb-1">
        <?php foreach ($tabs as $value => $label): ?>
            <?php $active = $filter === $value; ?>
            <a href="<?= url('/pesanan' . ($value !== '' ? '?status=' . $value : '')) ?>" class="chip whitespace-nowrap <?= $active ? 'chip-active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>

    <div class="mt-5">
        <?php if (!$orders): ?>
            <div class="empty-state">
                <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('orders', 'h-6 w-6') ?></span>
                <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Belum ada pesanan pada filter ini</h2>
                <p class="mt-2 max-w-md text-[13px] text-muted">Mulai dengan memilih layanan penjahit, atau buat permintaan jahit agar penjahit di sekitar dapat mengirim penawaran.</p>
                <div class="mt-5 flex flex-wrap justify-center gap-2">
                    <a href="<?= url('/cari') ?>" class="btn btn-primary">Cari penjahit</a>
                    <a href="<?= url('/permintaan/baru') ?>" class="btn btn-outline">Buat permintaan</a>
                </div>
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($orders as $order): ?>
                    <?php
                    $paid = (int) ($order['paid_total'] ?? 0);
                    $agreed = (int) ($order['agreed_price'] ?? 0);
                    $remaining = max(0, $agreed - $paid);
                    $active = in_array($order['status'], ['menunggu_konfirmasi', 'menunggu_persetujuan', 'menunggu_dp', 'dikerjakan', 'siap'], true);
                    ?>
                    <article class="card overflow-hidden">
                        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="<?= url('/pesanan/' . $order['id']) ?>" class="font-sans text-[15px] font-semibold text-maroon hover:underline"><?= e($order['business_name']) ?></a>
                                    <?= status_badge($order['status'], 'order') ?>
                                    <?php if ($order['status'] === 'sengketa'): ?>
                                        <span class="badge badge-danger"><?= icon('flag', 'h-3.5 w-3.5') ?> Ditinjau admin</span>
                                    <?php endif; ?>
                                </div>
                                <p class="mt-1 text-[12px] text-muted">
                                    <?= e($order['code']) ?> · <?= e($order['service_name'] ?: 'Permintaan jahit') ?> · <?= e(\App\Support\Status::serviceCategory($order['category'])) ?>
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10.5px] uppercase tracking-wide text-muted">Dibuat</p>
                                <p class="text-[12px] font-semibold text-maroon"><?= e(format_date($order['created_at'])) ?></p>
                            </div>
                        </div>

                        <div class="grid gap-4 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center">
                            <div class="min-w-0">
                                <?php if ($order['status'] === 'menunggu_persetujuan' && !empty($order['proposed_price'])): ?>
                                    <div class="notice !py-2.5 !text-[12px]">
                                        <strong class="text-maroon">Harga final diajukan:</strong> <?= format_rupiah((int) $order['proposed_price']) ?> · estimasi <?= (int) $order['proposed_days'] ?> hari. Tinjau lalu setujui.
                                    </div>
                                <?php elseif ($agreed > 0): ?>
                                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-[12px]">
                                        <span class="text-muted">Harga final <span class="font-semibold text-maroon"><?= format_rupiah($agreed) ?></span></span>
                                        <span class="text-muted">Dibayar <span class="font-semibold text-maroon"><?= format_rupiah($paid) ?></span></span>
                                        <?php if ($remaining > 0): ?>
                                            <span class="text-muted">Sisa <span class="font-semibold text-danger"><?= format_rupiah($remaining) ?></span></span>
                                        <?php else: ?>
                                            <span class="badge badge-success">Lunas</span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-[12px] text-muted">Penjahit sedang meninjau kebutuhan. Harga final belum ditetapkan.</p>
                                <?php endif; ?>

                                <?php if ($active): ?>
                                    <div class="mt-3 max-w-md">
                                        <?php require base_path('app/Views/partials/progress.php'); ?>
                                    </div>
                                <?php elseif ($order['status'] === 'selesai'): ?>
                                    <p class="mt-2 inline-flex items-center gap-1.5 text-[11.5px] text-success"><?= icon('check', 'h-3.5 w-3.5') ?> Selesai <?= e(format_date($order['completed_at'])) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 sm:flex-col sm:items-stretch">
                                <a href="<?= url('/pesanan/' . $order['id']) ?>" class="btn btn-sm btn-secondary">Lihat detail</a>
                                <?php if ($order['status'] === 'menunggu_persetujuan'): ?>
                                    <a href="<?= url('/pesanan/' . $order['id']) ?>" class="btn btn-sm btn-outline">Tinjau harga</a>
                                <?php elseif ($order['status'] === 'menunggu_dp'): ?>
                                    <a href="<?= url('/pesanan/' . $order['id'] . '/bayar/dp') ?>" class="btn btn-sm btn-primary">Bayar awal</a>
                                <?php elseif ($order['status'] === 'siap' && $remaining > 0): ?>
                                    <a href="<?= url('/pesanan/' . $order['id'] . '/bayar/pelunasan') ?>" class="btn btn-sm btn-primary">Lunasi</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="mt-5 text-center text-[11px] text-muted">Data pesanan, harga, dan progres pada halaman ini adalah data demo Rilis 1.</p>
        <?php endif; ?>
    </div>
</section>
