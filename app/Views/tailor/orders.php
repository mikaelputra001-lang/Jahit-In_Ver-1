<?php
$tabs = [
    '' => 'Semua',
    'menunggu_konfirmasi' => 'Menunggu konfirmasi',
    'menunggu_persetujuan' => 'Persetujuan harga',
    'menunggu_dp' => 'Menunggu bayar',
    'dikerjakan' => 'Dikerjakan',
    'siap' => 'Siap',
    'selesai' => 'Selesai',
    'sengketa' => 'Sengketa',
    'ditolak' => 'Ditolak',
    'dibatalkan' => 'Dibatalkan',
];
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel penjahit</p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="display-page">Pesanan masuk</h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Kelola konfirmasi, harga final, progres, dan penyelesaian pesanan. Semua data adalah data demo.</p>
            </div>
            <a href="<?= url('/penjahit/dashboard') ?>" class="btn btn-sm btn-outline"><?= icon('arrow-left', 'h-4 w-4') ?> Dasbor</a>
        </div>
    </div>
</section>

<section class="container-page py-7">
    <div class="scroll-x -mx-1 flex gap-1.5 pb-1">
        <?php foreach ($tabs as $value => $label): ?>
            <a href="<?= url('/penjahit/pesanan' . ($value !== '' ? '?status=' . $value : '')) ?>" class="chip whitespace-nowrap <?= $filter === $value ? 'chip-active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (!$orders): ?>
        <div class="empty-state mt-5">
            <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('orders', 'h-6 w-6') ?></span>
            <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Tidak ada pesanan pada filter ini</h2>
            <p class="mt-2 max-w-md text-[13px] text-muted">Pesanan baru akan muncul di sini setelah pelanggan memesan layanan Anda.</p>
        </div>
    <?php else: ?>
        <div class="mt-5 space-y-3">
            <?php foreach ($orders as $order): ?>
                <?php $paid = (int) ($order['paid_total'] ?? 0); ?>
                <article class="card overflow-hidden">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="<?= url('/penjahit/pesanan/' . $order['id']) ?>" class="font-sans text-[15px] font-semibold text-maroon hover:underline"><?= e($order['customer_name']) ?></a>
                                <?= status_badge($order['status'], 'order') ?>
                            </div>
                            <p class="mt-1 text-[12px] text-muted"><?= e($order['code']) ?> · <?= e($order['service_name'] ?: 'Permintaan jahit') ?> · <?= e(\App\Support\Status::serviceCategory($order['category'])) ?></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10.5px] uppercase tracking-wide text-muted">Dibayar</p>
                            <p class="text-[13px] font-semibold text-maroon"><?= format_rupiah($paid) ?></p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3">
                        <p class="text-[11.5px] text-muted">Dibuat <?= e(format_date($order['created_at'])) ?> · diperbarui <?= e(format_date($order['updated_at'])) ?></p>
                        <a href="<?= url('/penjahit/pesanan/' . $order['id']) ?>" class="btn btn-sm btn-secondary">Kelola pesanan</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
