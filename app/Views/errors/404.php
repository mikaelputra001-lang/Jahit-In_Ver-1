<section class="container-page flex min-h-[55vh] items-center justify-center py-12">
    <div class="w-full max-w-lg text-center">
        <p class="font-display text-[86px] font-semibold leading-none text-maroon/15">404</p>
        <span class="mx-auto mt-2 grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('search', 'h-6 w-6') ?></span>
        <h1 class="mt-4 font-display text-[30px] font-semibold text-maroon">Halaman tidak ditemukan</h1>
        <p class="mt-2 text-[13.5px] leading-relaxed text-muted">Tautan mungkin sudah berubah, atau halaman yang Anda cari belum tersedia pada Rilis 1. Coba kembali ke beranda atau cari penjahit.</p>
        <div class="mt-6 flex flex-wrap justify-center gap-2">
            <a href="<?= url('/') ?>" class="btn btn-primary">Beranda</a>
            <a href="<?= url('/cari') ?>" class="btn btn-outline">Cari penjahit</a>
        </div>
    </div>
</section>
