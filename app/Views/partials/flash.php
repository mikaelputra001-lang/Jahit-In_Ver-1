<?php
$flashTypes = ['success', 'error', 'info'];
$messages = [];
foreach ($flashTypes as $type) {
    $message = \App\Core\Session::pullFlash($type);
    if ($message) {
        $messages[] = ['type' => $type, 'message' => (string) $message];
    }
}
if (!$messages) {
    return;
}
?>
<div class="pointer-events-none fixed inset-x-4 top-20 z-[60] flex flex-col items-end gap-2 sm:left-auto sm:right-5 sm:w-[360px]">
    <?php foreach ($messages as $item): ?>
        <?php
        $tone = $item['type'] === 'success' ? 'toast-success' : ($item['type'] === 'error' ? 'toast-error' : 'toast-info');
        $iconName = $item['type'] === 'success' ? 'check' : ($item['type'] === 'error' ? 'alert' : 'info');
        ?>
        <div class="toast <?= $tone ?> pointer-events-auto flex w-full items-start gap-3" data-toast role="status">
            <span class="mt-0.5 <?= $item['type'] === 'error' ? 'text-danger' : ($item['type'] === 'success' ? 'text-success' : 'text-info') ?>">
                <?= icon($iconName, 'h-5 w-5') ?>
            </span>
            <p class="flex-1 text-sm leading-relaxed text-ink"><?= e($item['message']) ?></p>
            <button type="button" class="rounded p-1 text-muted hover:bg-cream hover:text-maroon" data-dismiss aria-label="Tutup notifikasi">
                <?= icon('x', 'h-4 w-4') ?>
            </button>
        </div>
    <?php endforeach; ?>
</div>
