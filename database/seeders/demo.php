<?php

// This file is executed by scripts/install.php or scripts/seed.php.
// All records below are clearly labelled DEMO data and must never be
// presented as real tailor profiles, ratings, or transactions.

use App\Core\Database;
use App\Services\OrderPolicy;

$password = password_hash('password123', PASSWORD_DEFAULT);
$now = date('Y-m-d H:i:s');
$today = date('Y-m-d');

$insertUser = static function (string $name, string $email, string $role, ?string $phone = null) use ($password, $now): int {
    return Database::insert('users', [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'password_hash' => $password,
        'role' => $role,
        'status' => 'aktif',
        'email_verified_at' => $now,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
};

$users = [
    'admin' => $insertUser('Admin Jahit-In', 'admin@jahitin.id', 'admin', '081200000001'),
    'rina' => $insertUser('Rina Prameswari', 'rina@jahitin.id', 'customer', '081234567801'),
    'dimas' => $insertUser('Dimas Prakoso', 'dimas@jahitin.id', 'customer', '081234567802'),
    'ayu' => $insertUser('Ayu Lestari', 'ayu@jahitin.id', 'customer', '081234567803'),
    'fajar' => $insertUser('Fajar Nugroho', 'fajar@jahitin.id', 'customer', '081234567804'),
    'laras' => $insertUser('Laras Widya', 'laras@jahitin.id', 'customer', '081234567805'),
    'sari' => $insertUser('Sari Wulandari', 'sari@jahitin.id', 'tailor', '081234567811'),
    'sekar' => $insertUser('Sekar Ayu', 'sekar@jahitin.id', 'tailor', '081234567812'),
    'darto' => $insertUser('Darto Suprapto', 'darto@jahitin.id', 'tailor', '081234567813'),
    'melati' => $insertUser('Melati Kusuma', 'melati@jahitin.id', 'tailor', '081234567814'),
    'narti' => $insertUser('Narti Handayani', 'narti@jahitin.id', 'tailor', '081234567815'),
    'budi' => $insertUser('Budi Santoso', 'budi@jahitin.id', 'tailor', '081234567816'),
];

$customers = [
    'rina' => ['address' => 'Jl. Kaliurang Km. 5, Sleman', 'city' => 'Yogyakarta', 'latitude' => -7.7472000, 'longitude' => 110.3861000],
    'dimas' => ['address' => 'Jl. Prawirotaman No. 18, Mergangsan', 'city' => 'Yogyakarta', 'latitude' => -7.8106000, 'longitude' => 110.3745000],
    'ayu' => ['address' => 'Jl. Affandi, Depok, Sleman', 'city' => 'Yogyakarta', 'latitude' => -7.7823000, 'longitude' => 110.3928000],
    'fajar' => ['address' => 'Jl. Bantul Km. 4, Sewon', 'city' => 'Yogyakarta', 'latitude' => -7.8392000, 'longitude' => 110.3596000],
    'laras' => ['address' => 'Jl. Magelang Km. 6, Mlati', 'city' => 'Yogyakarta', 'latitude' => -7.7351000, 'longitude' => 110.3478000],
];

foreach ($customers as $key => $profile) {
    Database::insert('customer_profiles', [
        'user_id' => $users[$key],
        'address' => $profile['address'],
        'city' => $profile['city'],
        'latitude' => $profile['latitude'],
        'longitude' => $profile['longitude'],
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

$rinaMeasurement = Database::insert('measurements', [
    'customer_id' => $users['rina'],
    'label' => 'Ukuran badan utama',
    'chest' => 88,
    'waist' => 72,
    'hips' => 96,
    'shoulder' => 38,
    'sleeve_length' => 56,
    'garment_length' => 100,
    'notes' => 'Ukuran diambil Februari 2026. Preferensi longgar 2 cm.',
    'created_at' => $now,
    'updated_at' => $now,
]);

Database::insert('measurements', [
    'customer_id' => $users['rina'],
    'label' => 'Kemeja kerja',
    'chest' => 90,
    'waist' => 74,
    'hips' => 98,
    'shoulder' => 38.5,
    'sleeve_length' => 57,
    'garment_length' => 68,
    'notes' => 'Model regular fit, kerah biasa.',
    'created_at' => $now,
    'updated_at' => $now,
]);

$tailorData = [
    'sari' => [
        'business_name' => 'Jahit Bu Sari',
        'description' => 'Melayani permak dan jahit baru untuk kemeja, daster, gamis, dan baju rumahan. Teliti pada detail dan menyediakan layanan ukur di rumah.',
        'address' => 'Jl. Suroto No. 12, Kotabaru',
        'city' => 'Yogyakarta',
        'latitude' => -7.7956000,
        'longitude' => 110.3695000,
        'service_radius_km' => 6.0,
        'availability' => 'buka',
        'working_hours' => 'Senin–Sabtu, 08.00–17.00',
        'visit_mode' => 1,
        'visit_radius_km' => 5.0,
        'visit_active' => 1,
        'visit_tools' => 'Meteran, kapur jahit, jarum, benang, gunting kain',
        'verified' => 1,
        'status' => 'approved',
    ],
    'sekar' => [
        'business_name' => 'Rumah Jahit Sekar',
        'description' => 'Rumah jahit rumahan yang berfokus pada jahit baru dan permak pakaian wanita. Menerima pesanan dari bahan pelanggan maupun bahan sendiri.',
        'address' => 'Jl. Anggajaya No. 8, Condongcatur',
        'city' => 'Yogyakarta',
        'latitude' => -7.7583000,
        'longitude' => 110.4042000,
        'service_radius_km' => 7.5,
        'availability' => 'buka',
        'working_hours' => 'Senin–Jumat, 09.00–18.00',
        'visit_mode' => 1,
        'visit_radius_km' => 6.0,
        'visit_active' => 1,
        'visit_tools' => 'Meteran, contoh kain, buku model',
        'verified' => 1,
        'status' => 'approved',
    ],
    'darto' => [
        'business_name' => 'Permak Pak Darto',
        'description' => 'Spesialis permak celana, rok, resleting, dan perbaikan jahitan. Hasil rapi dan pengerjaan cepat untuk kebutuhan mendesak.',
        'address' => 'Jl. Tirtodipuran No. 44, Mergangsan',
        'city' => 'Yogyakarta',
        'latitude' => -7.8133000,
        'longitude' => 110.3773000,
        'service_radius_km' => 4.0,
        'availability' => 'buka',
        'working_hours' => 'Setiap hari, 08.00–16.00',
        'visit_mode' => 0,
        'visit_radius_km' => 0,
        'visit_active' => 0,
        'visit_tools' => null,
        'verified' => 1,
        'status' => 'approved',
    ],
    'melati' => [
        'business_name' => 'Butik Melati',
        'description' => 'Butik kecil yang menerima jahit baru dengan model sesuai referensi. Fokus pada gamis, daster, dan baju rumahan dengan potongan yang nyaman.',
        'address' => 'Jl. Wates No. 21, Kasihan',
        'city' => 'Bantul',
        'latitude' => -7.8266000,
        'longitude' => 110.3294000,
        'service_radius_km' => 8.0,
        'availability' => 'penuh',
        'working_hours' => 'Selasa–Sabtu, 09.00–17.00',
        'visit_mode' => 1,
        'visit_radius_km' => 5.0,
        'visit_active' => 0,
        'visit_tools' => 'Meteran, buku model, contoh kain',
        'verified' => 1,
        'status' => 'approved',
    ],
    'narti' => [
        'business_name' => 'Jahit Ibu Narti',
        'description' => 'Melayani permak dan jahit sederhana dengan harga bersahabat. Sudah menjahit lebih dari 15 tahun untuk pelanggan di sekitar Sleman.',
        'address' => 'Jl. Turi Km. 2, Sleman',
        'city' => 'Sleman',
        'latitude' => -7.7192000,
        'longitude' => 110.3564000,
        'service_radius_km' => 5.0,
        'availability' => 'buka',
        'working_hours' => 'Senin–Sabtu, 08.00–15.00',
        'visit_mode' => 0,
        'visit_radius_km' => 0,
        'visit_active' => 0,
        'visit_tools' => null,
        'verified' => 1,
        'status' => 'approved',
    ],
    'budi' => [
        'business_name' => 'Jahit Mas Budi',
        'description' => 'Penjahit rumahan di Umbulharjo. Mengajukan verifikasi untuk mulai menerima pesanan melalui Jahit-In.',
        'address' => 'Jl. Kusumanegara No. 5, Umbulharjo',
        'city' => 'Yogyakarta',
        'latitude' => -7.8124000,
        'longitude' => 110.3863000,
        'service_radius_km' => 4.0,
        'availability' => 'buka',
        'working_hours' => 'Senin–Sabtu, 08.00–17.00',
        'visit_mode' => 0,
        'visit_radius_km' => 0,
        'visit_active' => 0,
        'visit_tools' => null,
        'verified' => 0,
        'status' => 'pending',
    ],
];

$tailorIds = [];
foreach ($tailorData as $key => $data) {
    $tailorIds[$key] = Database::insert('tailors', [
        'user_id' => $users[$key],
        'business_name' => $data['business_name'],
        'description' => $data['description'],
        'address' => $data['address'],
        'city' => $data['city'],
        'latitude' => $data['latitude'],
        'longitude' => $data['longitude'],
        'service_radius_km' => $data['service_radius_km'],
        'availability' => $data['availability'],
        'working_hours' => $data['working_hours'],
        'visit_mode' => $data['visit_mode'],
        'visit_radius_km' => $data['visit_radius_km'],
        'visit_active' => $data['visit_active'],
        'visit_tools' => $data['visit_tools'],
        'is_verified' => $data['verified'],
        'verification_status' => $data['status'],
        'verified_at' => $data['verified'] ? $now : null,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

// Documents for the pending tailor show the admin verification workflow.
Database::insert('tailor_documents', [
    'tailor_id' => $tailorIds['budi'],
    'type' => 'identitas',
    'file_path' => 'demo/identitas-demo.pdf',
    'original_name' => 'identitas-demo.pdf',
    'status' => 'pending',
    'created_at' => $now,
]);
Database::insert('tailor_documents', [
    'tailor_id' => $tailorIds['budi'],
    'type' => 'tempat_usaha',
    'file_path' => 'demo/tempat-usaha-demo.svg',
    'original_name' => 'tempat-usaha-demo.svg',
    'status' => 'pending',
    'created_at' => $now,
]);

$privateDemo = base_path('storage/private/demo');
if (!is_dir($privateDemo)) {
    mkdir($privateDemo, 0775, true);
}
if (!is_file($privateDemo . '/identitas-demo.pdf')) {
    file_put_contents($privateDemo . '/identitas-demo.pdf', "%PDF-1.4\n% Demo identity document for Jahit-In development only.\n%%EOF\n");
}
if (!is_file($privateDemo . '/tempat-usaha-demo.svg')) {
    file_put_contents($privateDemo . '/tempat-usaha-demo.svg', '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600"><rect width="800" height="600" fill="#F5E9D2"/><rect x="120" y="180" width="560" height="300" rx="24" fill="#482326"/><rect x="180" y="250" width="440" height="160" rx="12" fill="#D9A441"/><text x="400" y="145" font-family="Georgia,serif" font-size="34" fill="#482326" text-anchor="middle">Foto tempat usaha (demo)</text></svg>');
}

$serviceData = [
    'sari' => [
        ['Permak celana atau rok', 'permak', 'Potong bawah, pengecilan pinggang, atau pembesaran badan.', 10000, 25000, 2, ['pelanggan'], ['jahit_saja']],
        ['Ganti resleting', 'permak', 'Ganti resleting biasa atau resleting celana.', 20000, 30000, 2, ['pelanggan'], ['jahit_saja']],
        ['Jahit kemeja', 'jahit_baru', 'Kemeja kerja atau kemeja santai dengan pola dan potong sesuai ukuran.', 45000, 65000, 5, ['pelanggan', 'penjahit'], ['jahit_saja', 'pola_potong_jahit']],
        ['Jahit gamis', 'jahit_baru', 'Gamis dengan model sederhana hingga model berlayer.', 90000, 150000, 7, ['pelanggan', 'penjahit'], ['jahit_saja', 'pola_potong_jahit']],
        ['Jahit daster', 'jahit_baru', 'Daster rumahan dengan potongan nyaman.', 30000, 50000, 4, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
    ],
    'sekar' => [
        ['Jahit kemeja wanita', 'jahit_baru', 'Kemeja wanita dengan model sesuai referensi.', 50000, 75000, 6, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
        ['Jahit gamis', 'jahit_baru', 'Gamis harian atau acara, termasuk pola dan potong.', 95000, 160000, 8, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
        ['Jahit daster premium', 'jahit_baru', 'Daster dengan bahan pilihan dan finishing rapi.', 40000, 60000, 5, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
        ['Permak pakaian wanita', 'permak', 'Pengecilan, potong bawah, dan perbaikan jahitan.', 15000, 40000, 3, ['pelanggan'], ['jahit_saja']],
    ],
    'darto' => [
        ['Potong bawah celana', 'permak', 'Potong bawah celana atau rok dengan jahitan rapi.', 10000, 15000, 1, ['pelanggan'], ['jahit_saja']],
        ['Ganti resleting celana', 'permak', 'Ganti resleting celana jeans atau kain.', 20000, 30000, 2, ['pelanggan'], ['jahit_saja']],
        ['Perbaikan jahitan lepas', 'permak', 'Menjahit ulang bagian yang lepas atau sobek ringan.', 5000, 10000, 1, ['pelanggan'], ['jahit_saja']],
        ['Pengecilan pinggang', 'permak', 'Pengecilan atau pembesaran pinggang celana dan rok.', 15000, 35000, 2, ['pelanggan'], ['jahit_saja']],
    ],
    'melati' => [
        ['Jahit gamis model', 'jahit_baru', 'Gamis dengan model sesuai referensi dan bahan pilihan.', 100000, 175000, 10, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
        ['Jahit daster', 'jahit_baru', 'Daster rumahan dengan bahan nyaman.', 35000, 55000, 5, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
        ['Jahit baju rumahan', 'jahit_baru', 'Baju rumahan sederhana, pola dan potong termasuk.', 60000, 90000, 7, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
    ],
    'narti' => [
        ['Permak sederhana', 'permak', 'Potong bawah, jahit ulang, atau pengecilan ringan.', 8000, 20000, 2, ['pelanggan'], ['jahit_saja']],
        ['Jahit daster', 'jahit_baru', 'Daster sederhana dengan bahan dari pelanggan.', 30000, 45000, 5, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
        ['Jahit kemeja', 'jahit_baru', 'Kemeja dengan model sederhana.', 45000, 60000, 6, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
    ],
    'budi' => [
        ['Permak celana', 'permak', 'Potong bawah dan pengecilan.', 10000, 20000, 2, ['pelanggan'], ['jahit_saja']],
        ['Jahit kemeja', 'jahit_baru', 'Kemeja pria model reguler.', 45000, 60000, 6, ['pelanggan', 'penjahit'], ['pola_potong_jahit']],
    ],
];

$serviceIds = [];
foreach ($serviceData as $tailorKey => $services) {
    foreach ($services as $service) {
        $serviceIds[$tailorKey][] = Database::insert('services', [
            'tailor_id' => $tailorIds[$tailorKey],
            'name' => $service[0],
            'category' => $service[1],
            'description' => $service[2],
            'price_min' => $service[3],
            'price_max' => $service[4],
            'estimated_days' => $service[5],
            'fabric_schemes' => json_encode($service[6]),
            'work_schemes' => json_encode($service[7]),
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}

$portfolioFiles = ['kemeja.svg', 'gamis.svg', 'daster.svg', 'permak.svg', 'blazer.svg', 'seragam.svg'];
$portfolioTitles = ['Kemeja kerja', 'Gamis model', 'Daster rumahan', 'Permak celana', 'Blazer wanita', 'Seragam keluarga'];
$tailorKeys = array_keys($tailorIds);
foreach ($tailorIds as $key => $tailorId) {
    $offset = array_search($key, $tailorKeys, true) ?: 0;
    for ($i = 0; $i < 3; $i++) {
        $index = ($i + $offset) % count($portfolioFiles);
        Database::insert('portfolios', [
            'tailor_id' => $tailorId,
            'title' => $portfolioTitles[$index],
            'description' => 'Contoh hasil kerja demo. Bukan portofolio pelanggan nyata.',
            'image_path' => 'assets/img/portfolios/' . $portfolioFiles[$index],
            'created_at' => date('Y-m-d H:i:s', strtotime('-' . (5 + $i) . ' days')),
        ]);
    }
}

$orderInsert = static function (array $data) use ($now): int {
    return Database::insert('orders', array_merge([
        'created_at' => $now,
        'updated_at' => $now,
    ], $data));
};

$progressInsert = static function (int $orderId, string $stage, string $notes, int $createdBy, string $when, ?string $photo = null): void {
    Database::insert('order_progress', [
        'order_id' => $orderId,
        'stage' => $stage,
        'notes' => $notes,
        'photo_path' => $photo,
        'created_by' => $createdBy,
        'created_at' => $when,
    ]);
};

$paymentInsert = static function (array $data) use ($now): int {
    return Database::insert('payments', array_merge(['created_at' => $now], $data));
};

$addCompletedOrder = static function (
    int $customerId,
    string $tailorKey,
    int $serviceId,
    string $category,
    string $fabric,
    string $scope,
    int $price,
    string $completedAt,
    int $rating,
    string $comment,
    int $reviewerId,
    int $revieweeId,
    ?int $measurementId,
    array $measurement
) use ($orderInsert, $progressInsert, $paymentInsert, $tailorIds, $users): int {
    $tailorId = $tailorIds[$tailorKey];
    $orderId = $orderInsert([
        'code' => OrderPolicy::orderCode(),
        'customer_id' => $customerId,
        'tailor_id' => $tailorId,
        'service_id' => $serviceId,
        'category' => $category,
        'type' => 'antar',
        'fabric_source' => $fabric,
        'work_scope' => $scope,
        'measurement_id' => $measurementId,
        'measurements_snapshot' => json_encode($measurement),
        'notes' => 'Data demo untuk memperlihatkan riwayat pesanan dan ulasan.',
        'proposed_price' => $price,
        'proposed_days' => 5,
        'agreed_price' => $price,
        'deposit_amount' => $price,
        'status' => 'selesai',
        'accepted_at' => date('Y-m-d H:i:s', strtotime($completedAt . ' -8 days')),
        'approved_at' => date('Y-m-d H:i:s', strtotime($completedAt . ' -7 days')),
        'completed_at' => $completedAt,
        'due_date' => date('Y-m-d', strtotime($completedAt . ' -1 day')),
        'created_at' => date('Y-m-d H:i:s', strtotime($completedAt . ' -9 days')),
        'updated_at' => $completedAt,
    ]);
    $paymentInsert([
        'order_id' => $orderId,
        'type' => 'dp',
        'amount' => $price,
        'method' => 'qris',
        'status' => 'berhasil',
        'provider_ref' => 'DEMO-' . strtoupper(bin2hex(random_bytes(4))),
        'paid_at' => date('Y-m-d H:i:s', strtotime($completedAt . ' -6 days')),
    ]);
    foreach (['diukur', 'dipotong', 'dijahit', 'finishing', 'siap'] as $i => $stage) {
        $progressInsert($orderId, $stage, 'Progres demo tahap ' . $stage . '.', $users[$tailorKey], date('Y-m-d H:i:s', strtotime($completedAt . ' -' . (5 - $i) . ' days')));
    }
    Database::insert('reviews', [
        'order_id' => $orderId,
        'reviewer_id' => $reviewerId,
        'reviewee_id' => $revieweeId,
        'reviewer_role' => 'customer',
        'rating' => $rating,
        'comment' => $comment,
        'created_at' => date('Y-m-d H:i:s', strtotime($completedAt . ' +1 day')),
    ]);
    Database::insert('payouts', [
        'tailor_id' => $tailorId,
        'order_id' => $orderId,
        'amount' => OrderPolicy::tailorNet($price),
        'commission' => OrderPolicy::commissionAmount($price),
        'status' => 'dicairkan',
        'created_at' => $completedAt,
        'paid_at' => date('Y-m-d H:i:s', strtotime($completedAt . ' +2 days')),
    ]);
    return $orderId;
};

$rinaSizes = ['chest' => 88, 'waist' => 72, 'hips' => 96, 'shoulder' => 38, 'sleeve_length' => 56, 'garment_length' => 100];
$dimasSizes = ['chest' => 102, 'waist' => 86, 'hips' => 100, 'shoulder' => 44, 'sleeve_length' => 60, 'garment_length' => 74];
$femaleSizes = ['chest' => 86, 'waist' => 70, 'hips' => 94, 'shoulder' => 37, 'sleeve_length' => 55, 'garment_length' => 98];
$maleSizes = ['chest' => 100, 'waist' => 84, 'hips' => 98, 'shoulder' => 43, 'sleeve_length' => 59, 'garment_length' => 73];

$addCompletedOrder($users['rina'], 'darto', $serviceIds['darto'][0], 'permak', 'pelanggan', 'jahit_saja', 25000, date('Y-m-d H:i:s', strtotime('-4 days')), 5, 'Potongan celana rapi dan selesai lebih cepat dari perkiraan. Komunikasinya juga jelas.', $users['rina'], $users['darto'], $rinaMeasurement, $rinaSizes);
$addCompletedOrder($users['dimas'], 'sari', $serviceIds['sari'][2], 'jahit_baru', 'penjahit', 'pola_potong_jahit', 60000, date('Y-m-d H:i:s', strtotime('-12 days')), 4, 'Kemeja nyaman dipakai. Ada sedikit penyesuaian di bagian lengan, tetapi proses revisinya cepat.', $users['dimas'], $users['sari'], null, $dimasSizes);
$addCompletedOrder($users['ayu'], 'sari', $serviceIds['sari'][3], 'jahit_baru', 'pelanggan', 'pola_potong_jahit', 120000, date('Y-m-d H:i:s', strtotime('-22 days')), 5, 'Hasil gamis sesuai referensi. Ukuran pas dan jahitan rapi.', $users['ayu'], $users['sari'], null, $femaleSizes);
$addCompletedOrder($users['fajar'], 'darto', $serviceIds['darto'][1], 'permak', 'pelanggan', 'jahit_saja', 25000, date('Y-m-d H:i:s', strtotime('-18 days')), 4, 'Resleting diganti dengan rapi. Tempatnya mudah dijangkau.', $users['fajar'], $users['darto'], null, $maleSizes);
$addCompletedOrder($users['laras'], 'melati', $serviceIds['melati'][0], 'jahit_baru', 'penjahit', 'pola_potong_jahit', 135000, date('Y-m-d H:i:s', strtotime('-15 days')), 5, 'Gamisnya cantik dan nyaman. Penjahit sabar saat konsultasi model.', $users['laras'], $users['melati'], null, $femaleSizes);
$addCompletedOrder($users['dimas'], 'sekar', $serviceIds['sekar'][0], 'jahit_baru', 'pelanggan', 'pola_potong_jahit', 65000, date('Y-m-d H:i:s', strtotime('-9 days')), 5, 'Kemeja wanita untuk hadiah, hasilnya memuaskan dan selesai tepat waktu.', $users['dimas'], $users['sekar'], null, $femaleSizes);
$addCompletedOrder($users['ayu'], 'narti', $serviceIds['narti'][0], 'permak', 'pelanggan', 'jahit_saja', 15000, date('Y-m-d H:i:s', strtotime('-6 days')), 4, 'Permak cepat dan harga sesuai perkiraan awal.', $users['ayu'], $users['narti'], null, $femaleSizes);

$activeOrder = $orderInsert([
    'code' => OrderPolicy::orderCode(),
    'customer_id' => $users['rina'],
    'tailor_id' => $tailorIds['sari'],
    'service_id' => $serviceIds['sari'][2],
    'category' => 'jahit_baru',
    'type' => 'antar',
    'fabric_source' => 'penjahit',
    'work_scope' => 'pola_potong_jahit',
    'measurement_id' => $rinaMeasurement,
    'measurements_snapshot' => json_encode($rinaSizes),
    'reference_image' => 'assets/img/portfolios/kemeja.svg',
    'notes' => 'Kemeja kerja lengan panjang, kerah biasa, warna netral. Mohon ukuran tidak terlalu ketat.',
    'proposed_price' => 60000,
    'proposed_days' => 6,
    'proposed_note' => 'Termasuk bahan katun dan penyesuaian kecil setelah fitting.',
    'agreed_price' => 60000,
    'deposit_amount' => 18000,
    'status' => 'dikerjakan',
    'due_date' => date('Y-m-d', strtotime('+4 days')),
    'accepted_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
    'approved_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-4 days')),
    'updated_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
]);
$paymentInsert([
    'order_id' => $activeOrder,
    'type' => 'dp',
    'amount' => 18000,
    'method' => 'qris',
    'status' => 'berhasil',
    'provider_ref' => 'DEMO-DP-001',
    'paid_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
]);
$progressInsert($activeOrder, 'diukur', 'Ukuran badan dikonfirmasi ulang saat pengambilan bahan.', $users['sari'], date('Y-m-d H:i:s', strtotime('-2 days')));
$progressInsert($activeOrder, 'dipotong', 'Pola sudah dipotong dan siap dijahit.', $users['sari'], date('Y-m-d H:i:s', strtotime('-1 day')));
Database::insert('messages', [
    'order_id' => $activeOrder,
    'sender_id' => $users['sari'],
    'body' => 'Halo Bu Rina, bahan sudah dipotong. Warna benang menyesuaikan kain, ya.',
    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
]);
Database::insert('messages', [
    'order_id' => $activeOrder,
    'sender_id' => $users['rina'],
    'body' => 'Baik Bu Sari, terima kasih informasinya. Saya tunggu kabar berikutnya.',
    'created_at' => date('Y-m-d H:i:s', strtotime('-20 hours')),
]);

$waitingApproval = $orderInsert([
    'code' => OrderPolicy::orderCode(),
    'customer_id' => $users['rina'],
    'tailor_id' => $tailorIds['sekar'],
    'service_id' => $serviceIds['sekar'][1],
    'category' => 'jahit_baru',
    'type' => 'antar',
    'fabric_source' => 'pelanggan',
    'work_scope' => 'pola_potong_jahit',
    'measurement_id' => $rinaMeasurement,
    'measurements_snapshot' => json_encode($rinaSizes),
    'reference_image' => 'assets/img/portfolios/gamis.svg',
    'notes' => 'Gamis bahan sendiri, model sederhana dengan lengan panjang. Bahan sudah diserahkan saat konsultasi.',
    'proposed_price' => 120000,
    'proposed_days' => 8,
    'proposed_note' => 'Harga final termasuk pola, potong, jahit, dan satu kali revisi.',
    'status' => 'menunggu_persetujuan',
    'accepted_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
    'updated_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
]);

$readyOrder = $orderInsert([
    'code' => OrderPolicy::orderCode(),
    'customer_id' => $users['rina'],
    'tailor_id' => $tailorIds['melati'],
    'service_id' => $serviceIds['melati'][1],
    'category' => 'jahit_baru',
    'type' => 'antar',
    'fabric_source' => 'penjahit',
    'work_scope' => 'pola_potong_jahit',
    'measurement_id' => $rinaMeasurement,
    'measurements_snapshot' => json_encode($rinaSizes),
    'notes' => 'Daster rumahan bahan katun, panjang semata kaki.',
    'proposed_price' => 45000,
    'proposed_days' => 5,
    'agreed_price' => 45000,
    'deposit_amount' => 13500,
    'status' => 'siap',
    'due_date' => $today,
    'accepted_at' => date('Y-m-d H:i:s', strtotime('-6 days')),
    'approved_at' => date('Y-m-d H:i:s', strtotime('-6 days')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-7 days')),
    'updated_at' => $now,
]);
$paymentInsert([
    'order_id' => $readyOrder,
    'type' => 'dp',
    'amount' => 13500,
    'method' => 'ewallet',
    'status' => 'berhasil',
    'provider_ref' => 'DEMO-DP-002',
    'paid_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
]);
foreach (['diukur', 'dipotong', 'dijahit', 'finishing', 'siap'] as $i => $stage) {
    $progressInsert($readyOrder, $stage, 'Progres demo tahap ' . $stage . '.', $users['melati'], date('Y-m-d H:i:s', strtotime('-' . (5 - $i) . ' days')));
}

$waitingPayment = $orderInsert([
    'code' => OrderPolicy::orderCode(),
    'customer_id' => $users['rina'],
    'tailor_id' => $tailorIds['narti'],
    'service_id' => $serviceIds['narti'][0],
    'category' => 'permak',
    'type' => 'antar',
    'fabric_source' => 'pelanggan',
    'work_scope' => 'jahit_saja',
    'measurement_id' => null,
    'measurements_snapshot' => json_encode([]),
    'notes' => 'Permak dua kemeja: potong lengan dan kecilkan badan.',
    'proposed_price' => 30000,
    'proposed_days' => 3,
    'agreed_price' => 30000,
    'deposit_amount' => 30000,
    'status' => 'menunggu_dp',
    'due_date' => date('Y-m-d', strtotime('+3 days')),
    'accepted_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
    'approved_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
    'updated_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
]);

$disputeOrder = $orderInsert([
    'code' => OrderPolicy::orderCode(),
    'customer_id' => $users['dimas'],
    'tailor_id' => $tailorIds['narti'],
    'service_id' => $serviceIds['narti'][2],
    'category' => 'jahit_baru',
    'type' => 'antar',
    'fabric_source' => 'pelanggan',
    'work_scope' => 'pola_potong_jahit',
    'measurements_snapshot' => json_encode($dimasSizes),
    'notes' => 'Kemeja bahan sendiri. Terdapat perbedaan ukuran pada bagian bahu.',
    'proposed_price' => 55000,
    'proposed_days' => 5,
    'agreed_price' => 55000,
    'deposit_amount' => 16500,
    'status' => 'sengketa',
    'due_date' => date('Y-m-d', strtotime('-1 day')),
    'accepted_at' => date('Y-m-d H:i:s', strtotime('-10 days')),
    'approved_at' => date('Y-m-d H:i:s', strtotime('-10 days')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-11 days')),
    'updated_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
]);
$paymentInsert([
    'order_id' => $disputeOrder,
    'type' => 'dp',
    'amount' => 16500,
    'method' => 'va',
    'status' => 'berhasil',
    'provider_ref' => 'DEMO-DP-003',
    'paid_at' => date('Y-m-d H:i:s', strtotime('-9 days')),
]);
Database::insert('disputes', [
    'order_id' => $disputeOrder,
    'opened_by' => $users['dimas'],
    'reason' => 'Ukuran tidak sesuai',
    'description' => 'Bagian bahu terasa lebih sempit dibanding ukuran yang disepakati. Saya sudah menghubungi penjahit dan meminta penyesuaian, tetapi belum ada kesepakatan.',
    'status' => 'terbuka',
    'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
]);

$requestId = Database::insert('service_requests', [
    'customer_id' => $users['rina'],
    'title' => 'Permak tiga kemeja kerja',
    'category' => 'permak',
    'description' => 'Butuh potong lengan dan pengecilan badan untuk tiga kemeja kerja. Salah satu kemeja perlu ganti kancing. Bahan sudah tersedia di rumah.',
    'general_location' => 'Kecamatan Sleman, Yogyakarta',
    'latitude' => -7.7472000,
    'longitude' => 110.3861000,
    'budget_min' => 60000,
    'budget_max' => 100000,
    'deadline' => date('Y-m-d', strtotime('+7 days')),
    'fabric_source' => 'pelanggan',
    'work_scope' => 'jahit_saja',
    'measurement_id' => $rinaMeasurement,
    'status' => 'terbuka',
    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
    'updated_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
]);
Database::insert('quotes', [
    'request_id' => $requestId,
    'tailor_id' => $tailorIds['sari'],
    'price' => 75000,
    'estimated_days' => 4,
    'notes' => 'Bisa dikerjakan minggu ini. Termasuk penggantian kancing dan penyesuaian ringan.',
    'status' => 'diajukan',
    'created_at' => date('Y-m-d H:i:s', strtotime('-20 hours')),
]);
Database::insert('quotes', [
    'request_id' => $requestId,
    'tailor_id' => $tailorIds['sekar'],
    'price' => 85000,
    'estimated_days' => 5,
    'notes' => 'Harga termasuk pengecilan badan dan finishing. Penjemputan bisa diatur terpisah.',
    'status' => 'diajukan',
    'created_at' => date('Y-m-d H:i:s', strtotime('-18 hours')),
]);

$request2 = Database::insert('service_requests', [
    'customer_id' => $users['dimas'],
    'title' => 'Jahit seragam keluarga',
    'category' => 'jahit_baru',
    'description' => 'Butuh dua kemeja pria dan satu daster untuk acara keluarga. Bahan akan disiapkan sendiri, model sederhana.',
    'general_location' => 'Mergangsan, Yogyakarta',
    'latitude' => -7.8106000,
    'longitude' => 110.3745000,
    'budget_min' => 200000,
    'budget_max' => 350000,
    'deadline' => date('Y-m-d', strtotime('+14 days')),
    'fabric_source' => 'pelanggan',
    'work_scope' => 'pola_potong_jahit',
    'measurement_id' => null,
    'status' => 'terbuka',
    'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
    'updated_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
]);
Database::insert('quotes', [
    'request_id' => $request2,
    'tailor_id' => $tailorIds['narti'],
    'price' => 260000,
    'estimated_days' => 10,
    'notes' => 'Bisa mengerjakan dua kemeja dan satu daster. Ukuran diambil di rumah penjahit.',
    'status' => 'diajukan',
    'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
]);

$visitId = Database::insert('home_visits', [
    'code' => 'KJ-' . date('ymd') . '-001',
    'customer_id' => $users['rina'],
    'tailor_id' => $tailorIds['sari'],
    'purpose' => 'ukur_badan',
    'address' => 'Jl. Kaliurang Km. 5, Sleman (detail lokasi terlihat setelah diterima)',
    'latitude' => -7.7472000,
    'longitude' => 110.3861000,
    'schedule_at' => date('Y-m-d H:i:s', strtotime('+1 day 10:00')),
    'distance_km' => 2.4,
    'visit_fee' => 18000,
    'service_estimate_min' => 45000,
    'service_estimate_max' => 65000,
    'arrival_code' => '482913',
    'status' => 'diterima',
    'notes' => 'Mau mengukur badan untuk kemeja kerja.',
    'accepted_at' => date('Y-m-d H:i:s', strtotime('-1 hour')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
    'updated_at' => date('Y-m-d H:i:s', strtotime('-1 hour')),
]);

$visitId2 = Database::insert('home_visits', [
    'code' => 'KJ-' . date('ymd') . '-002',
    'customer_id' => $users['rina'],
    'tailor_id' => $tailorIds['sekar'],
    'purpose' => 'ambil_pakaian',
    'address' => 'Jl. Kaliurang Km. 5, Sleman',
    'latitude' => -7.7472000,
    'longitude' => 110.3861000,
    'schedule_at' => date('Y-m-d H:i:s', strtotime('-2 days 14:00')),
    'distance_km' => 3.8,
    'visit_fee' => 22000,
    'service_estimate_min' => 30000,
    'service_estimate_max' => 50000,
    'final_service_fee' => 45000,
    'arrival_code' => '917204',
    'status' => 'selesai',
    'notes' => 'Penjahit mengambil kain gamis untuk dikerjakan.',
    'accepted_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
    'completed_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
    'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
    'updated_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
]);
$paymentInsert([
    'visit_id' => $visitId2,
    'type' => 'kunjungan',
    'amount' => 67000,
    'method' => 'qris',
    'status' => 'berhasil',
    'provider_ref' => 'DEMO-VISIT-001',
    'paid_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
]);

$settings = [
    'city' => 'Yogyakarta',
    'commission_percent' => '10',
    'visit_base_fee' => '10000',
    'visit_per_km' => '3000',
    'dp_percent' => '30',
    'permak_full_payment_threshold' => '100000',
    'auto_confirm_days' => '3',
    'revision_days' => '7',
];
foreach ($settings as $key => $value) {
    Database::query('INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)', [$key, $value]);
}

$notificationData = [
    [$users['rina'], 'Progres pesanan diperbarui', 'Jahit Bu Sari menandai pesanan kemeja Anda masuk tahap Dipotong.', '/pesanan/' . $activeOrder],
    [$users['rina'], 'Harga final menunggu persetujuan', 'Rumah Jahit Sekar mengirim harga final untuk pesanan gamis Anda.', '/pesanan/' . $waitingApproval],
    [$users['rina'], 'Pesanan siap diambil', 'Daster dari Butik Melati sudah siap. Lengkapi pelunasan untuk mengambil pesanan.', '/pesanan/' . $readyOrder],
    [$users['sari'], 'Pesanan baru menunggu konfirmasi', 'Ada permintaan jahit kemeja dari Rina Prameswari.', '/penjahit/pesanan/' . $activeOrder],
    [$users['admin'], 'Verifikasi penjahit baru', 'Jahit Mas Budi mengirim dokumen untuk diverifikasi.', '/admin/verifikasi/' . $tailorIds['budi']],
];
foreach ($notificationData as $item) {
    Database::insert('notifications', [
        'user_id' => $item[0],
        'title' => $item[1],
        'body' => $item[2],
        'link' => $item[3],
        'is_read' => 0,
        'created_at' => date('Y-m-d H:i:s', strtotime('-' . random_int(1, 20) . ' hours')),
    ]);
}

echo "  - " . count($users) . " akun demo\n";
echo "  - " . count($tailorIds) . " penjahit demo\n";
echo "  - " . array_sum(array_map('count', $serviceIds)) . " layanan demo\n";
echo "  - " . (int) Database::value('SELECT COUNT(*) FROM orders') . " pesanan demo\n";
echo "  - " . (int) Database::value('SELECT COUNT(*) FROM service_requests') . " permintaan terbuka demo\n";
