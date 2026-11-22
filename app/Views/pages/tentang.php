<section class="hero-shell batik-surface">
    <div class="container-page py-12 lg:py-16">
        <p class="eyebrow">Tentang Jahit-In</p>
        <h1 class="display-hero mt-4 max-w-3xl">Menjahit kepercayaan antara pelanggan dan penjahit lokal.</h1>
        <p class="lead mt-5 max-w-2xl">Jahit-In adalah platform penghubung jasa jahit dan permak yang menempatkan kesepakatan harga, transparansi progres, dan keamanan dana sebagai hal utama. Rilis 1 dibangun sebagai proyek demo yang dapat dijalankan secara lokal.</p>
    </div>
</section>

<section class="container-page section">
    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="prose-batik">
            <h2>Masalah yang ingin diselesaikan</h2>
            <p>Mencari penjahit sering kali bergantung pada rekomendasi dan percakapan singkat. Harga bisa berubah setelah kain dipotong, progres sulit diketahui, dan tidak ada catatan kesepakatan bila hasil tidak sesuai.</p>
            <p>Jahit-In merapikan alur tersebut menjadi pesanan yang tercatat: kebutuhan, sumber bahan, lingkup pekerjaan, ukuran, harga final, pembayaran awal, progres, sampai konfirmasi selesai dan masa revisi.</p>
            <h2>Prinsip Rilis 1</h2>
            <ul>
                <li><strong>Harga jelas sebelum diproses.</strong> Penjahit mengajukan harga final, pelanggan menyetujui, baru pesanan berjalan.</li>
                <li><strong>Dana ditahan platform.</strong> Pembayaran tidak langsung diteruskan ke penjahit sampai pesanan dikonfirmasi selesai.</li>
                <li><strong>Lokasi tidak dibuka sembarangan.</strong> Detail alamat pelanggan hanya terlihat setelah pesanan atau kunjungan diterima.</li>
                <li><strong>Tidak ada pelacakan langsung.</strong> Status perjalanan kunjungan diperbarui manual oleh penjahit, tanpa pelacakan GPS real-time.</li>
            </ul>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="card card-padded">
                <div class="category-icon"><?= icon('needle', 'h-5 w-5') ?></div>
                <h3 class="mt-3 text-[16px]">Untuk pelanggan</h3>
                <p class="mt-1.5 text-[12.5px] leading-relaxed text-muted">Temukan penjahit, pesan layanan, pantau progres, dan ajukan revisi bila ada kesalahan jahitan dalam masa garansi.</p>
            </div>
            <div class="card card-padded">
                <div class="category-icon"><?= icon('scissors', 'h-5 w-5') ?></div>
                <h3 class="mt-3 text-[16px]">Untuk penjahit</h3>
                <p class="mt-1.5 text-[12.5px] leading-relaxed text-muted">Kelola layanan, harga, portofolio, kunjungan, dan pendapatan dalam satu dasbor setelah akun terverifikasi admin.</p>
            </div>
            <div class="card card-padded">
                <div class="category-icon"><?= icon('shield', 'h-5 w-5') ?></div>
                <h3 class="mt-3 text-[16px]">Untuk keamanan</h3>
                <p class="mt-1.5 text-[12.5px] leading-relaxed text-muted">Status pembayaran, riwayat progres, pesan, dan sengketa tercatat agar admin dapat meninjau bila terjadi masalah.</p>
            </div>
            <div class="card card-padded">
                <div class="category-icon"><?= icon('map', 'h-5 w-5') ?></div>
                <h3 class="mt-3 text-[16px]">Konteks lokal</h3>
                <p class="mt-1.5 text-[12.5px] leading-relaxed text-muted">Rilis 1 berfokus pada area Yogyakarta dengan peta OpenStreetMap dan perhitungan jarak sederhana.</p>
            </div>
        </div>
    </div>
</section>

<section class="border-y border-line bg-surface">
    <div class="container-page section">
        <div class="max-w-2xl">
            <p class="eyebrow">Batasan yang jujur</p>
            <h2 class="display-page mt-3">Apa yang belum ada di Rilis 1</h2>
        </div>
        <div class="mt-6 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            <?php
            $limits = [
                ['icon' => 'wallet', 'title' => 'Gateway pembayaran masih simulasi', 'text' => 'Tombol bayar tidak menarik uang nyata. Integrasi Midtrans direncanakan pada tahap berikutnya.'],
                ['icon' => 'location', 'title' => 'Tanpa pelacakan langsung', 'text' => 'Status kunjungan diperbarui manual. Tidak ada peta pergerakan penjahit secara real-time.'],
                ['icon' => 'chat', 'title' => 'Chat hanya di dalam pesanan', 'text' => 'Tidak ada chat bebas antarpengguna. Diskusi dibatasi pada pesanan yang menghubungkan kedua pihak.'],
                ['icon' => 'verified', 'title' => 'Verifikasi masih manual', 'text' => 'Admin meninjau dokumen demo. Tidak ada integrasi e-KTP atau layanan identitas pihak ketiga.'],
                ['icon' => 'wallet', 'title' => 'Pencairan belum otomatis', 'text' => 'Status payout pada demo sudah dicatat, tetapi transfer nyata ke rekening penjahit belum tersedia.'],
                ['icon' => 'chart', 'title' => 'Belum ada aplikasi seluler', 'text' => 'Antarmuka dioptimalkan untuk web mobile, tanpa aplikasi native Android atau iOS.'],
            ];
            ?>
            <?php foreach ($limits as $limit): ?>
                <div class="card flex gap-3 p-4">
                    <span class="mt-0.5 grid h-9 w-9 flex-none place-items-center rounded-lg bg-maroon/5 text-maroon"><?= icon($limit['icon'], 'h-4.5 w-4.5') ?></span>
                    <div>
                        <h3 class="font-sans text-[13.5px] font-semibold text-maroon"><?= e($limit['title']) ?></h3>
                        <p class="mt-1 text-[12px] leading-relaxed text-muted"><?= e($limit['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="notice mt-6">
            <strong class="text-maroon">Catatan demo:</strong> seluruh akun, profil, ulasan, pesanan, dan pembayaran di aplikasi ini adalah data contoh. Jangan gunakan data pribadi nyata saat mencoba alur demo.
        </div>
    </div>
</section>

<section class="container-page section">
    <div class="card batik-panel flex flex-col items-start justify-between gap-4 p-6 sm:flex-row sm:items-center">
        <div>
            <h2 class="font-display text-[24px] font-semibold text-maroon">Ingin mencoba alurnya?</h2>
            <p class="mt-1 max-w-xl text-[13px] text-muted">Masuk dengan akun demo pelanggan atau penjahit, atau mulai dari pencarian penjahit.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?= url('/masuk') ?>" class="btn btn-primary">Masuk akun demo</a>
            <a href="<?= url('/cara-kerja') ?>" class="btn btn-outline">Lihat cara kerja</a>
        </div>
    </div>
</section>
