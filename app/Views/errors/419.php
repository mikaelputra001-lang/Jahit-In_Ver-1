<section class="container-page flex min-h-[55vh] items-center justify-center py-12">
    <div class="w-full max-w-lg text-center">
        <p class="font-display text-[86px] font-semibold leading-none text-maroon/15">419</p>
        <span class="mx-auto mt-2 grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('clock', 'h-6 w-6') ?></span>
        <h1 class="mt-4 font-display text-[30px] font-semibold text-maroon">Sesi Anda kedaluwarsa</h1>
        <p class="mt-2 text-[13.5px] leading-relaxed text-muted">Token keamanan formulir sudah tidak berlaku. Muat ulang halaman, lalu kirim formulir kembali. Tidak ada data pembayaran yang diproses.</p>
        <div class="mt-6 flex flex-wrap justify-center gap-2">
            <a href="<?= url('/') ?>" class="btn btn-primary">Kembali ke beranda</a>
            <a href="<?= url('/masuk') ?>" class="btn btn-outline">Masuk ulang</a>
        </div>
    </div>
</section>
