<?php

declare(strict_types=1);

namespace App\Support;

class Status
{
    private const LABELS = [
        'order' => [
            'menunggu_konfirmasi' => 'Menunggu konfirmasi',
            'menunggu_persetujuan' => 'Menunggu persetujuan harga',
            'menunggu_dp' => 'Menunggu pembayaran',
            'dikerjakan' => 'Dikerjakan',
            'siap' => 'Siap diambil',
            'selesai' => 'Selesai',
            'ditawarkan' => 'Penawaran dikirim',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
            'sengketa' => 'Sengketa',
        ],
        'visit' => [
            'mencari' => 'Menunggu konfirmasi penjahit',
            'diterima' => 'Diterima',
            'dalam_perjalanan' => 'Dalam perjalanan',
            'tiba' => 'Tiba di lokasi',
            'dikerjakan' => 'Dikerjakan',
            'menunggu_pembayaran' => 'Menunggu pembayaran',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ],
        'payment' => [
            'menunggu' => 'Menunggu pembayaran',
            'berhasil' => 'Berhasil',
            'gagal' => 'Gagal',
            'dikembalikan' => 'Dikembalikan',
        ],
        'verification' => [
            'pending' => 'Menunggu verifikasi',
            'approved' => 'Terverifikasi',
            'rejected' => 'Ditolak',
        ],
        'request' => [
            'terbuka' => 'Terbuka',
            'ditutup' => 'Ditutup',
            'selesai' => 'Selesai',
        ],
        'quote' => [
            'diajukan' => 'Penawaran diajukan',
            'dipilih' => 'Dipilih',
            'ditolak' => 'Tidak dipilih',
        ],
        'dispute' => [
            'terbuka' => 'Terbuka',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
        ],
        'availability' => [
            'buka' => 'Buka',
            'penuh' => 'Penuh',
            'tutup' => 'Tutup',
        ],
        'progress' => [
            'diukur' => 'Diukur',
            'dipotong' => 'Dipotong',
            'dijahit' => 'Dijahit',
            'finishing' => 'Finishing',
            'siap' => 'Siap',
        ],
    ];

    private const CLASSES = [
        'order' => [
            'menunggu_konfirmasi' => 'badge-warning',
            'menunggu_persetujuan' => 'badge-warning',
            'menunggu_dp' => 'badge-info',
            'dikerjakan' => 'badge-info',
            'siap' => 'badge-success',
            'selesai' => 'badge-success',
            'ditawarkan' => 'badge-info',
            'ditolak' => 'badge-danger',
            'dibatalkan' => 'badge-neutral',
            'sengketa' => 'badge-danger',
        ],
        'visit' => [
            'mencari' => 'badge-warning',
            'diterima' => 'badge-info',
            'dalam_perjalanan' => 'badge-info',
            'tiba' => 'badge-info',
            'dikerjakan' => 'badge-info',
            'menunggu_pembayaran' => 'badge-warning',
            'selesai' => 'badge-success',
            'ditolak' => 'badge-danger',
            'dibatalkan' => 'badge-neutral',
        ],
        'payment' => [
            'menunggu' => 'badge-warning',
            'berhasil' => 'badge-success',
            'gagal' => 'badge-danger',
            'dikembalikan' => 'badge-info',
        ],
        'verification' => [
            'pending' => 'badge-warning',
            'approved' => 'badge-success',
            'rejected' => 'badge-danger',
        ],
        'request' => [
            'terbuka' => 'badge-success',
            'ditutup' => 'badge-neutral',
            'selesai' => 'badge-info',
        ],
        'quote' => [
            'diajukan' => 'badge-warning',
            'dipilih' => 'badge-success',
            'ditolak' => 'badge-neutral',
        ],
        'dispute' => [
            'terbuka' => 'badge-danger',
            'diproses' => 'badge-warning',
            'selesai' => 'badge-success',
        ],
        'availability' => [
            'buka' => 'badge-success',
            'penuh' => 'badge-warning',
            'tutup' => 'badge-neutral',
        ],
        'progress' => [
            'diukur' => 'badge-info',
            'dipotong' => 'badge-info',
            'dijahit' => 'badge-info',
            'finishing' => 'badge-info',
            'siap' => 'badge-success',
        ],
    ];

    public static function label(string $type, string $status): string
    {
        return self::LABELS[$type][$status] ?? ucwords(str_replace('_', ' ', $status));
    }

    public static function badgeClass(string $type, string $status): string
    {
        return self::CLASSES[$type][$status] ?? 'badge-neutral';
    }

    public static function orderStages(): array
    {
        return ['diukur', 'dipotong', 'dijahit', 'finishing', 'siap'];
    }

    public static function serviceCategory(string $category): string
    {
        return $category === 'permak' ? 'Permak pakaian' : 'Jahit baru';
    }

    public static function fabricSource(string $source): string
    {
        return $source === 'penjahit' ? 'Bahan dari penjahit' : 'Bahan dari pelanggan';
    }

    public static function workScope(string $scope): string
    {
        return $scope === 'pola_potong_jahit' ? 'Pola, potong, dan jahit' : 'Jahit saja';
    }

    public static function visitPurpose(string $purpose): string
    {
        return match ($purpose) {
            'ukur_badan' => 'Ukur badan',
            'ambil_pakaian' => 'Ambil pakaian',
            'permak_di_tempat' => 'Permak sederhana di tempat',
            default => ucwords(str_replace('_', ' ', $purpose)),
        };
    }
}
