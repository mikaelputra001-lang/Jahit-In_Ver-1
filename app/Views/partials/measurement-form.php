<?php
$measurement = $measurement ?? null;
$submitLabel = $submitLabel ?? 'Simpan ukuran';
$value = static fn(string $field): string => isset($measurement[$field]) && $measurement[$field] !== null ? (string) $measurement[$field] : '';
$fields = [
    'chest' => 'Lingkar dada',
    'waist' => 'Lingkar pinggang',
    'hips' => 'Lingkar pinggul',
    'shoulder' => 'Lebar bahu',
    'sleeve_length' => 'Panjang lengan',
    'garment_length' => 'Panjang pakaian',
];
?>
<form method="post" action="<?= url($action) ?>" class="space-y-4">
    <?= csrf_field() ?>
    <div class="grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label class="label" for="label-<?= e($measurement['id'] ?? 'baru') ?>">Label ukuran</label>
            <input id="label-<?= e($measurement['id'] ?? 'baru') ?>" name="label" type="text" value="<?= e($value('label')) ?>" class="input" placeholder="Contoh: Kemeja kerja, Gamis acara" maxlength="80" required>
        </div>
        <?php foreach ($fields as $field => $label): ?>
            <div>
                <label class="label" for="<?= $field ?>-<?= e($measurement['id'] ?? 'baru') ?>"><?= e($label) ?> <span class="font-normal text-muted">(cm)</span></label>
                <input id="<?= $field ?>-<?= e($measurement['id'] ?? 'baru') ?>" name="<?= $field ?>" type="number" inputmode="decimal" step="0.1" min="10" max="250" value="<?= e($value($field)) ?>" class="input" placeholder="Opsional">
            </div>
        <?php endforeach; ?>
        <div class="sm:col-span-2">
            <label class="label" for="notes-<?= e($measurement['id'] ?? 'baru') ?>">Catatan ukuran</label>
            <textarea id="notes-<?= e($measurement['id'] ?? 'baru') ?>" name="notes" rows="2" maxlength="500" class="textarea" placeholder="Contoh: tambah kelonggaran 2 cm di pinggang"><?= e($value('notes')) ?></textarea>
        </div>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <p class="text-[10.5px] text-muted">Kosongkan angka yang belum diukur. Nilai yang diisi harus 10–250 cm.</p>
        <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
    </div>
</form>
