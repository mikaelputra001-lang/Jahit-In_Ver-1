<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Tailor;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirectHome();
        }

        $old = Session::get('_old_login', []);
        Session::forget('_old_login');

        View::render('auth/login', [
            'title' => 'Masuk — Jahit-In',
            'old' => is_array($old) ? $old : [],
        ], 'layouts/auth');
    }

    public function login(): void
    {
        if (Auth::check()) {
            $this->redirectHome();
        }

        $email = mb_strtolower(Request::string('email'));
        $password = (string) Request::input('password', '');
        $errors = Validator::validate(
            ['email' => $email, 'password' => $password],
            ['email' => 'required|email', 'password' => 'required'],
            ['email' => 'Email', 'password' => 'Kata sandi']
        );

        if ($errors) {
            flash('error', reset($errors));
            Session::set('_old_login', ['email' => $email]);
            redirect('/masuk');
        }

        if (!Auth::attempt($email, $password)) {
            flash('error', 'Email atau kata sandi tidak cocok, atau akun sedang tidak aktif.');
            Session::set('_old_login', ['email' => $email]);
            redirect('/masuk');
        }

        $intended = (string) Session::get('intended', '');
        Session::forget('intended');
        flash('success', 'Selamat datang kembali, ' . Auth::user()['name'] . '.');
        if ($intended !== '' && str_starts_with($intended, '/') && !str_starts_with($intended, '//')) {
            redirect($intended);
        }
        $this->redirectHome();
    }

    public function registerForm(): void
    {
        if (Auth::check()) {
            $this->redirectHome();
        }

        $old = Session::get('_old_register', []);
        Session::forget('_old_register');
        $old = is_array($old) ? $old : [];

        View::render('auth/register', [
            'title' => 'Daftar akun — Jahit-In',
            'old' => $old,
            'prefillRole' => $old['role'] ?? (Request::string('peran') === 'tailor' ? 'tailor' : 'customer'),
        ], 'layouts/auth');
    }

    public function register(): void
    {
        $data = [
            'name' => Request::string('name'),
            'email' => mb_strtolower(Request::string('email')),
            'phone' => Request::string('phone'),
            'role' => Request::string('role', 'customer'),
            'password' => (string) Request::input('password', ''),
            'password_confirmation' => (string) Request::input('password_confirmation', ''),
            'business_name' => Request::string('business_name'),
            'city' => Request::string('city', 'Yogyakarta'),
            'address' => Request::string('address'),
            'agree' => Request::string('agree'),
        ];

        $errors = Validator::validate($data, [
            'name' => 'required|minlen:3|maxlen:120',
            'email' => 'required|email|maxlen:190',
            'phone' => 'required|phone',
            'role' => 'required|in:customer,tailor',
            'password' => 'required|password|confirmed',
            'agree' => 'required',
        ], [
            'name' => 'Nama lengkap',
            'email' => 'Email',
            'phone' => 'Nomor HP',
            'role' => 'Jenis akun',
            'password' => 'Kata sandi',
            'agree' => 'Persetujuan syarat',
        ]);

        if ($data['role'] === 'tailor' && mb_strlen($data['business_name']) < 3) {
            $errors['business_name'] = 'Nama usaha jahit wajib diisi minimal 3 karakter.';
        }
        if (User::findByEmail($data['email'])) {
            $errors['email'] = 'Email ini sudah terdaftar. Gunakan email lain atau masuk.';
        }

        if ($errors) {
            flash('error', reset($errors));
            Session::set('_old_register', $data);
            redirect('/daftar');
        }

        $now = date('Y-m-d H:i:s');
        $userId = Database::transaction(function () use ($data, $now): int {
            $userId = User::create([
                'name' => trim($data['name']),
                'email' => $data['email'],
                'phone' => trim($data['phone']),
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role' => $data['role'],
                'status' => 'aktif',
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($data['role'] === 'tailor') {
                Tailor::create([
                    'user_id' => $userId,
                    'business_name' => trim($data['business_name']),
                    'description' => null,
                    'address' => trim($data['address']),
                    'city' => trim($data['city']) ?: 'Yogyakarta',
                    'latitude' => null,
                    'longitude' => null,
                    'service_radius_km' => 5,
                    'availability' => 'buka',
                    'working_hours' => 'Senin–Sabtu, 08.00–17.00',
                    'visit_mode' => 0,
                    'visit_radius_km' => 0,
                    'visit_active' => 0,
                    'is_verified' => 0,
                    'verification_status' => 'pending',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                Database::insert('customer_profiles', [
                    'user_id' => $userId,
                    'address' => trim($data['address']),
                    'city' => trim($data['city']) ?: 'Yogyakarta',
                    'latitude' => null,
                    'longitude' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            return $userId;
        });

        Auth::loginAs($userId);
        flash('success', $data['role'] === 'tailor'
            ? 'Akun penjahit dibuat. Lengkapi profil dan unggah dokumen agar dapat diverifikasi admin.'
            : 'Akun berhasil dibuat. Selamat datang di Jahit-In.');

        if ($data['role'] === 'tailor') {
            redirect('/penjahit/verifikasi');
        }
        redirect('/akun');
    }

    public function logout(): void
    {
        Auth::logout();
        flash('info', 'Anda telah keluar dari akun.');
        redirect('/');
    }

    private function redirectHome(): never
    {
        if (Auth::isAdmin()) {
            redirect('/admin');
        }
        if (Auth::isTailor()) {
            redirect('/penjahit/dashboard');
        }
        if (Auth::isCustomer()) {
            redirect('/pesanan');
        }
        redirect('/');
    }
}
