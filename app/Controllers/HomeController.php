<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Models\Service;
use App\Models\Tailor;

class HomeController extends Controller
{
    public function index(): void
    {
        $tailors = Tailor::topRated(6);
        $categories = Database::fetchAll(
            'SELECT category, COUNT(*) AS total, MIN(price_min) AS min_price, MAX(price_max) AS max_price
             FROM services WHERE is_active = 1 GROUP BY category'
        );
        $popularServices = Database::fetchAll(
            'SELECT s.*, t.business_name, t.city,
                    (SELECT AVG(r.rating) FROM reviews r WHERE r.reviewee_id = t.user_id AND r.reviewer_role = "customer") AS rating
             FROM services s
             JOIN tailors t ON t.id = s.tailor_id
             WHERE s.is_active = 1 AND t.is_verified = 1
             ORDER BY s.category, s.price_min ASC LIMIT 6'
        );
        $stats = [
            'tailors' => (int) Database::value('SELECT COUNT(*) FROM tailors WHERE is_verified = 1'),
            'services' => (int) Database::value('SELECT COUNT(*) FROM services WHERE is_active = 1'),
            'cities' => (int) Database::value('SELECT COUNT(DISTINCT city) FROM tailors WHERE is_verified = 1'),
        ];

        View::render('pages/home', [
            'title' => 'Jahit-In — Jasa jahit dan permak yang jelas dan terpercaya',
            'tailors' => $tailors,
            'categories' => $categories,
            'popularServices' => $popularServices,
            'stats' => $stats,
            'useMap' => false,
        ]);
    }

    public function page(string $slug): void
    {
        $pages = [
            'tentang' => ['title' => 'Tentang Jahit-In', 'view' => 'pages/tentang'],
            'cara-kerja' => ['title' => 'Cara kerja Jahit-In', 'view' => 'pages/cara-kerja'],
            'bantuan' => ['title' => 'Pusat bantuan', 'view' => 'pages/bantuan'],
            'privasi' => ['title' => 'Kebijakan privasi', 'view' => 'pages/privasi'],
            'syarat' => ['title' => 'Syarat dan ketentuan', 'view' => 'pages/syarat'],
        ];

        if (!isset($pages[$slug])) {
            $this->notFound();
        }

        View::render($pages[$slug]['view'], [
            'title' => $pages[$slug]['title'] . ' — Jahit-In',
            'pageTitle' => $pages[$slug]['title'],
        ]);
    }
}
