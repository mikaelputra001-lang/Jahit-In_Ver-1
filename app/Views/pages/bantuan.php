<section class="border-b border-line bg-surface">
    <div class="container-page py-10 lg:py-12">
        <p class="eyebrow">Pusat bantuan</p>
        <h1 class="display-page mt-3">Pertanyaan yang sering diajukan</h1>
        <p class="lead mt-2 max-w-2xl">Temukan jawaban tentang pesanan, pembayaran, kunjungan, verifikasi penjahit, dan masa revisi. Untuk masalah yang belum terjawab, gunakan fitur sengketa pada pesanan atau hubungi admin demo.</p>
    </div>
</section>

<section class="container-page section">
    <div class="grid gap-6 lg:grid-cols-[240px_1fr]">
        <aside class="space-y-2 lg:sticky lg:top-24 lg:self-start">
            <a href="#pesanan" class="sidebar-link !text-maroon hover:!bg-maroon/5"><?= icon('orders', 'h-4.5 w-4.5') ?> Pesanan</a>
            <a href="#pembayaran" class="sidebar-link !text-maroon hover:!bg-maroon/5"><?= icon('wallet', 'h-4.5 w-4.5') ?> Pembayaran</a>
            <a href="#kunjungan" class="sidebar-link !text-maroon hover:!bg-maroon/5"><?= icon('visit', 'h-4.5 w-4.5') ?> Kunjungan</a>
            <a href="#penjahit" class="sidebar-link !text-maroon hover:!bg-maroon/5"><?= icon('verified', 'h-4.5 w-4.5') ?> Akun penjahit</a>
            <a href="#keamanan" class="sidebar-link !text-maroon hover:!bg-maroon/5"><?= icon('shield', 'h-4.5 w-4.5') ?> Keamanan</a>
        </aside>

        <div class="space-y-8">
            <section id="pesanan">
                <h2 class="font-display text-[24px] font-semibold text-maroon">Pesanan</h2>
                <div class="mt-4 space-y-3">
                    <details class="card group p-4" open>
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Mengapa harga di profil berbeda dengan harga final?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Harga pada profil adalah rentang awal berdasarkan layanan. Harga final mempertimbangkan bahan, tingkat kesulitan, detail model, dan waktu pengerjaan. Anda harus menyetujui harga final sebelum pesanan diproses.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Apakah saya wajib memilih sumber bahan?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Ya. Setiap pesanan wajib menyebutkan apakah bahan berasal dari pelanggan atau penjahit, serta lingkup pekerjaan yang diminta. Ini mencegah kesalahpahaman tentang siapa menyiapkan kain dan pola.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Bagaimana cara memantau progres?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Buka detail pesanan. Penjahit memperbarui progres pada tahap Diukur, Dipotong, Dijahit, Finishing, dan Siap. Setiap pembaruan disertai catatan dan dapat dilengkapi foto.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Bisakah pesanan dibatalkan?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Pembatalan oleh pelanggan hanya tersedia sebelum pembayaran berhasil, yaitu pada status menunggu konfirmasi, menunggu persetujuan harga, atau menunggu pembayaran. Setelah dibayar, gunakan jalur sengketa agar admin dapat meninjau.</p>
                    </details>
                </div>
            </section>

            <section id="pembayaran">
                <h2 class="font-display text-[24px] font-semibold text-maroon">Pembayaran</h2>
                <div class="mt-4 space-y-3">
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Apakah pembayaran di Rilis 1 memakai uang nyata?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Tidak. Rilis 1 memakai gateway simulasi. Halaman pembayaran hanya mencatat status berhasil atau gagal pada database demo. Tidak ada dana yang ditarik dari metode pembayaran Anda.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Berapa DP yang harus dibayar?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">DP berada pada rentang 30–50% dari harga final, tergantung pengaturan platform. Permak dengan nilai di bawah ambang tertentu dibayar penuh di awal. Nominal selalu ditampilkan sebelum pembayaran.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Kapan penjahit menerima uang?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Dana ditahan platform setelah pembayaran berhasil. Bagian penjahit dicairkan setelah pelanggan mengonfirmasi pesanan selesai atau setelah pelunasan pada alur yang berlaku. Riwayat tercatat pada halaman pendapatan penjahit.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Bagaimana bila pembayaran gagal?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Pembayaran gagal tidak mengubah status pesanan menjadi dibayar. Anda dapat membuka kembali halaman pembayaran dan mencoba lagi. Pesanan tetap berada pada status menunggu pembayaran.</p>
                    </details>
                </div>
            </section>

            <section id="kunjungan">
                <h2 class="font-display text-[24px] font-semibold text-maroon">Kunjungan</h2>
                <div class="mt-4 space-y-3">
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Kapan alamat lengkap saya terlihat penjahit?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Setelah penjahit menerima permintaan kunjungan. Sebelum itu, penjahit hanya melihat area umum, jadwal, keperluan, dan perkiraan jarak untuk menilai kelayakan.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Apa fungsi kode kedatangan?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Kode kedatangan membuktikan penjahit sudah bertemu pelanggan di lokasi. Penjahit memasukkan kode saat menandai status Tiba. Jangan bagikan kode ini sebelum penjahit benar-benar berada di lokasi.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Apakah ada pelacakan langsung?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Tidak. Status perjalanan diisi manual. Pelanggan dapat melihat status dan menghubungi penjahit, tetapi tidak ada pelacakan GPS real-time pada Rilis 1.</p>
                    </details>
                </div>
            </section>

            <section id="penjahit">
                <h2 class="font-display text-[24px] font-semibold text-maroon">Akun penjahit</h2>
                <div class="mt-4 space-y-3">
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Mengapa akun penjahit belum tampil di pencarian?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Profil hanya tampil setelah admin menyetujui verifikasi dan penjahit memiliki minimal satu layanan aktif. Pastikan dokumen identitas dan tempat usaha sudah diunggah.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Bagaimana cara mengatur kunjungan?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Buka Profil usaha, aktifkan layanan kunjungan, tentukan radius, dan isi perlengkapan yang dibawa. Pastikan titik lokasi usaha sudah ditandai pada peta.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Berapa komisi platform?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Komisi demo sebesar 10% dari harga final. Bagian bersih dan komisi ditampilkan pada halaman pendapatan. Nilai ini dapat diubah admin melalui pengaturan platform.</p>
                    </details>
                </div>
            </section>

            <section id="keamanan">
                <h2 class="font-display text-[24px] font-semibold text-maroon">Keamanan dan privasi</h2>
                <div class="mt-4 space-y-3">
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Siapa yang dapat melihat dokumen verifikasi?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Dokumen disimpan di direktori privat dan hanya dapat diakses admin melalui endpoint yang dilindungi. File tidak disajikan sebagai aset publik.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Bagaimana bila hasil jahitan tidak sesuai?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Gunakan tombol permintaan revisi selama masa garansi aktif. Jelaskan bagian yang perlu diperbaiki dan lampirkan foto bila ada. Bila tidak tercapai kesepakatan, buka sengketa agar admin meninjau.</p>
                    </details>
                    <details class="card group p-4">
                        <summary class="cursor-pointer list-none pr-6 text-[14px] font-semibold text-maroon">Apakah aplikasi ini menyimpan data saya dengan aman?</summary>
                        <p class="mt-2 text-[13px] leading-relaxed text-ink/70">Ini adalah proyek demo. Jangan memasukkan data pribadi sensitif. Tetap gunakan kata sandi unik, dan ingat bahwa kredensial demo bersifat publik di dokumentasi.</p>
                    </details>
                </div>
            </section>

            <div class="card batik-panel p-6">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Masih butuh bantuan?</h2>
                <p class="mt-1.5 text-[13px] text-muted">Untuk pesanan tertentu, buka detail pesanan lalu gunakan diskusi atau laporan sengketa. Admin demo dapat dihubungi melalui akun <span class="font-semibold text-maroon">admin@jahitin.id</span>.</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="<?= url('/pesanan') ?>" class="btn btn-secondary">Buka pesanan saya</a>
                    <a href="<?= url('/syarat') ?>" class="btn btn-outline">Baca syarat dan ketentuan</a>
                </div>
            </div>
        </div>
    </div>
</section>
