<?php
$current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$items = [
    ['href' => '/pesanan', 'label' => 'Pesanan', 'icon' => 'orders'],
    ['href' => '/permintaan', 'label' => 'Permintaan', 'icon' => 'request'],
    ['href' => '/kunjungan', 'label' => 'Kunjungan', 'icon' => 'visit'],
    ['href' => '/ukuran', 'label' => 'Ukuran badan', 'icon' => 'ruler'],
    ['href' => '/akun', 'label' => 'Akun', 'icon' => 'user'],
];
?>
<nav class="scroll-x -mx-1 flex gap-1.5 pb-1" aria-label="Navigasi akun pelanggan">
    <?php foreach ($items as $item): ?>
        <?php $active = $item['href'] === '/akun' ? $current === '/akun' : str_starts_with($current, $item['href']); ?>
        <a href="<?= url($item['href']) ?>" class="chip whitespace-nowrap <?= $active ? 'chip-active' : '' ?>">
            <?= icon($item['icon'], 'h-3.5 w-3.5') ?> <?= e($item['label']) ?>
        </a>
    <?php endforeach; ?>
</nav>
