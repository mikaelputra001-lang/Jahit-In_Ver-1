SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','tailor','admin') NOT NULL DEFAULT 'customer',
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    avatar_path VARCHAR(255) DEFAULT NULL,
    email_verified_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role (role, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS customer_profiles (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    address VARCHAR(255) DEFAULT NULL,
    city VARCHAR(120) DEFAULT NULL,
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_customer_profiles_user (user_id),
    CONSTRAINT fk_customer_profiles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS measurements (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_id BIGINT UNSIGNED NOT NULL,
    label VARCHAR(80) NOT NULL DEFAULT 'Ukuran utama',
    chest DECIMAL(5,1) DEFAULT NULL,
    waist DECIMAL(5,1) DEFAULT NULL,
    hips DECIMAL(5,1) DEFAULT NULL,
    shoulder DECIMAL(5,1) DEFAULT NULL,
    sleeve_length DECIMAL(5,1) DEFAULT NULL,
    garment_length DECIMAL(5,1) DEFAULT NULL,
    notes VARCHAR(500) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_measurements_customer (customer_id),
    CONSTRAINT fk_measurements_customer FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tailors (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    business_name VARCHAR(150) NOT NULL,
    description TEXT DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    city VARCHAR(120) NOT NULL DEFAULT 'Yogyakarta',
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    service_radius_km DECIMAL(5,1) NOT NULL DEFAULT 5.0,
    availability ENUM('buka','penuh','tutup') NOT NULL DEFAULT 'buka',
    working_hours VARCHAR(150) DEFAULT NULL,
    visit_mode TINYINT(1) NOT NULL DEFAULT 0,
    visit_radius_km DECIMAL(5,1) NOT NULL DEFAULT 5.0,
    visit_active TINYINT(1) NOT NULL DEFAULT 0,
    visit_tools VARCHAR(255) DEFAULT NULL,
    is_verified TINYINT(1) NOT NULL DEFAULT 0,
    verification_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    verification_note VARCHAR(500) DEFAULT NULL,
    verified_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tailors_user (user_id),
    KEY idx_tailors_verified (is_verified, availability, city),
    KEY idx_tailors_visit (visit_mode, visit_active),
    CONSTRAINT fk_tailors_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tailor_documents (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    tailor_id BIGINT UNSIGNED NOT NULL,
    type ENUM('identitas','tempat_usaha') NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    original_name VARCHAR(190) DEFAULT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_tailor_documents_tailor (tailor_id),
    CONSTRAINT fk_tailor_documents_tailor FOREIGN KEY (tailor_id) REFERENCES tailors (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS services (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    tailor_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    category ENUM('permak','jahit_baru') NOT NULL,
    description VARCHAR(500) DEFAULT NULL,
    price_min INT UNSIGNED NOT NULL,
    price_max INT UNSIGNED NOT NULL,
    estimated_days SMALLINT UNSIGNED NOT NULL DEFAULT 3,
    fabric_schemes JSON DEFAULT NULL,
    work_schemes JSON DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_services_tailor (tailor_id, is_active),
    KEY idx_services_category (category, is_active),
    CONSTRAINT fk_services_tailor FOREIGN KEY (tailor_id) REFERENCES tailors (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolios (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    tailor_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    description VARCHAR(500) DEFAULT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_portfolios_tailor (tailor_id),
    CONSTRAINT fk_portfolios_tailor FOREIGN KEY (tailor_id) REFERENCES tailors (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS service_requests (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    category ENUM('permak','jahit_baru') NOT NULL,
    description TEXT NOT NULL,
    general_location VARCHAR(190) NOT NULL,
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    budget_min INT UNSIGNED DEFAULT NULL,
    budget_max INT UNSIGNED DEFAULT NULL,
    deadline DATE DEFAULT NULL,
    fabric_source ENUM('pelanggan','penjahit') NOT NULL DEFAULT 'pelanggan',
    work_scope ENUM('jahit_saja','pola_potong_jahit') NOT NULL DEFAULT 'pola_potong_jahit',
    measurement_id BIGINT UNSIGNED DEFAULT NULL,
    status ENUM('terbuka','ditutup','selesai') NOT NULL DEFAULT 'terbuka',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_service_requests_status (status, category),
    KEY idx_service_requests_customer (customer_id),
    CONSTRAINT fk_service_requests_customer FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_service_requests_measurement FOREIGN KEY (measurement_id) REFERENCES measurements (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS quotes (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    request_id BIGINT UNSIGNED NOT NULL,
    tailor_id BIGINT UNSIGNED NOT NULL,
    price INT UNSIGNED NOT NULL,
    estimated_days SMALLINT UNSIGNED NOT NULL DEFAULT 3,
    notes VARCHAR(500) DEFAULT NULL,
    status ENUM('diajukan','dipilih','ditolak') NOT NULL DEFAULT 'diajukan',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_quotes_request_tailor (request_id, tailor_id),
    KEY idx_quotes_tailor (tailor_id, status),
    CONSTRAINT fk_quotes_request FOREIGN KEY (request_id) REFERENCES service_requests (id) ON DELETE CASCADE,
    CONSTRAINT fk_quotes_tailor FOREIGN KEY (tailor_id) REFERENCES tailors (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(30) NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    tailor_id BIGINT UNSIGNED NOT NULL,
    service_id BIGINT UNSIGNED DEFAULT NULL,
    request_id BIGINT UNSIGNED DEFAULT NULL,
    quote_id BIGINT UNSIGNED DEFAULT NULL,
    category ENUM('permak','jahit_baru') NOT NULL,
    type ENUM('antar','datang') NOT NULL DEFAULT 'antar',
    fabric_source ENUM('pelanggan','penjahit') NOT NULL,
    work_scope ENUM('jahit_saja','pola_potong_jahit') NOT NULL,
    measurement_id BIGINT UNSIGNED DEFAULT NULL,
    measurements_snapshot JSON DEFAULT NULL,
    reference_image VARCHAR(255) DEFAULT NULL,
    fabric_photo VARCHAR(255) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    proposed_price INT UNSIGNED DEFAULT NULL,
    proposed_days SMALLINT UNSIGNED DEFAULT NULL,
    proposed_note VARCHAR(500) DEFAULT NULL,
    agreed_price INT UNSIGNED DEFAULT NULL,
    deposit_amount INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('menunggu_konfirmasi','menunggu_persetujuan','menunggu_dp','dikerjakan','siap','selesai','ditolak','dibatalkan','sengketa') NOT NULL DEFAULT 'menunggu_konfirmasi',
    rejection_reason VARCHAR(500) DEFAULT NULL,
    due_date DATE DEFAULT NULL,
    accepted_at DATETIME DEFAULT NULL,
    approved_at DATETIME DEFAULT NULL,
    completed_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_orders_code (code),
    UNIQUE KEY uq_orders_quote (quote_id),
    KEY idx_orders_customer (customer_id, status),
    KEY idx_orders_tailor (tailor_id, status),
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT fk_orders_tailor FOREIGN KEY (tailor_id) REFERENCES tailors (id) ON DELETE RESTRICT,
    CONSTRAINT fk_orders_service FOREIGN KEY (service_id) REFERENCES services (id) ON DELETE SET NULL,
    CONSTRAINT fk_orders_request FOREIGN KEY (request_id) REFERENCES service_requests (id) ON DELETE SET NULL,
    CONSTRAINT fk_orders_quote FOREIGN KEY (quote_id) REFERENCES quotes (id) ON DELETE SET NULL,
    CONSTRAINT fk_orders_measurement FOREIGN KEY (measurement_id) REFERENCES measurements (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_progress (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    stage ENUM('diukur','dipotong','dijahit','finishing','siap') NOT NULL,
    notes VARCHAR(500) DEFAULT NULL,
    photo_path VARCHAR(255) DEFAULT NULL,
    created_by BIGINT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_order_progress_order (order_id, created_at),
    CONSTRAINT fk_order_progress_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_order_progress_user FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_revisions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    notes TEXT NOT NULL,
    photo_path VARCHAR(255) DEFAULT NULL,
    status ENUM('diminta','dikerjakan','selesai') NOT NULL DEFAULT 'diminta',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_order_revisions_order (order_id),
    CONSTRAINT fk_order_revisions_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_order_revisions_customer FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS home_visits (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(30) NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    tailor_id BIGINT UNSIGNED NOT NULL,
    purpose ENUM('ukur_badan','ambil_pakaian','permak_di_tempat') NOT NULL,
    address VARCHAR(255) NOT NULL,
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    schedule_at DATETIME NOT NULL,
    distance_km DECIMAL(6,1) DEFAULT NULL,
    visit_fee INT UNSIGNED NOT NULL,
    service_estimate_min INT UNSIGNED DEFAULT NULL,
    service_estimate_max INT UNSIGNED DEFAULT NULL,
    final_service_fee INT UNSIGNED DEFAULT NULL,
    arrival_code VARCHAR(10) NOT NULL,
    status ENUM('mencari','diterima','dalam_perjalanan','tiba','dikerjakan','menunggu_pembayaran','selesai','ditolak','dibatalkan') NOT NULL DEFAULT 'mencari',
    notes VARCHAR(500) DEFAULT NULL,
    accepted_at DATETIME DEFAULT NULL,
    completed_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_home_visits_code (code),
    KEY idx_home_visits_customer (customer_id, status),
    KEY idx_home_visits_tailor (tailor_id, status),
    CONSTRAINT fk_home_visits_customer FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_home_visits_tailor FOREIGN KEY (tailor_id) REFERENCES tailors (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payments (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id BIGINT UNSIGNED DEFAULT NULL,
    visit_id BIGINT UNSIGNED DEFAULT NULL,
    type ENUM('dp','pelunasan','kunjungan') NOT NULL,
    amount INT UNSIGNED NOT NULL,
    method ENUM('qris','ewallet','va','mock') NOT NULL DEFAULT 'mock',
    status ENUM('menunggu','berhasil','gagal','dikembalikan') NOT NULL DEFAULT 'menunggu',
    provider_ref VARCHAR(120) DEFAULT NULL,
    paid_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_payments_order (order_id, status),
    KEY idx_payments_visit (visit_id, status),
    CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_payments_visit FOREIGN KEY (visit_id) REFERENCES home_visits (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payouts (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    tailor_id BIGINT UNSIGNED NOT NULL,
    order_id BIGINT UNSIGNED NOT NULL,
    amount INT UNSIGNED NOT NULL,
    commission INT UNSIGNED NOT NULL,
    status ENUM('tertahan','dicairkan') NOT NULL DEFAULT 'tertahan',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    paid_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_payouts_order (order_id),
    KEY idx_payouts_tailor (tailor_id, status),
    CONSTRAINT fk_payouts_tailor FOREIGN KEY (tailor_id) REFERENCES tailors (id) ON DELETE CASCADE,
    CONSTRAINT fk_payouts_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    sender_id BIGINT UNSIGNED NOT NULL,
    body TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    read_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_messages_order (order_id, id),
    CONSTRAINT fk_messages_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_messages_sender FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reviews (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    reviewer_id BIGINT UNSIGNED NOT NULL,
    reviewee_id BIGINT UNSIGNED NOT NULL,
    reviewer_role ENUM('customer','tailor') NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment VARCHAR(1000) DEFAULT NULL,
    photo_path VARCHAR(255) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_reviews_order_reviewer (order_id, reviewer_id),
    KEY idx_reviews_reviewee (reviewee_id, reviewer_role),
    CONSTRAINT fk_reviews_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_reviewer FOREIGN KEY (reviewer_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_reviewee FOREIGN KEY (reviewee_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    body VARCHAR(500) NOT NULL,
    link VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_notifications_user (user_id, is_read, created_at),
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS disputes (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    opened_by BIGINT UNSIGNED NOT NULL,
    reason VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    evidence_path VARCHAR(255) DEFAULT NULL,
    status ENUM('terbuka','diproses','selesai') NOT NULL DEFAULT 'terbuka',
    resolution TEXT DEFAULT NULL,
    refund_amount INT UNSIGNED DEFAULT NULL,
    resolved_by BIGINT UNSIGNED DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_disputes_status (status),
    KEY idx_disputes_order (order_id),
    CONSTRAINT fk_disputes_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_disputes_opener FOREIGN KEY (opened_by) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_disputes_resolver FOREIGN KEY (resolved_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
    `key` VARCHAR(80) NOT NULL,
    `value` VARCHAR(500) NOT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
