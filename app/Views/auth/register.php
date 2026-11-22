<?php
$roleValue = old('role', $prefillRole ?? 'customer') === 'tailor' ? 'tailor' : 'customer';
$cityValue = (string) old('city', 'Yogyakarta');
?>
<div class="mb-6">
    <p class="eyebrow">Daftar akun</p>
    <h1 class="mt-3 font-display text-[31px] font-semibold leading-tight text-maroon">Mulai menggunakan Jahit-In</h1>
    <p class="mt-2 text-[13.5px] leading-relaxed text-muted">Pilih jenis akun. Penjahit perlu melengkapi profil dan verifikasi sebelum tampil di pencarian.</p>
</div>

<form method="post" action="<?= url('/daftar') ?>" class="space-y-4" novalidate>
    <?= csrf_field() ?>

    <fieldset>
        <legend class="label">Jenis akun</legend>
        <div class="grid grid-cols-2 gap-2">
            <label class="cursor-pointer rounded-xl border border-line bg-surface p-3 transition has-[:checked]:border-maroon has-[:checked]:bg-cream">
                <input type="radio" name="role" value="customer" data-role-input class="sr-only" <?= $roleValue === 'customer' ? 'checked' : '' ?>>
                <span class="flex items-center gap-2">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-maroon/8 text-maroon"><?= icon('user', 'h-4 w-4') ?></span>
                    <span>
                        <span class="block text-[13px] font-semibold text-maroon">Pelanggan</span>
                        <span class="block text-[10.5px] text-muted">Pesan jahit & permak</span>
                    </span>
                </span>
            </label>
            <label class="cursor-pointer rounded-xl border border-line bg-surface p-3 transition has-[:checked]:border-maroon has-[:checked]:bg-cream">
                <input type="radio" name="role" value="tailor" data-role-input class="sr-only" <?= $roleValue === 'tailor' ? 'checked' : '' ?>>
                <span class="flex items-center gap-2">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-gold/20 text-gold-deep"><?= icon('scissors', 'h-4 w-4') ?></span>
                    <span>
                        <span class="block text-[13px] font-semibold text-maroon">Penjahit</span>
                        <span class="block text-[10.5px] text-muted">Buka lapak jasa jahit</span>
                    </span>
                </span>
            </label>
        </div>
    </fieldset>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label class="label" for="name">Nama lengkap</label>
            <input id="name" name="name" type="text" value="<?= e(old('name')) ?>" class="input" placeholder="Nama sesuai identitas" autocomplete="name" required>
        </div>
        <div>
            <label class="label" for="email">Email</label>
            <input id="email" name="email" type="email" value="<?= e(old('email')) ?>" class="input" placeholder="nama@email.com" autocomplete="email" required>
        </div>
        <div>
            <label class="label" for="phone">Nomor HP</label>
            <input id="phone" name="phone" type="tel" value="<?= e(old('phone')) ?>" class="input" placeholder="08xxxxxxxxxx" autocomplete="tel" required>
        </div>
        <div>
            <label class="label" for="password">Kata sandi</label>
            <input id="password" name="password" type="password" class="input" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
        </div>
        <div>
            <label class="label" for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="input" placeholder="Samakan kata sandi" autocomplete="new-password" required>
        </div>
    </div>

    <div data-role-panel="tailor" class="<?= $roleValue === 'tailor' ? '' : 'hidden' ?> space-y-4 rounded-xl border border-gold/30 bg-gold/8 p-4">
        <div>
            <p class="text-[12px] font-semibold text-maroon">Informasi usaha jahit</p>
            <p class="text-[11px] text-muted">Dapat dilengkapi lagi setelah akun dibuat.</p>
        </div>
        <div>
            <label class="label" for="business_name">Nama usaha</label>
            <input id="business_name" name="business_name" type="text" value="<?= e(old('business_name')) ?>" class="input" placeholder="Contoh: Jahit Bu Sari">
        </div>
        <div>
            <label class="label" for="address">Alamat area usaha</label>
            <input id="address" name="address" type="text" value="<?= e(old('address')) ?>" class="input" placeholder="Nama jalan dan kecamatan">
            <p class="hint">Halaman publik hanya menampilkan area umum, bukan alamat lengkap.</p>
        </div>
    </div>

    <div>
        <label class="label" for="city">Kota</label>
        <select id="city" name="city" class="select">
            <?php foreach (['Yogyakarta', 'Sleman', 'Bantul', 'Kulon Progo', 'Gunungkidul'] as $city): ?>
                <option value="<?= e($city) ?>" <?= $cityValue === $city ? 'selected' : '' ?>><?= e($city) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <label class="flex items-start gap-2.5 text-[12px] leading-relaxed text-ink/70">
        <input type="checkbox" name="agree" value="1" class="mt-0.5 h-4 w-4 rounded border-line text-maroon accent-maroon" <?= old('agree') ? 'checked' : '' ?> required>
        <span>Saya menyetujui <a class="link" href="<?= url('/syarat') ?>" target="_blank" rel="noopener">syarat dan ketentuan</a> serta <a class="link" href="<?= url('/privasi') ?>" target="_blank" rel="noopener">kebijakan privasi</a> Jahit-In.</span>
    </label>

    <button type="submit" class="btn btn-primary btn-block btn-lg">Buat akun</button>
</form>

<div class="mt-6 text-center text-[13px] text-muted">
    Sudah punya akun?
    <a href="<?= url('/masuk') ?>" class="link">Masuk di sini</a>
</div>
