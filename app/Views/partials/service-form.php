<?php
$serviceForm = $serviceForm ?? null;
$oldFabrics = $serviceForm ? \App\Models\Service::schemeList($serviceForm['fabric_schemes'] ?? null) : ['pelanggan'];
$oldWorks = $serviceForm ? \App\Models\Service::schemeList($serviceForm['work_schemes'] ?? null) : ['pola_potong_jahit'];
$fabricOptions = ['pelanggan' => 'Bahan dari pelanggan', 'penjahit' => 'Bahan dari penjahit'];
$workOptions = ['jahit_saja' => 'Jahit saja', 'pola_potong_jahit' => 'Pola, potong, dan jahit'];
$value = static fn(string $field, mixed $default = ''): string => isset($serviceForm[$field]) && $serviceForm[$field] !== null ? (string) $serviceForm[$field] : (string) $default;
?>
<div class="space-y-4">
    <div>
        <label class="label" for="name">Nama layanan <span class="text-danger">*</span></label>
        <input id="name" name="name" type="text" class="input" value="<?= e($value('name')) ?>" required maxlength="150" placeholder="Permak celana atau rok">
    </div>
    <div>
        <label class="label" for="category">Kategori <span class="text-danger">*</span></label>
        <select id="category" name="category" class="select" required>
            <option value="permak" <?= $value('category', 'jahit_baru') === 'permak' ? 'selected' : '' ?>>Permak pakaian</option>
            <option value="jahit_baru" <?= $value('category', 'jahit_baru') === 'jahit_baru' ? 'selected' : '' ?>>Jahit baru</option>
        </select>
    </div>
    <div>
        <label class="label" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="2" maxlength="500" class="textarea" placeholder="Jelaskan layanan secara singkat."><?= e($value('description')) ?></textarea>
    </div>
    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label class="label" for="price_min">Harga minimum <span class="text-danger">*</span></label>
            <input id="price_min" name="price_min" type="number" min="1000" step="1000" class="input" value="<?= e($value('price_min')) ?>" required>
        </div>
        <div>
            <label class="label" for="price_max">Harga maksimum <span class="text-danger">*</span></label>
            <input id="price_max" name="price_max" type="number" min="1000" step="1000" class="input" value="<?= e($value('price_max')) ?>" required>
        </div>
        <div>
            <label class="label" for="estimated_days">Estimasi hari <span class="text-danger">*</span></label>
            <input id="estimated_days" name="estimated_days" type="number" min="1" max="90" class="input" value="<?= e($value('estimated_days', 3)) ?>" required>
        </div>
    </div>
    <div>
        <span class="label">Sumber bahan yang diterima <span class="text-danger">*</span></span>
        <div class="grid gap-2 sm:grid-cols-2">
            <?php foreach ($fabricOptions as $valueOption => $label): ?>
                <label class="flex items-center gap-2 rounded-lg border border-line bg-surface px-3 py-2 text-[12.5px]">
                    <input type="checkbox" name="fabric_schemes[]" value="<?= e($valueOption) ?>" class="accent-maroon" <?= in_array($valueOption, $oldFabrics, true) ? 'checked' : '' ?>>
                    <?= e($label) ?>
                </label>
            <?php endforeach; ?>
        </div>
    </div>
    <div>
        <span class="label">Lingkup pekerjaan yang diterima <span class="text-danger">*</span></span>
        <div class="grid gap-2 sm:grid-cols-2">
            <?php foreach ($workOptions as $valueOption => $label): ?>
                <label class="flex items-center gap-2 rounded-lg border border-line bg-surface px-3 py-2 text-[12.5px]">
                    <input type="checkbox" name="work_schemes[]" value="<?= e($valueOption) ?>" class="accent-maroon" <?= in_array($valueOption, $oldWorks, true) ? 'checked' : '' ?>>
                    <?= e($label) ?>
                </label>
            <?php endforeach; ?>
        </div>
    </div>
    <button type="submit" class="btn btn-primary btn-block btn-sm">Simpan layanan</button>
</div>
