<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel admin</p>
        <h1 class="display-page mt-2">Pengguna</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Daftar pengguna dan status akun. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <form method="get" action="<?= url('/admin/pengguna') ?>" class="flex flex-col gap-3 sm:flex-row">
        <input type="text" name="q" value="<?= e($q) ?>" class="input" placeholder="Cari nama, email, atau nomor HP">
        <select name="role" class="select sm:w-48">
            <option value="">Semua peran</option>
            <option value="customer" <?= $role === 'customer' ? 'selected' : '' ?>>Pelanggan</option>
            <option value="tailor" <?= $role === 'tailor' ? 'selected' : '' ?>>Penjahit</option>
            <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <div class="mt-5 overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Pesanan</th><th>Penjahit</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="font-semibold text-maroon"><?= e($user['name']) ?></td>
                        <td class="text-[12px]"><?= e($user['email']) ?></td>
                        <td><?= e($user['role']) ?></td>
                        <td><?= status_badge($user['status'] === 'aktif' ? 'approved' : 'rejected', 'verification') ?></td>
                        <td><?= (int) ($user['order_count'] ?? 0) ?></td>
                        <td><?= (int) ($user['tailor_count'] ?? 0) ?></td>
                        <td class="text-right">
                            <form method="post" action="<?= url('/admin/pengguna/' . $user['id'] . '/status') ?>" data-confirm="Ubah status akun ini?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm <?= $user['status'] === 'aktif' ? 'btn-danger' : 'btn-secondary' ?>"><?= $user['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
