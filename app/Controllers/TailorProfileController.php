<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\Service;
use App\Models\Tailor;
use App\Services\OrderPolicy;

class TailorProfileController extends Controller
{
    public function show(string $id): void
    {
        $tailor = Tailor::find((int) $id);
        if (!$tailor || !$tailor['is_verified'] || $tailor['verification_status'] !== 'approved' || $tailor['user_status'] !== 'aktif') {
            $this->notFound('Penjahit tidak ditemukan');
        }

        $lat = Request::has('lat') ? Request::float('lat') : null;
        $lng = Request::has('lng') ? Request::float('lng') : null;
        $distance = OrderPolicy::distanceKm($lat, $lng, (float) $tailor['latitude'], (float) $tailor['longitude']);

        $user = Auth::user();
        if ($distance === null && $user && $user['role'] === 'customer') {
            $profile = \App\Core\Database::fetch('SELECT latitude, longitude FROM customer_profiles WHERE user_id = ?', [$user['id']]);
            if ($profile) {
                $distance = OrderPolicy::distanceKm(
                    (float) ($profile['latitude'] ?? 0),
                    (float) ($profile['longitude'] ?? 0),
                    (float) $tailor['latitude'],
                    (float) $tailor['longitude']
                );
            }
        }

        $services = Service::forTailor((int) $tailor['id'], true);
        $portfolios = Portfolio::forTailor((int) $tailor['id']);
        $reviews = Review::forTailor((int) $tailor['user_id'], 12);

        View::render('pages/tailor', [
            'title' => $tailor['business_name'] . ' — Jahit-In',
            'tailor' => $tailor,
            'services' => $services,
            'portfolios' => $portfolios,
            'reviews' => $reviews,
            'distance' => $distance,
            'markerJson' => json_encode([[
                'lat' => (float) $tailor['latitude'],
                'lng' => (float) $tailor['longitude'],
                'name' => $tailor['business_name'],
                'meta' => $tailor['city'],
                'url' => url('/penjahit/' . $tailor['id']),
            ]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
            'useMap' => true,
        ]);
    }
}
