<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Upload
{
    private const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const DOCUMENT_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
    ];

    public static function image(?array $file, string $folder): ?string
    {
        if ($file === null) {
            return null;
        }
        return self::store($file, $folder, false, self::IMAGE_MIMES);
    }

    public static function document(?array $file, string $folder): ?string
    {
        if ($file === null) {
            return null;
        }
        return self::store($file, $folder, true, self::DOCUMENT_MIMES);
    }

    private static function store(array $file, string $folder, bool $private, array $allowedMimes): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $message = match ($file['error'] ?? null) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran berkas terlalu besar.',
                UPLOAD_ERR_PARTIAL => 'Berkas hanya terunggah sebagian. Coba lagi.',
                default => 'Berkas gagal diunggah.',
            };
            throw new RuntimeException($message);
        }

        $maxBytes = (int) config('uploads.max_mb', 5) * 1024 * 1024;
        if (($file['size'] ?? 0) > $maxBytes) {
            throw new RuntimeException('Ukuran berkas maksimal ' . config('uploads.max_mb', 5) . ' MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']) ?: '';
        if (!isset($allowedMimes[$mime])) {
            throw new RuntimeException('Format berkas tidak didukung. Gunakan JPG, PNG, WEBP' . ($private ? ', atau PDF.' : '.'));
        }

        if (str_starts_with($mime, 'image/') && @getimagesize($file['tmp_name']) === false) {
            throw new RuntimeException('Berkas gambar tidak valid.');
        }

        $folder = trim(preg_replace('/[^a-z0-9_\-]/i', '', $folder) ?? '', '/');
        if ($folder === '') {
            throw new RuntimeException('Folder unggahan tidak valid.');
        }

        $base = $private
            ? rtrim((string) config('uploads.private_dir'), '/\\')
            : rtrim((string) config('uploads.public_dir'), '/\\');
        $directory = $base . DIRECTORY_SEPARATOR . $folder;
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Folder unggahan tidak dapat dibuat.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
        $destination = $directory . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Berkas gagal disimpan.');
        }

        return $folder . '/' . $filename;
    }

    public static function deletePublic(?string $path): void
    {
        if (!$path || str_starts_with($path, 'assets/')) {
            return;
        }
        $full = rtrim((string) config('uploads.public_dir'), '/\\') . DIRECTORY_SEPARATOR . str_replace(['../', '..\\'], '', $path);
        if (is_file($full)) {
            @unlink($full);
        }
    }

    public static function privatePath(string $path): ?string
    {
        $safe = str_replace(['../', '..\\'], '', $path);
        $full = rtrim((string) config('uploads.private_dir'), '/\\') . DIRECTORY_SEPARATOR . $safe;
        return is_file($full) ? $full : null;
    }

    public static function publicPath(string $path): ?string
    {
        $safe = str_replace(['../', '..\\'], '', $path);
        $full = rtrim((string) config('uploads.public_dir'), '/\\') . DIRECTORY_SEPARATOR . $safe;
        return is_file($full) ? $full : null;
    }
}
