<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/app'): void
    {
        $viewFile = base_path('app/Views/' . str_replace('.', '/', $view) . '.php');
        if (!is_file($viewFile)) {
            throw new RuntimeException('View tidak ditemukan: ' . $view);
        }

        $GLOBALS['__old'] = $data['old'] ?? [];
        $data['errors'] = $data['errors'] ?? [];
        $data['authUser'] = $data['authUser'] ?? Auth::user();

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = base_path('app/Views/' . str_replace('.', '/', $layout) . '.php');
        if (!is_file($layoutFile)) {
            throw new RuntimeException('Layout tidak ditemukan: ' . $layout);
        }

        require $layoutFile;
    }

    public static function partial(string $view, array $data = []): void
    {
        $viewFile = base_path('app/Views/' . str_replace('.', '/', $view) . '.php');
        if (!is_file($viewFile)) {
            throw new RuntimeException('Partial tidak ditemukan: ' . $view);
        }
        $data['errors'] = $data['errors'] ?? [];
        extract($data, EXTR_SKIP);
        require $viewFile;
    }
}
