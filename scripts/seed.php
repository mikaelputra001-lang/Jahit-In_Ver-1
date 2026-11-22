<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

if ((int) Database::value('SELECT COUNT(*) FROM users') > 0) {
    fwrite(STDERR, "Database sudah berisi data. Gunakan php scripts/install.php --fresh untuk reset.\n");
    exit(1);
}

require base_path('database/seeders/demo.php');
echo "Data demo berhasil dimasukkan.\n";
