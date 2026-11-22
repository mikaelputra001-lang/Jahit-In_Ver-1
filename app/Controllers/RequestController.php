<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Validator;
use App\Core\View;
use App\Models\Measurement;
use App\Models\ServiceRequest;
use App\Services\RequestService;
use RuntimeException;

class RequestController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireRole('customer');
        View::render('requests/index', [
            'title' => 'Permintaan jahit — Jahit-In',
            'requests' => ServiceRequest::forCustomer((int) $user['id']),
        ]);
    }

    public function create(): void
    {
        $user = Auth::requireRole('customer');
        View::render('requests/create', [
            'title' => 'Buat permintaan jahit — Jahit-In',
            'measurements' => Measurement::forCustomer((int) $user['id']),
            'useMap' => true,
        ]);
    }

    public function store(): void
    {
        $user = Auth::requireRole('customer');
        $data = [
            'title' => Request::string('title'),
            'category' => Request::string('category', 'jahit_baru'),
            'description' => Request::string('description'),
            'general_location' => Request::string('general_location'),
            'budget_min' => Request::string('budget_min'),
            'budget_max' => Request::string('budget_max'),
            'deadline' => Request::string('deadline'),
            'fabric_source' => Request::string('fabric_source', 'pelanggan'),
            'work_scope' => Request::string('work_scope', 'pola_potong_jahit'),
            'measurement_id' => Request::string('measurement_id'),
        ];

        $errors = Validator::validate($data, [
            'title' => 'required|minlen:5|maxlen:150',
            'category' => 'required|in:permak,jahit_baru',
            'description' => 'required|minlen:20|maxlen:3000',
            'general_location' => 'required|maxlen:190',
            'fabric_source' => 'required|in:pelanggan,penjahit',
            'work_scope' => 'required|in:jahit_saja,pola_potong_jahit',
        ], [
            'title' => 'Judul permintaan',
            'category' => 'Kategori',
            'description' => 'Deskripsi kebutuhan',
            'general_location' => 'Lokasi umum',
            'fabric_source' => 'Sumber bahan',
            'work_scope' => 'Lingkup pekerjaan',
        ]);

        foreach (['budget_min' => 'Anggaran minimum', 'budget_max' => 'Anggaran maksimum'] as $field => $label) {
            if ($data[$field] !== '') {
                if (!is_numeric($data[$field]) || (int) $data[$field] < 1000) {
                    $errors[$field] = $label . ' minimal Rp1.000.';
                }
            }
        }
        if (!isset($errors['budget_min']) && !isset($errors['budget_max']) && $data['budget_min'] !== '' && $data['budget_max'] !== '' && (int) $data['budget_min'] > (int) $data['budget_max']) {
            $errors['budget_max'] = 'Anggaran maksimum tidak boleh lebih kecil dari minimum.';
        }
        if ($data['deadline'] !== '' && strtotime($data['deadline']) < strtotime('tomorrow')) {
            $errors['deadline'] = 'Tenggat minimal besok.';
        }

        $measurementId = null;
        if ($data['measurement_id'] !== '') {
            $measurement = Measurement::find((int) $data['measurement_id']);
            if (!$measurement || (int) $measurement['customer_id'] !== (int) $user['id']) {
                $errors['measurement_id'] = 'Ukuran yang dipilih tidak valid.';
            } else {
                $measurementId = (int) $measurement['id'];
            }
        }

        if ($errors) {
            flash('error', reset($errors));
            back('/permintaan/baru');
        }

        $lat = Request::has('latitude') && Request::string('latitude') !== '' ? Request::float('latitude') : null;
        $lng = Request::has('longitude') && Request::string('longitude') !== '' ? Request::float('longitude') : null;
        $now = date('Y-m-d H:i:s');

        $id = ServiceRequest::create([
            'customer_id' => (int) $user['id'],
            'title' => trim($data['title']),
            'category' => $data['category'],
            'description' => trim($data['description']),
            'general_location' => trim($data['general_location']),
            'latitude' => $lat,
            'longitude' => $lng,
            'budget_min' => $data['budget_min'] !== '' ? (int) $data['budget_min'] : null,
            'budget_max' => $data['budget_max'] !== '' ? (int) $data['budget_max'] : null,
            'deadline' => $data['deadline'] ?: null,
            'fabric_source' => $data['fabric_source'],
            'work_scope' => $data['work_scope'],
            'measurement_id' => $measurementId,
            'status' => 'terbuka',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        flash('success', 'Permintaan dibuka. Penjahit terverifikasi di sekitar lokasi dapat mengirim penawaran.');
        redirect('/permintaan/' . $id);
    }

    public function show(string $id): void
    {
        $user = Auth::requireRole('customer');
        $request = ServiceRequest::find((int) $id);
        if (!$request || (int) $request['customer_id'] !== (int) $user['id']) {
            $this->notFound('Permintaan tidak ditemukan');
        }

        View::render('requests/show', [
            'title' => $request['title'] . ' — Jahit-In',
            'request' => $request,
            'quotes' => ServiceRequest::quotes((int) $request['id']),
        ]);
    }

    public function choose(string $id, string $quoteId): void
    {
        $user = Auth::requireRole('customer');
        $request = ServiceRequest::find((int) $id);
        if (!$request || (int) $request['customer_id'] !== (int) $user['id']) {
            $this->notFound('Permintaan tidak ditemukan');
        }
        $quote = \App\Models\Quote::find((int) $quoteId);
        if (!$quote) {
            $this->notFound('Penawaran tidak ditemukan');
        }

        try {
            $orderId = RequestService::chooseQuote($request, $quote, (int) $user['id']);
            flash('success', 'Penawaran dipilih dan pesanan dibuat. Silakan lakukan pembayaran awal.');
            redirect('/pesanan/' . $orderId);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/permintaan/' . $request['id']);
        }
    }

    public function close(string $id): void
    {
        $user = Auth::requireRole('customer');
        $request = ServiceRequest::find((int) $id);
        if (!$request || (int) $request['customer_id'] !== (int) $user['id']) {
            $this->notFound('Permintaan tidak ditemukan');
        }
        try {
            RequestService::close($request, (int) $user['id']);
            flash('success', 'Permintaan ditutup. Penawaran yang belum dipilih otomatis tidak berlaku.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/permintaan/' . $request['id']);
    }
}
