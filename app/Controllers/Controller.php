<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

abstract class Controller
{
    protected function notFound(string $message = 'Halaman tidak ditemukan'): never
    {
        http_response_code(404);
        View::render('errors/404', ['title' => $message], 'layouts/app');
        exit;
    }

    protected function redirectTo(string $path): never
    {
        redirect($path);
    }
}
