-- ============================================================================
-- Griya Jaya Realty — Sistem Informasi Penjualan Rumah
-- Standalone MySQL 8.0+ Reference Schema (Auto-migrated by database/bootstrap.php)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS griya_jaya
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE griya_jaya;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(40) NOT NULL DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'customer' COMMENT 'admin | agent | customer',
    avatar_initials VARCHAR(5) NOT NULL DEFAULT 'GJ',
    title VARCHAR(100) NOT NULL DEFAULT 'Klien Terdaftar',
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS properties (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL UNIQUE,
    slug VARCHAR(180) NOT NULL UNIQUE,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(60) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'available' COMMENT 'available | booked | sold',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    price BIGINT UNSIGNED NOT NULL,
    location_city VARCHAR(80) NOT NULL,
    location_district VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    land_area INT NOT NULL DEFAULT 0,
    building_area INT NOT NULL DEFAULT 0,
    bedrooms INT NOT NULL DEFAULT 3,
    bathrooms INT NOT NULL DEFAULT 2,
    carports INT NOT NULL DEFAULT 2,
    floors INT NOT NULL DEFAULT 2,
    certificate VARCHAR(20) NOT NULL DEFAULT 'SHM',
    electricity_watt INT NOT NULL DEFAULT 4400,
    year_built INT NOT NULL DEFAULT 2025,
    facing VARCHAR(40) NOT NULL DEFAULT 'Utara',
    description TEXT NOT NULL,
    features_json TEXT NOT NULL,
    main_image VARCHAR(255) NOT NULL,
    gallery_json TEXT NOT NULL,
    agent_id INT UNSIGNED NULL,
    views_count INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_properties_status_city (status, location_city),
    INDEX idx_properties_price (price),
    CONSTRAINT fk_properties_agent FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_code VARCHAR(50) NOT NULL UNIQUE,
    property_id INT UNSIGNED NOT NULL,
    buyer_id INT UNSIGNED NULL,
    buyer_name VARCHAR(120) NOT NULL,
    buyer_email VARCHAR(160) NOT NULL,
    buyer_phone VARCHAR(40) NOT NULL,
    buyer_nik VARCHAR(30) NOT NULL DEFAULT '',
    payment_method VARCHAR(30) NOT NULL DEFAULT 'kpr' COMMENT 'kpr | cash_keras | cash_bertahap',
    property_price BIGINT UNSIGNED NOT NULL,
    booking_fee BIGINT UNSIGNED NOT NULL DEFAULT 25000000,
    down_payment BIGINT UNSIGNED NOT NULL DEFAULT 0,
    tenor_years INT NOT NULL DEFAULT 15,
    monthly_estimate BIGINT UNSIGNED NOT NULL DEFAULT 0,
    status VARCHAR(30) NOT NULL DEFAULT 'pending' COMMENT 'pending | dp_verified | kpr_process | completed | cancelled',
    payment_proof VARCHAR(255) NULL,
    notes TEXT NULL,
    transaction_date DATE NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_transactions_status_date (status, transaction_date),
    CONSTRAINT fk_transactions_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    CONSTRAINT fk_transactions_buyer FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_visits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NULL,
    visitor_name VARCHAR(120) NOT NULL,
    visitor_email VARCHAR(160) NOT NULL,
    visitor_phone VARCHAR(40) NOT NULL,
    visit_date DATE NOT NULL,
    visit_time VARCHAR(20) NOT NULL,
    notes TEXT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending' COMMENT 'pending | confirmed | completed | cancelled',
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_visits_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    CONSTRAINT fk_visits_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS favorites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    property_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    UNIQUE KEY uniq_user_property (user_id, property_id),
    CONSTRAINT fk_favorites_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_favorites_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS inquiries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    subject VARCHAR(160) NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'unread' COMMENT 'unread | replied',
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
