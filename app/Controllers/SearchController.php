<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\View;
use App\Models\Tailor;

class SearchController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q' => Request::string('q'),
            'category' => Request::string('kategori'),
            'location' => Request::string('lokasi'),
            'availability' => Request::string('ketersediaan'),
            'mode' => Request::string('mode'),
            'max_price' => Request::string('harga_maks'),
            'min_rating' => Request::string('rating'),
            'sort' => Request::string('urutkan', 'recommended'),
            'latitude' => Request::has('lat') ? Request::float('lat') : null,
            'longitude' => Request::has('lng') ? Request::float('lng') : null,
            'max_distance' => Request::has('jarak') ? Request::float('jarak') : null,
        ];

        if (!in_array($filters['category'], ['', 'permak', 'jahit_baru'], true)) {
            $filters['category'] = '';
        }
        if (!in_array($filters['sort'], ['recommended', 'rating', 'price_low', 'distance'], true)) {
            $filters['sort'] = 'recommended';
        }

        $tailors = Tailor::search($filters);
        $cities = Database::fetchAll('SELECT DISTINCT city FROM tailors WHERE is_verified = 1 ORDER BY city');
        $markers = [];
        foreach ($tailors as $tailor) {
            if (!$tailor['latitude'] || !$tailor['longitude']) {
                continue;
            }
            $meta = 'Mulai ' . format_rupiah((int) $tailor['min_price']);
            if ($tailor['distance_km'] !== null) {
                $meta .= ' · ' . $tailor['distance_km'] . ' km';
            }
            $markers[] = [
                'lat' => (float) $tailor['latitude'],
                'lng' => (float) $tailor['longitude'],
                'name' => $tailor['business_name'],
                'meta' => $meta,
                'url' => url('/penjahit/' . $tailor['id']),
            ];
        }

        View::render('pages/search', [
            'title' => 'Cari penjahit — Jahit-In',
            'tailors' => $tailors,
            'filters' => $filters,
            'cities' => $cities,
            'markersJson' => json_encode($markers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?: '[]',
            'useMap' => true,
            'authUser' => Auth::user(),
        ]);
    }
}
