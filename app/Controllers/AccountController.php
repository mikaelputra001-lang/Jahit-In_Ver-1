<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Validator;
use App\Core\View;
use App\Models\HomeVisit;
use App\Models\Measurement;
use App\Models\Order;
use App\Models\ServiceRequest;
use App\Models\User;

class AccountController extends Controller
{
    public function edit(): void
    {
        $user = Auth::requireRole('customer');
        $profile = Database::fetch('SELECT * FROM customer_profiles WHERE user_id = ?', [$user['id']]) ?? [];
        $stats = [
            'orders' => (int) Database::value('SELECT COUNT(*) FROM orders WHERE customer_id = ?', [$user['id']]),
            'active' => Order::activeCountForCustomer((int) $user['id']),
            'requests' => count(ServiceRequest::forCustomer((int) $user['id'])),
            'visits' => HomeVisit::activeCountForCustomer((int) $user['id']),
        ];

        View::render('account/edit', [
            'title' => 'Akun saya — Jahit-In',
            'user' => $user,
            'profile' => $profile,
            'stats' => $stats,
            'useMap' => true,
        ]);
    }

    public function update(): void
    {
        $user = Auth::requireRole('customer');
        $data = [
            'name' => Request::string('name'),
            'phone' => Request::string('phone'),
            'address' => Request::string('address'),
            'city' => Request::string('city'),
            'latitude' => Request::has('latitude') ? Request::float('latitude') : null,
            'longitude' => Request::has('longitude') ? Request::float('longitude') : null,
        ];

        $errors = Validator::validate($data, [
            'name' => 'required|minlen:3|maxlen:120',
            'phone' => 'required|phone',
            'address' => 'maxlen:255',
            'city' => 'maxlen:120',
        ], [
            'name' => 'Nama lengkap',
            'phone' => 'Nomor HP',
            'address' => 'Alamat',
            'city' => 'Kota',
        ]);

        if ($errors) {
            flash('error', reset($errors));
            back('/akun');
        }

        User::update((int) $user['id'], [
            'name' => trim($data['name']),
            'phone' => trim($data['phone']),
        ]);

        $exists = Database::value('SELECT id FROM customer_profiles WHERE user_id = ?', [$user['id']]);
        $profileData = [
            'address' => trim($data['address']),
            'city' => trim($data['city']) ?: 'Yogyakarta',
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
        ];
        if ($exists) {
            Database::update('customer_profiles', $profileData, 'user_id = ?', [$user['id']]);
        } else {
            $profileData['user_id'] = $user['id'];
            $profileData['created_at'] = date('Y-m-d H:i:s');
            $profileData['updated_at'] = date('Y-m-d H:i:s');
            Database::insert('customer_profiles', $profileData);
        }

        flash('success', 'Profil berhasil diperbarui.');
        redirect('/akun');
    }

    public function password(): void
    {
        $user = Auth::requireRole('customer');
        $current = (string) Request::input('current_password', '');
        $new = (string) Request::input('password', '');
        $confirmation = (string) Request::input('password_confirmation', '');

        if (!password_verify($current, $user['password_hash'])) {
            flash('error', 'Kata sandi saat ini tidak cocok.');
            back('/akun');
        }
        if (mb_strlen($new) < 8) {
            flash('error', 'Kata sandi baru minimal 8 karakter.');
            back('/akun');
        }
        if ($new !== $confirmation) {
            flash('error', 'Konfirmasi kata sandi baru tidak cocok.');
            back('/akun');
        }

        User::update((int) $user['id'], ['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);
        flash('success', 'Kata sandi berhasil diganti.');
        redirect('/akun');
    }

    public function measurements(): void
    {
        $user = Auth::requireRole('customer');
        View::render('account/measurements', [
            'title' => 'Ukuran badan — Jahit-In',
            'measurements' => Measurement::forCustomer((int) $user['id']),
        ]);
    }

    public function storeMeasurement(): void
    {
        $user = Auth::requireRole('customer');
        $data = $this->measurementData();
        if (!$data['label']) {
            flash('error', 'Label ukuran wajib diisi.');
            back('/ukuran');
        }

        $data['customer_id'] = (int) $user['id'];
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        Measurement::create($data);

        flash('success', 'Ukuran badan berhasil disimpan.');
        redirect('/ukuran');
    }

    public function updateMeasurement(string $id): void
    {
        $user = Auth::requireRole('customer');
        $measurement = Measurement::find((int) $id);
        if (!$measurement || (int) $measurement['customer_id'] !== (int) $user['id']) {
            $this->notFound('Ukuran tidak ditemukan');
        }

        $data = $this->measurementData();
        $data['updated_at'] = date('Y-m-d H:i:s');
        Measurement::update((int) $measurement['id'], $data);

        flash('success', 'Ukuran badan diperbarui.');
        redirect('/ukuran');
    }

    public function deleteMeasurement(string $id): void
    {
        $user = Auth::requireRole('customer');
        $measurement = Measurement::find((int) $id);
        if (!$measurement || (int) $measurement['customer_id'] !== (int) $user['id']) {
            $this->notFound('Ukuran tidak ditemukan');
        }

        Measurement::delete((int) $measurement['id']);
        flash('success', 'Ukuran dihapus. Pesanan lama tetap menyimpan salinan ukuran saat pesanan dibuat.');
        redirect('/ukuran');
    }

    private function measurementData(): array
    {
        $numeric = ['chest', 'waist', 'hips', 'shoulder', 'sleeve_length', 'garment_length'];
        $data = [
            'label' => Request::string('label'),
            'notes' => trim(Request::string('notes')) ?: null,
        ];

        foreach ($numeric as $field) {
            $raw = Request::string($field);
            if ($raw === '') {
                $data[$field] = null;
                continue;
            }
            $value = str_replace(',', '.', $raw);
            if (!is_numeric($value) || (float) $value < 10 || (float) $value > 250) {
                flash('error', 'Angka ukuran harus antara 10 dan 250 cm.');
                back('/ukuran');
            }
            $data[$field] = round((float) $value, 1);
        }

        return $data;
    }
}
