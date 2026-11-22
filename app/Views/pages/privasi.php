<section class="border-b border-line bg-surface">
    <div class="container-page py-10 lg:py-12">
        <p class="eyebrow">Kebijakan privasi</p>
        <h1 class="display-page mt-3">Data yang kami gunakan dan alasannya</h1>
        <p class="lead mt-2 max-w-2xl">Kebijakan ini berlaku untuk aplikasi demo Jahit-In Rilis 1. Karena ini proyek demo, jangan memasukkan data pribadi nyata saat mencoba aplikasi.</p>
        <p class="mt-3 text-[12px] text-muted">Terakhir diperbarui: November 2026 · Versi demo Rilis 1</p>
    </div>
</section>

<section class="container-page section">
    <div class="mx-auto max-w-3xl prose-batik">
        <div class="notice notice-danger">
            <strong class="text-maroon">Penting:</strong> Jahit-In Rilis 1 adalah aplikasi demo lokal. Semua akun, pesanan, pembayaran, ulasan, dan portofolio adalah data contoh. Jangan mengunggah KTP asli, foto rumah, atau data sensitif lainnya.
        </div>

        <h2>1. Data yang dikumpulkan</h2>
        <p>Aplikasi demo dapat menyimpan data berikut ketika Anda mengisi formulir:</p>
        <ul>
            <li><strong>Data akun:</strong> nama, email, nomor HP, peran akun, dan kata sandi yang disimpan dalam bentuk hash.</li>
            <li><strong>Profil pelanggan:</strong> alamat, kota, dan koordinat lokasi bila Anda menandai titik pada peta.</li>
            <li><strong>Profil penjahit:</strong> nama usaha, deskripsi, area layanan, jam kerja, radius, layanan, harga, portofolio, dan dokumen verifikasi.</li>
            <li><strong>Data pesanan:</strong> kebutuhan jahitan, sumber bahan, lingkup pekerjaan, ukuran badan, catatan, foto referensi, harga, progres, dan pesan.</li>
            <li><strong>Data pembayaran:</strong> nominal, jenis pembayaran, metode simulasi, status, dan referensi mock.</li>
            <li><strong>Data kunjungan:</strong> keperluan, jadwal, alamat, titik lokasi, jarak, tarif, status, dan kode kedatangan.</li>
            <li><strong>Data sengketa:</strong> alasan, kronologi, bukti, keputusan admin, dan nominal pengembalian bila ada.</li>
        </ul>

        <h2>2. Cara data digunakan</h2>
        <ul>
            <li>Menampilkan penjahit yang relevan dan menghitung perkiraan jarak.</li>
            <li>Membuat pesanan, menghitung DP, mencatat pembayaran, dan menyusun riwayat transaksi.</li>
            <li>Menampilkan progres pesanan kepada pelanggan dan penjahit yang terlibat.</li>
            <li>Membuka detail lokasi hanya setelah pesanan atau kunjungan diterima.</li>
            <li>Meninjau verifikasi penjahit dan menangani sengketa oleh admin.</li>
            <li>Mengirim notifikasi dalam aplikasi terkait perubahan status.</li>
        </ul>

        <h2>3. Lokasi dan alamat</h2>
        <p>Halaman publik hanya menampilkan area umum, bukan alamat lengkap. Titik peta pada profil publik adalah perkiraan area. Untuk kunjungan, pelanggan menandai titik lokasi, tetapi detail alamat baru tersedia bagi penjahit setelah permintaan kunjungan diterima.</p>
        <p>Kode kedatangan hanya ditampilkan pada halaman kunjungan pelanggan dan penjahit yang berhak. Kode ini tidak boleh dibagikan melalui chat sebelum penjahit tiba.</p>

        <h2>4. Dokumen verifikasi</h2>
        <p>Dokumen identitas dan tempat usaha disimpan di direktori privat di luar folder publik. Akses hanya diberikan kepada admin melalui endpoint yang memerlukan peran admin. Pada demo, dokumen contoh disediakan untuk memperlihatkan alur verifikasi.</p>

        <h2>5. Berbagi data</h2>
        <p>Data pesanan dibagikan terbatas kepada pelanggan, penjahit, dan admin yang terlibat. Aplikasi demo tidak mengirim data ke layanan pihak ketiga selain memuat tile peta dari OpenStreetMap saat peta ditampilkan. Tidak ada gateway pembayaran nyata yang menerima data pada Rilis 1.</p>

        <h2>6. Penyimpanan dan keamanan</h2>
        <p>Data disimpan pada database MySQL lokal yang dikonfigurasi melalui berkas <code>.env</code>. Kata sandi disimpan menggunakan hash PHP. Formulir state-changing dilindungi token CSRF. Meskipun demikian, demo ini tidak dirancang untuk produksi dan tidak memiliki audit keamanan menyeluruh.</p>

        <h2>7. Hak dan penghapusan data</h2>
        <p>Karena ini data demo, cara termudah menghapus seluruh data adalah menjalankan ulang instalasi database demo. Pada lingkungan produksi, permintaan akses, koreksi, dan penghapusan data akan disediakan melalui pusat bantuan.</p>

        <h2>8. Perubahan kebijakan</h2>
        <p>Kebijakan ini dapat diperbarui ketika fitur baru ditambahkan. Versi dan tanggal pembaruan akan ditampilkan pada halaman ini. Fitur Rilis 2 tidak dianggap aktif sebelum diumumkan secara resmi.</p>

        <h2>9. Kontak</h2>
        <p>Untuk pertanyaan tentang privasi pada demo, gunakan akun admin demo <span class="font-semibold text-maroon">admin@jahitin.id</span> atau halaman <a class="link" href="<?= url('/bantuan') ?>">pusat bantuan</a>.</p>

        <div class="mt-8 flex flex-wrap gap-2">
            <a href="<?= url('/syarat') ?>" class="btn btn-outline">Baca syarat dan ketentuan</a>
            <a href="<?= url('/bantuan') ?>" class="btn btn-secondary">Pusat bantuan</a>
        </div>
    </div>
</section>
