<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

$fresh = in_array('--fresh', $argv, true);
$noSeed = in_array('--no-seed', $argv, true);

echo "Jahit-In installer\n";
echo "------------------\n";

$config = config('db');
try {
    $server = Database::serverPdo();
    $server->exec('CREATE DATABASE IF NOT EXISTS `' . $config['database'] . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    echo "[ok] Database `{$config['database']}` siap.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "[gagal] Tidak bisa terhubung ke MySQL: {$e->getMessage()}\n");
    fwrite(STDERR, "Pastikan MySQL berjalan (Laragon/XAMPP) dan kredensial di .env benar.\n");
    exit(1);
}

$pdo = Database::pdo();

if ($fresh) {
    echo "[info] Menghapus tabel lama...\n";
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        $pdo->exec('DROP TABLE IF EXISTS `' . $table . '`');
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
}

$schema = file_get_contents(base_path('database/schema.sql'));
if ($schema === false) {
    fwrite(STDERR, "[gagal] database/schema.sql tidak ditemukan.\n");
    exit(1);
}

$pdo->exec($schema);
echo "[ok] Skema database dibuat.\n";

if (!$noSeed) {
    $userCount = (int) Database::value('SELECT COUNT(*) FROM users');
    if ($userCount === 0 || $fresh) {
        require base_path('database/seeders/demo.php');
        echo "[ok] Data demo dimasukkan.\n";
    } else {
        echo "[info] Data sudah ada; seeding dilewati.\n";
    }
}

echo "\nSelesai. Akun demo:\n";
echo "  Admin      : admin@jahitin.id / password123\n";
echo "  Pelanggan  : rina@jahitin.id / password123\n";
echo "  Penjahit   : sari@jahitin.id / password123\n";
echo "\nJalankan: php -S localhost:8000 -t public public/router.php\n";
