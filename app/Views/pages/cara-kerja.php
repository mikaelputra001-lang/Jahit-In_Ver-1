<section class="hero-shell batik-surface">
    <div class="container-page py-12 lg:py-16">
        <p class="eyebrow">Cara kerja</p>
        <h1 class="display-hero mt-4 max-w-3xl">Dari pilih penjahit sampai pesanan selesai.</h1>
        <p class="lead mt-5 max-w-2xl">Alur dibuat bertahap agar pelanggan dan penjahit memiliki kesepakatan yang sama. Setiap perubahan harga, pembayaran, dan progres tercatat pada pesanan.</p>
    </div>
</section>

<section class="container-page section" id="pelanggan">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="eyebrow">Untuk pelanggan</p>
            <h2 class="display-page mt-3">Lima langkah pesanan</h2>
        </div>
        <a href="<?= url('/cari') ?>" class="btn btn-outline">Mulai cari penjahit</a>
    </div>
    <div class="mt-7 space-y-3">
        <?php
        $steps = [
            ['num' => '01', 'title' => 'Pilih penjahit dan layanan', 'text' => 'Bandingkan profil, rentang harga, ulasan demo, ketersediaan, dan apakah penjahit menerima kunjungan. Harga yang tampil adalah rentang awal, bukan harga final.'],
            ['num' => '02', 'title' => 'Isi kebutuhan pesanan', 'text' => 'Tentukan sumber bahan (dari Anda atau penjahit), lingkup pekerjaan (jahit saja atau pola-potong-jahit), ukuran badan, catatan model, dan foto referensi bila ada.'],
            ['num' => '03', 'title' => 'Setujui harga final', 'text' => 'Penjahit meninjau kebutuhan lalu mengajukan harga final, estimasi hari, dan catatan. Pesanan baru berjalan setelah Anda menekan setujui.'],
            ['num' => '04', 'title' => 'Bayar awal dan pantau progres', 'text' => 'Bayar DP 30–50% sesuai kategori pesanan. Untuk permak di bawah ambang tertentu, pembayaran dilakukan penuh di awal. Progres dilaporkan pada tahap Diukur, Dipotong, Dijahit, Finishing, dan Siap.'],
            ['num' => '05', 'title' => 'Lunasi, konfirmasi, dan revisi', 'text' => 'Saat pesanan siap, lakukan pelunasan. Setelah Anda mengonfirmasi selesai, dana penjahit dicairkan dan masa garansi revisi 7 hari mulai berjalan untuk kesalahan jahitan sesuai kesepakatan.'],
        ];
        ?>
        <?php foreach ($steps as $step): ?>
            <div class="card flex gap-4 p-5">
                <span class="font-display text-[26px] font-semibold leading-none text-gold-deep"><?= $step['num'] ?></span>
                <div>
                    <h3 class="text-[16px]"><?= e($step['title']) ?></h3>
                    <p class="mt-1 text-[13px] leading-relaxed text-ink/70"><?= e($step['text']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="border-y border-line bg-surface">
    <div class="container-page section">
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="card card-padded">
                <div class="flex items-center gap-2.5">
                    <span class="category-icon"><?= icon('wallet', 'h-5 w-5') ?></span>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Aturan pembayaran</h2>
                </div>
                <ul class="mt-4 space-y-3 text-[13px] leading-relaxed text-ink/75">
                    <li class="flex gap-2.5"><span class="mt-1 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span><span><strong class="text-maroon">DP 30–50%</strong> dihitung dari harga final yang disetujui. Persentase pastinya ditentukan pengaturan platform dan ditampilkan sebelum membayar.</span></li>
                    <li class="flex gap-2.5"><span class="mt-1 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span><span><strong class="text-maroon">Permak kecil</strong> dengan nilai di bawah ambang platform dibayar penuh di awal, tanpa tahap pelunasan.</span></li>
                    <li class="flex gap-2.5"><span class="mt-1 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span><span><strong class="text-maroon">Dana ditahan</strong> oleh platform setelah pembayaran berhasil. Penjahit melihat status dana, tetapi belum dapat mencairkannya sebelum pesanan selesai.</span></li>
                    <li class="flex gap-2.5"><span class="mt-1 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span><span><strong class="text-maroon">Pembayaran simulasi:</strong> Rilis 1 memakai gateway mock. Tidak ada uang nyata yang ditarik atau ditransfer.</span></li>
                </ul>
            </div>
            <div class="card card-padded">
                <div class="flex items-center gap-2.5">
                    <span class="category-icon"><?= icon('refresh', 'h-5 w-5') ?></span>
                    <h2 class="font-display text-[22px] font-semibold text-maroon">Garansi revisi & sengketa</h2>
                </div>
                <ul class="mt-4 space-y-3 text-[13px] leading-relaxed text-ink/75">
                    <li class="flex gap-2.5"><span class="mt-1 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span><span>Masa revisi <strong class="text-maroon">7 hari</strong> berlaku untuk kesalahan jahitan yang tidak sesuai kesepakatan awal.</span></li>
                    <li class="flex gap-2.5"><span class="mt-1 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span><span>Perubahan model atau bahan baru setelah kesepakatan dapat dianggap pekerjaan tambahan dan dihitung terpisah.</span></li>
                    <li class="flex gap-2.5"><span class="mt-1 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span><span>Bila revisi tidak menemukan kesepakatan, salah satu pihak dapat membuka sengketa. Admin meninjau kronologi, bukti, dan riwayat pembayaran.</span></li>
                    <li class="flex gap-2.5"><span class="mt-1 text-gold-deep"><?= icon('check', 'h-4 w-4') ?></span><span>Keputusan admin dapat berupa pesanan dilanjutkan, revisi dikerjakan, atau pengembalian dana sesuai temuan.</span></li>
                </ul>
            </div>
        </div>
        <div class="notice mt-5">
            Garansi revisi bukan pengembalian uang otomatis. Setiap laporan diperiksa berdasarkan kesepakatan pesanan, bukti foto, dan riwayat komunikasi.
        </div>
    </div>
</section>

<section class="container-page section" id="penjahit">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="eyebrow">Untuk penjahit</p>
            <h2 class="display-page mt-3">Bergabung dan menerima pesanan</h2>
        </div>
        <a href="<?= url('/daftar?peran=tailor') ?>" class="btn btn-primary">Daftar sebagai penjahit</a>
    </div>
    <div class="mt-7 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <?php
        $tailorSteps = [
            ['icon' => 'user', 'title' => 'Buat akun usaha', 'text' => 'Isi nama usaha, kota, alamat area, dan informasi dasar. Akun baru berstatus menunggu verifikasi.'],
            ['icon' => 'document', 'title' => 'Unggah dokumen', 'text' => 'Kirim dokumen identitas dan bukti tempat usaha. Berkas disimpan privat dan hanya dapat dibuka admin.'],
            ['icon' => 'services', 'title' => 'Atur layanan', 'text' => 'Tentukan kategori, rentang harga, estimasi hari, sumber bahan yang diterima, dan lingkup pekerjaan.'],
            ['icon' => 'orders', 'title' => 'Kelola pesanan', 'text' => 'Tinjau pesanan masuk, ajukan harga final, perbarui progres, tanggapi chat, dan tandai revisi selesai.'],
        ];
        ?>
        <?php foreach ($tailorSteps as $step): ?>
            <div class="card card-padded">
                <div class="category-icon"><?= icon($step['icon'], 'h-5 w-5') ?></div>
                <h3 class="mt-4 text-[15px]"><?= e($step['title']) ?></h3>
                <p class="mt-1.5 text-[12.5px] leading-relaxed text-muted"><?= e($step['text']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-5 grid gap-4 lg:grid-cols-2">
        <div class="notice">
            <strong class="text-maroon">Verifikasi manual:</strong> admin memeriksa kelengkapan dokumen. Status pending tidak berarti ditolak; penjahit dapat melengkapi berkas bila diminta.
        </div>
        <div class="notice">
            <strong class="text-maroon">Komisi platform:</strong> sebesar 10% dari harga final pesanan pada data demo. Bagian bersih penjahit ditampilkan pada halaman pendapatan.
        </div>
    </div>
</section>

<section class="border-t border-line bg-surface">
    <div class="container-page section">
        <div class="max-w-2xl">
            <p class="eyebrow">Kunjungan ke rumah</p>
            <h2 class="display-page mt-3">Datang untuk ukur atau ambil pakaian</h2>
            <p class="lead mt-2">Penjahit dapat mengaktifkan layanan kunjungan dengan radius tertentu. Tarif kunjungan dihitung dari biaya dasar ditambah tarif per kilometer.</p>
        </div>
        <div class="mt-6 grid gap-3 md:grid-cols-3">
            <div class="card p-5"><span class="badge badge-warning">1</span><h3 class="mt-3 text-[15px]">Pelanggan mengajukan jadwal</h3><p class="mt-1 text-[12.5px] text-muted">Pilih keperluan, waktu minimal 30 menit ke depan, dan tandai titik lokasi. Alamat lengkap belum terlihat penjahit.</p></div>
            <div class="card p-5"><span class="badge badge-warning">2</span><h3 class="mt-3 text-[15px]">Penjahit menerima</h3><p class="mt-1 text-[12.5px] text-muted">Setelah diterima, detail lokasi dan kode kedatangan pelanggan tersedia. Penjahit memperbarui status perjalanan secara manual.</p></div>
            <div class="card p-5"><span class="badge badge-warning">3</span><h3 class="mt-3 text-[15px]">Pembayaran setelah layanan</h3><p class="mt-1 text-[12.5px] text-muted">Biaya kunjungan dan biaya layanan final dibayar setelah pekerjaan selesai. Pembayaran tetap melalui gateway simulasi.</p></div>
        </div>
        <div class="notice mt-5">Tidak ada pelacakan langsung. Status Dalam perjalanan dan Tiba di lokasi diisi manual oleh penjahit, sehingga pelanggan tetap perlu berkomunikasi melalui detail kunjungan.</div>
    </div>
</section>
