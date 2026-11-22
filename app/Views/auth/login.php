<?php
$emailValue = (string) old('email');
?>
<div class="mb-6">
    <p class="eyebrow">Masuk</p>
    <h1 class="mt-3 font-display text-[32px] font-semibold leading-tight text-maroon">Selamat datang kembali</h1>
    <p class="mt-2 text-[13.5px] leading-relaxed text-muted">Masuk untuk melihat pesanan, progres, dan pembayaran Anda.</p>
</div>

<form method="post" action="<?= url('/masuk') ?>" class="space-y-4" novalidate>
    <?= csrf_field() ?>
    <div>
        <label class="label" for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($emailValue) ?>" class="input" placeholder="nama@email.com" autocomplete="email" required autofocus>
    </div>
    <div>
        <div class="flex items-center justify-between gap-3">
            <label class="label" for="password">Kata sandi</label>
            <span class="text-[11px] text-muted">Demo: password123</span>
        </div>
        <input id="password" name="password" type="password" class="input" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk ke akun</button>
</form>

<div class="my-6 flex items-center gap-3">
    <span class="h-px flex-1 bg-line"></span>
    <span class="text-[11px] font-medium uppercase tracking-wide text-muted">Akun demo</span>
    <span class="h-px flex-1 bg-line"></span>
</div>

<div class="space-y-2.5">
    <?php
    $demoAccounts = [
        ['role' => 'Pelanggan', 'email' => 'rina@jahitin.id', 'desc' => 'Pesanan aktif, pesanan siap, permintaan terbuka'],
        ['role' => 'Penjahit', 'email' => 'sari@jahitin.id', 'desc' => 'Pesanan masuk, kunjungan, pendapatan'],
        ['role' => 'Admin', 'email' => 'admin@jahitin.id', 'desc' => 'Verifikasi, sengketa, pengaturan platform'],
    ];
    ?>
    <?php foreach ($demoAccounts as $account): ?>
        <button type="button" class="card flex w-full items-center gap-3 p-3 text-left transition hover:border-maroon/40"
                onclick="document.getElementById('email').value='<?= e($account['email']) ?>';document.getElementById('password').value='password123';document.getElementById('email').focus();">
            <span class="avatar !h-9 !w-9 !text-[10px]"><?= e(substr($account['role'], 0, 1)) ?></span>
            <span class="min-w-0 flex-1">
                <span class="flex flex-wrap items-baseline gap-x-2">
                    <span class="text-[12.5px] font-semibold text-maroon"><?= e($account['role']) ?></span>
                    <span class="text-[11.5px] text-muted"><?= e($account['email']) ?></span>
                </span>
                <span class="mt-0.5 block text-[10.5px] text-muted"><?= e($account['desc']) ?></span>
            </span>
            <span class="text-[10.5px] font-semibold text-gold-deep">Isi</span>
        </button>
    <?php endforeach; ?>
</div>

<p class="mt-2.5 text-center text-[10.5px] text-muted">Semua akun demo memakai kata sandi <span class="font-mono font-semibold text-maroon">password123</span>. Gunakan hanya untuk mencoba aplikasi.</p>

<div class="mt-6 text-center text-[13px] text-muted">
    Belum punya akun?
    <a href="<?= url('/daftar') ?>" class="link">Daftar sebagai pelanggan atau penjahit</a>
</div>
