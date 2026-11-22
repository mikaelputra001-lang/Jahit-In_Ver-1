# Jahit-In — Rilis 1 (MVP)

Jahit-In adalah platform web untuk menghubungkan pelanggan dengan penjahit lokal terverifikasi. Rilis 1 ini adalah MVP demo dengan data contoh.

## Teknologi

- PHP native (MVC sederhana) + MySQL 8
- Tailwind CSS v4
- JavaScript vanilla + Leaflet / OpenStreetMap
- Gateway pembayaran mock (siap diganti Midtrans)

## Menjalankan aplikasi

1. Pastikan MySQL berjalan (Laragon/XAMPP).
2. Salin konfigurasi:

```bash
cp .env.example .env
```

3. Sesuaikan kredensial database di `.env`.
4. Install skema dan data demo:

```bash
php scripts/install.php --fresh
```

5. Jalankan server pengembangan:

```bash
php -S localhost:8000 -t public public/router.php
```

6. Buka `http://localhost:8000`.

## Build CSS

```bash
npm install
npm run build:css
```

## Akun demo

Semua akun demo memakai kata sandi `password123`.

- Admin: `admin@jahitin.id`
- Pelanggan: `rina@jahitin.id`
- Penjahit: `sari@jahitin.id`

## Catatan

- Semua data pada aplikasi ini adalah data demo Rilis 1.
- Tidak ada transaksi atau pembayaran nyata.
- Dokumen verifikasi demo disimpan di `storage/private/demo`.
- Fitur Rilis 2 tidak ditampilkan sebagai fitur aktif.
