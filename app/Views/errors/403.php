<section class="container-page flex min-h-[55vh] items-center justify-center py-12">
    <div class="w-full max-w-lg text-center">
        <p class="font-display text-[86px] font-semibold leading-none text-maroon/15">403</p>
        <span class="mx-auto mt-2 grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('lock', 'h-6 w-6') ?></span>
        <h1 class="mt-4 font-display text-[30px] font-semibold text-maroon">Akses ditolak</h1>
        <p class="mt-2 text-[13.5px] leading-relaxed text-muted">Akun ini tidak memiliki izin untuk membuka halaman tersebut. Pastikan Anda masuk dengan peran yang sesuai: pelanggan, penjahit, atau admin.</p>
        <div class="mt-6 flex flex-wrap justify-center gap-2">
            <a href="<?= url('/') ?>" class="btn btn-primary">Kembali ke beranda</a>
            <a href="<?= url('/masuk') ?>" class="btn btn-outline">Masuk akun lain</a>
        </div>
    </div>
</section>
