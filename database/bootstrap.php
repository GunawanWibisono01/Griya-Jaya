<?php
declare(strict_types=1);

/**
 * Automatic idempotent schema initializer and seeder.
 * Supports both MySQL (Railway / XAMPP / Cloud) and SQLite (zero-config fallback).
 */
function bootstrapDatabase(PDO $pdo, string $driver): void
{
    $idCol = $driver === 'mysql'
        ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY'
        : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $fkInt = $driver === 'mysql' ? 'INT UNSIGNED' : 'INTEGER';
    $bigInt = $driver === 'mysql' ? 'BIGINT UNSIGNED' : 'INTEGER';
    $engineSuffix = $driver === 'mysql' ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
            id {$idCol},
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL UNIQUE,
            phone VARCHAR(40) NOT NULL DEFAULT '',
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(20) NOT NULL DEFAULT 'customer',
            avatar_initials VARCHAR(5) NOT NULL DEFAULT 'GJ',
            title VARCHAR(100) NOT NULL DEFAULT 'Klien Terdaftar',
            created_at DATETIME NOT NULL
        ){$engineSuffix}",

        "CREATE TABLE IF NOT EXISTS properties (
            id {$idCol},
            code VARCHAR(40) NOT NULL UNIQUE,
            slug VARCHAR(180) NOT NULL UNIQUE,
            title VARCHAR(180) NOT NULL,
            category VARCHAR(60) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'available',
            is_featured TINYINT(1) NOT NULL DEFAULT 0,
            price {$bigInt} NOT NULL,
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
            agent_id {$fkInt} NULL,
            views_count INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE SET NULL
        ){$engineSuffix}",

        "CREATE TABLE IF NOT EXISTS transactions (
            id {$idCol},
            invoice_code VARCHAR(50) NOT NULL UNIQUE,
            property_id {$fkInt} NOT NULL,
            buyer_id {$fkInt} NULL,
            buyer_name VARCHAR(120) NOT NULL,
            buyer_email VARCHAR(160) NOT NULL,
            buyer_phone VARCHAR(40) NOT NULL,
            buyer_nik VARCHAR(30) NOT NULL DEFAULT '',
            payment_method VARCHAR(30) NOT NULL DEFAULT 'kpr',
            property_price {$bigInt} NOT NULL,
            booking_fee {$bigInt} NOT NULL DEFAULT 25000000,
            down_payment {$bigInt} NOT NULL DEFAULT 0,
            tenor_years INT NOT NULL DEFAULT 15,
            monthly_estimate {$bigInt} NOT NULL DEFAULT 0,
            status VARCHAR(30) NOT NULL DEFAULT 'pending',
            payment_proof VARCHAR(255) NULL,
            notes TEXT NULL,
            transaction_date DATE NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
            FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE SET NULL
        ){$engineSuffix}",

        "CREATE TABLE IF NOT EXISTS site_visits (
            id {$idCol},
            property_id {$fkInt} NOT NULL,
            user_id {$fkInt} NULL,
            visitor_name VARCHAR(120) NOT NULL,
            visitor_email VARCHAR(160) NOT NULL,
            visitor_phone VARCHAR(40) NOT NULL,
            visit_date DATE NOT NULL,
            visit_time VARCHAR(20) NOT NULL,
            notes TEXT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'pending',
            created_at DATETIME NOT NULL,
            FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ){$engineSuffix}",

        "CREATE TABLE IF NOT EXISTS favorites (
            id {$idCol},
            user_id {$fkInt} NOT NULL,
            property_id {$fkInt} NOT NULL,
            created_at DATETIME NOT NULL,
            UNIQUE (user_id, property_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
        ){$engineSuffix}",

        "CREATE TABLE IF NOT EXISTS inquiries (
            id {$idCol},
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL,
            phone VARCHAR(40) NOT NULL,
            subject VARCHAR(160) NOT NULL,
            message TEXT NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'unread',
            created_at DATETIME NOT NULL
        ){$engineSuffix}",
    ];

    foreach ($tables as $ddl) {
        $pdo->exec($ddl);
    }

    // Seed initial data only once when users table is empty
    $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($userCount > 0) {
        return;
    }

    seedInitialData($pdo);
}

function seedInitialData(PDO $pdo): void
{
    $now = date('Y-m-d H:i:s');

    $users = [
        [
            'name' => 'Gunawan Wibisono',
            'email' => 'admin@griyajaya.co.id',
            'phone' => '+62 811 9880 1001',
            'password' => 'admin123',
            'role' => 'admin',
            'initials' => 'GW',
            'title' => 'Managing Director & Principal Advisor',
        ],
        [
            'name' => 'Clarissa Prameswari',
            'email' => 'clarissa@griyajaya.co.id',
            'phone' => '+62 812 8801 4420',
            'password' => 'agen123',
            'role' => 'agent',
            'initials' => 'CP',
            'title' => 'Senior Private Estates Advisor',
        ],
        [
            'name' => 'Raka Mahendra',
            'email' => 'raka@griyajaya.co.id',
            'phone' => '+62 813 7710 9920',
            'password' => 'agen123',
            'role' => 'agent',
            'initials' => 'RM',
            'title' => 'Luxury Residential Consultant',
        ],
        [
            'name' => 'Budi Santoso',
            'email' => 'pembeli@griyajaya.co.id',
            'phone' => '+62 818 0921 3344',
            'password' => 'pembeli123',
            'role' => 'customer',
            'initials' => 'BS',
            'title' => 'Klien Prioritas',
        ],
        [
            'name' => 'Nadia Kusuma',
            'email' => 'nadia.kusuma@example.com',
            'phone' => '+62 812 3409 8811',
            'password' => 'pembeli123',
            'role' => 'customer',
            'initials' => 'NK',
            'title' => 'Klien Terdaftar',
        ],
        [
            'name' => 'Hendra Wijaya',
            'email' => 'hendra.wijaya@example.com',
            'phone' => '+62 811 2234 5566',
            'password' => 'pembeli123',
            'role' => 'customer',
            'initials' => 'HW',
            'title' => 'Klien Prioritas',
        ],
    ];

    $stmtUser = $pdo->prepare(
        'INSERT INTO users (name, email, phone, password_hash, role, avatar_initials, title, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $userIds = [];
    foreach ($users as $u) {
        $stmtUser->execute([
            $u['name'],
            $u['email'],
            $u['phone'],
            password_hash($u['password'], PASSWORD_BCRYPT),
            $u['role'],
            $u['initials'],
            $u['title'],
            $now,
        ]);
        $userIds[$u['email']] = (int) $pdo->lastInsertId();
    }

    $agent1 = $userIds['clarissa@griyajaya.co.id'];
    $agent2 = $userIds['raka@griyajaya.co.id'];
    $buyer1 = $userIds['pembeli@griyajaya.co.id'];
    $buyer2 = $userIds['nadia.kusuma@example.com'];
    $buyer3 = $userIds['hendra.wijaya@example.com'];

    $properties = [
        [
            'code' => 'GJ-2026-001',
            'slug' => 'the-menteng-travertine-pavilion',
            'title' => 'The Menteng Travertine Pavilion',
            'category' => 'Rumah Mewah',
            'status' => 'available',
            'is_featured' => 1,
            'price' => 38500000000,
            'location_city' => 'Jakarta Pusat',
            'location_district' => 'Menteng',
            'address' => 'Jl. Teuku Umar Kav. 18, Menteng, Jakarta Pusat',
            'land_area' => 680,
            'building_area' => 920,
            'bedrooms' => 5,
            'bathrooms' => 6,
            'carports' => 4,
            'floors' => 2,
            'certificate' => 'SHM',
            'electricity_watt' => 23000,
            'year_built' => 2025,
            'facing' => 'Utara',
            'description' => "Kediaman neo-klasik kontemporer yang dirancang dengan presisi arsitektur kelas dunia di koridor paling prestisius Menteng. Fasad batu travertine impor berpadu dengan jendela perunggu setinggi 4 meter yang menghadirkan pencahayaan alami melimpah di seluruh ruang keluarga.\n\nDilengkapi ruang tamu double-height, dapur kering berlapis marmer Calacatta, ruang makan formal berkapasitas 12 orang, lift privat berkapasitas 6 penumpang, serta taman halaman depan yang tertata rapi dengan sistem keamanan 24 jam.",
            'features' => ['Private Lift', 'Kolam Renang Pribadi', 'Smart Home System', 'Marmer Italia', 'Taman Courtyard', 'Kamar ART Terpisah', 'CCTV & Keamanan 24 Jam', 'Ruang Kerja Privat'],
            'main_image' => '/assets/images/properties/menteng-pavilion.jpg',
            'gallery' => [
                '/assets/images/properties/menteng-pavilion.jpg',
                '/assets/images/properties/interior-living.jpg',
                '/assets/images/properties/interior-kitchen.jpg',
                '/assets/images/properties/interior-bedroom.jpg',
            ],
            'agent_id' => $agent1,
            'views_count' => 428,
        ],
        [
            'code' => 'GJ-2026-002',
            'slug' => 'pondok-indah-cantilever-estate',
            'title' => 'Pondok Indah Cantilever Estate',
            'category' => 'Rumah Mewah',
            'status' => 'available',
            'is_featured' => 1,
            'price' => 29800000000,
            'location_city' => 'Jakarta Selatan',
            'location_district' => 'Pondok Indah',
            'address' => 'Jl. Metro Pondok Indah Blok PB No. 12, Jakarta Selatan',
            'land_area' => 540,
            'building_area' => 760,
            'bedrooms' => 5,
            'bathrooms' => 5,
            'carports' => 4,
            'floors' => 2,
            'certificate' => 'SHM',
            'electricity_watt' => 16500,
            'year_built' => 2026,
            'facing' => 'Timur',
            'description' => "Mahakarya arsitektur modern dengan struktur kantilever beton ekspos dan aksen kayu solid hangat di jantung kawasan elite Pondok Indah. Konsep ruang terbuka tanpa batas menghubungkan ruang keluarga langsung menuju teras batu alam dan kolam renang lap sepanjang 18 meter.\n\nSetiap kamar tidur utama dilengkapi walk-in closet dan balkon privat, ideal bagi keluarga modern yang mengutamakan privasi, ketenangan, dan akses mudah menuju sekolah internasional serta lapangan golf Pondok Indah.",
            'features' => ['Infinity Lap Pool 18m', 'Cantilever Architecture', 'Smart Lighting & AC', 'Home Theater', 'Dry & Wet Kitchen', 'Garasi 4 Mobil', 'Solar Water Heater', 'Akses Golf Course'],
            'main_image' => '/assets/images/properties/pondok-indah-villa.jpg',
            'gallery' => [
                '/assets/images/properties/pondok-indah-villa.jpg',
                '/assets/images/properties/interior-living.jpg',
                '/assets/images/properties/interior-kitchen.jpg',
                '/assets/images/properties/interior-bedroom.jpg',
            ],
            'agent_id' => $agent1,
            'views_count' => 392,
        ],
        [
            'code' => 'GJ-2026-003',
            'slug' => 'canggu-sanctuary-tropical-villa',
            'title' => 'Canggu Sanctuary Tropical Villa',
            'category' => 'Villa Tropis',
            'status' => 'available',
            'is_featured' => 1,
            'price' => 14200000000,
            'location_city' => 'Bali',
            'location_district' => 'Canggu — Pererenan',
            'address' => 'Jl. Pantai Pererenan No. 88, Canggu, Badung, Bali',
            'land_area' => 620,
            'building_area' => 440,
            'bedrooms' => 4,
            'bathrooms' => 4,
            'carports' => 2,
            'floors' => 2,
            'certificate' => 'SHM',
            'electricity_watt' => 13200,
            'year_built' => 2025,
            'facing' => 'Selatan',
            'description' => "Villa resor tropis modern yang memadukan kehangatan kayu jati pilihan, batu kapur alami Bali, dan pemandangan hijau sawah abadi di koridor premium Pererenan, Canggu. Menghadirkan sunken lounge tepi kolam renang sepanjang 16 meter dan paviliun makan terbuka.\n\nBerstatus Sertifikat Hak Milik (SHM) penuh — sangat ideal baik sebagai hunian peristirahatan keluarga maupun aset investasi dengan proyeksi imbal hasil sewa tahunan premium.",
            'features' => ['Sunken Pool Lounge', 'Kolam Renang 16m', 'Kayu Jati Perhutani', 'Open-Air Pavilion', 'Pemandangan Sawah', 'Fully Furnished', 'Private Spa Room', 'SHM Freehold'],
            'main_image' => '/assets/images/properties/canggu-sanctuary.jpg',
            'gallery' => [
                '/assets/images/properties/canggu-sanctuary.jpg',
                '/assets/images/properties/interior-bedroom.jpg',
                '/assets/images/properties/interior-living.jpg',
                '/assets/images/properties/interior-kitchen.jpg',
            ],
            'agent_id' => $agent2,
            'views_count' => 518,
        ],
        [
            'code' => 'GJ-2026-004',
            'slug' => 'dago-pakar-basalt-hillside',
            'title' => 'Dago Pakar Basalt Hillside',
            'category' => 'Villa Tropis',
            'status' => 'available',
            'is_featured' => 1,
            'price' => 9800000000,
            'location_city' => 'Bandung',
            'location_district' => 'Dago Pakar',
            'address' => 'Jl. Resort Dago Pakar Raya No. 27, Bandung Utara',
            'land_area' => 480,
            'building_area' => 410,
            'bedrooms' => 4,
            'bathrooms' => 4,
            'carports' => 3,
            'floors' => 2,
            'certificate' => 'SHM',
            'electricity_watt' => 7700,
            'year_built' => 2025,
            'facing' => 'Barat Daya',
            'description' => "Hunian lereng bukit bergaya arsitektur kontemporer yang menghadap langsung ke lembah pinus berkabut Dago Pakar. Menggabungkan dinding batu basal hitam alami, kaca panorama lantai-ke-langit, serta dek observasi kantilever yang memukau saat senja.\n\nDilengkapi perapian ruang keluarga modern, sirkulasi udara pegunungan alami, dan taman bertingkat yang menyatu harmonis dengan lanskap Bandung Utara.",
            'features' => ['Panoramic Valley View', 'Cantilever Sky Deck', 'Modern Fireplace', 'Batu Basal Alami', 'Floor-to-Ceiling Glass', 'Cluster One Gate System', 'Water Heater Sentral', 'Suhu Sejuk Pegunungan'],
            'main_image' => '/assets/images/properties/dago-hillside.jpg',
            'gallery' => [
                '/assets/images/properties/dago-hillside.jpg',
                '/assets/images/properties/interior-living.jpg',
                '/assets/images/properties/interior-bedroom.jpg',
                '/assets/images/properties/interior-kitchen.jpg',
            ],
            'agent_id' => $agent2,
            'views_count' => 347,
        ],
        [
            'code' => 'GJ-2026-005',
            'slug' => 'bsd-the-zora-japandi-residence',
            'title' => 'BSD The Zora Japandi Residence',
            'category' => 'Rumah Minimalis',
            'status' => 'available',
            'is_featured' => 1,
            'price' => 4850000000,
            'location_city' => 'Tangerang Selatan',
            'location_district' => 'BSD City',
            'address' => 'Cluster Kiyomi, The Zora BSD City Kav. B-09, Tangerang Selatan',
            'land_area' => 180,
            'building_area' => 245,
            'bedrooms' => 4,
            'bathrooms' => 3,
            'carports' => 2,
            'floors' => 2,
            'certificate' => 'SHM',
            'electricity_watt' => 5500,
            'year_built' => 2026,
            'facing' => 'Utara',
            'description' => "Rumah keluarga berkonsep Japanese-Scandinavian (Japandi) dengan proporsi ruang tenang, kisi-kisi kayu cedar hangat, dan tata cahaya alami di kawasan premium BSD City. Hanya 5 menit dari QBIG, AEON Mall, dan akses Tol Serbaraja.\n\nIdeal untuk keluarga muda eksekutif yang mencari kualitas bangunan prima, lingkungan asri berstandar internasional, serta fasilitas clubhouse lengkap.",
            'features' => ['Konsep Japandi Modern', 'Smart Door Lock', 'Carport 2 Mobil Luas', 'Taman Belakang Asri', 'Clubhouse & Onsen Pool', 'Underground Utilities', 'Keamanan 24 Jam + RFID', 'Dekat Sekolah Internasional'],
            'main_image' => '/assets/images/properties/bsd-japandi.jpg',
            'gallery' => [
                '/assets/images/properties/bsd-japandi.jpg',
                '/assets/images/properties/interior-kitchen.jpg',
                '/assets/images/properties/interior-living.jpg',
                '/assets/images/properties/interior-bedroom.jpg',
            ],
            'agent_id' => $agent1,
            'views_count' => 612,
        ],
        [
            'code' => 'GJ-2026-006',
            'slug' => 'kemang-breeze-courtyard-house',
            'title' => 'Kemang Breeze Courtyard House',
            'category' => 'Cluster Modern',
            'status' => 'booked',
            'is_featured' => 1,
            'price' => 11500000000,
            'location_city' => 'Jakarta Selatan',
            'location_district' => 'Kemang',
            'address' => 'Jl. Kemang Timur Dalam No. 14A, Jakarta Selatan',
            'land_area' => 320,
            'building_area' => 380,
            'bedrooms' => 4,
            'bathrooms' => 4,
            'carports' => 2,
            'floors' => 2,
            'certificate' => 'SHM',
            'electricity_watt' => 11000,
            'year_built' => 2025,
            'facing' => 'Timur',
            'description' => "Hunian tropis kontemporer di kawasan tenang Kemang Timur yang menonjolkan roster terakota buatan tangan, batu alam Bali, dan taman tengah yang menyejukkan seluruh hunian secara pasif.\n\nMenawarkan keseimbangan sempurna antara gaya hidup urban Jakarta Selatan dan ketenangan oasis hijau pribadi.",
            'features' => ['Inner Courtyard Garden', 'Terracotta Breeze Block', 'Plunge Pool', 'Cross Ventilation Tropis', 'Dapur Chef Lengkap', 'Bebas Banjir', 'Jalan Lingkungan Lebar', 'Akses Cepat SCBD'],
            'main_image' => '/assets/images/properties/kemang-courtyard.jpg',
            'gallery' => [
                '/assets/images/properties/kemang-courtyard.jpg',
                '/assets/images/properties/interior-living.jpg',
                '/assets/images/properties/interior-kitchen.jpg',
                '/assets/images/properties/interior-bedroom.jpg',
            ],
            'agent_id' => $agent2,
            'views_count' => 289,
        ],
        [
            'code' => 'GJ-2026-007',
            'slug' => 'pik-2-waterfront-atelier-townhouse',
            'title' => 'PIK 2 Waterfront Atelier Townhouse',
            'category' => 'Townhouse',
            'status' => 'available',
            'is_featured' => 0,
            'price' => 8650000000,
            'location_city' => 'Jakarta Utara',
            'location_district' => 'Pantai Indah Kapuk',
            'address' => 'Promenade Waterfront Blok W-05, PIK 2, Jakarta Utara',
            'land_area' => 160,
            'building_area' => 360,
            'bedrooms' => 4,
            'bathrooms' => 4,
            'carports' => 2,
            'floors' => 3,
            'certificate' => 'HGB',
            'electricity_watt' => 11000,
            'year_built' => 2026,
            'facing' => 'Utara',
            'description' => "Townhouse eksklusif 3 lantai menghadap langsung ke promenade tepi air di kawasan berkembang pesat Pantai Indah Kapuk 2. Fasad batu arsitektur putih dengan kisi perunggu dan balkon hijau di setiap lantai menciptakan kualitas hidup setara kota tepi laut internasional.\n\nDilengkapi rooftop lounge pribadi dengan panorama matahari terbenam serta akses pejalan kaki langsung menuju marina dan pusat kuliner.",
            'features' => ['Waterfront Promenade', 'Rooftop Terrace Lounge', '3 Lantai + Balkon Taman', 'Bronze Sun Louvers', 'Smart Security Access', 'Dekat Bandara Soekarno-Hatta', 'Jogging Track Tepi Air', 'Lift Ready Shaft'],
            'main_image' => '/assets/images/properties/pik-waterfront.jpg',
            'gallery' => [
                '/assets/images/properties/pik-waterfront.jpg',
                '/assets/images/properties/interior-kitchen.jpg',
                '/assets/images/properties/interior-living.jpg',
                '/assets/images/properties/interior-bedroom.jpg',
            ],
            'agent_id' => $agent1,
            'views_count' => 315,
        ],
        [
            'code' => 'GJ-2026-008',
            'slug' => 'alam-sutera-sandstone-manor',
            'title' => 'Alam Sutera Sandstone Manor',
            'category' => 'Cluster Modern',
            'status' => 'sold',
            'is_featured' => 0,
            'price' => 6400000000,
            'location_city' => 'Tangerang',
            'location_district' => 'Alam Sutera',
            'address' => 'Cluster Sutera Narada Jl. Narada Utama No. 8, Alam Sutera',
            'land_area' => 250,
            'building_area' => 310,
            'bedrooms' => 4,
            'bathrooms' => 4,
            'carports' => 2,
            'floors' => 2,
            'certificate' => 'SHM',
            'electricity_watt' => 7700,
            'year_built' => 2025,
            'facing' => 'Timur',
            'description' => "Hunian sudut modern berlapis batu pasir hangat di cluster prestisius Alam Sutera. Dirancang dengan tata ruang fungsional, tangga melayang berbingkai kaca, balkon kantilever luas, dan halaman sudut yang hijau rindang.\n\nAkses sangat strategis hanya 3 menit ke Gerbang Tol Alam Sutera, Mall @ Alam Sutera, dan Bina Nusantara University.",
            'features' => ['Unit Hook / Sudut', 'Fasad Batu Sandstone', 'Floating Oak Staircase', 'Carport 2 Mobil', 'Row Jalan 12 Meter', 'Clubhouse & Kolam Renang', '3 Menit Akses Tol', 'SHM Siap Balik Nama'],
            'main_image' => '/assets/images/properties/alam-sutera-residence.jpg',
            'gallery' => [
                '/assets/images/properties/alam-sutera-residence.jpg',
                '/assets/images/properties/interior-living.jpg',
                '/assets/images/properties/interior-kitchen.jpg',
                '/assets/images/properties/interior-bedroom.jpg',
            ],
            'agent_id' => $agent2,
            'views_count' => 470,
        ],
    ];

    $stmtProp = $pdo->prepare(
        'INSERT INTO properties (
            code, slug, title, category, status, is_featured, price,
            location_city, location_district, address,
            land_area, building_area, bedrooms, bathrooms, carports, floors,
            certificate, electricity_watt, year_built, facing,
            description, features_json, main_image, gallery_json,
            agent_id, views_count, created_at, updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $propIds = [];
    foreach ($properties as $p) {
        $stmtProp->execute([
            $p['code'], $p['slug'], $p['title'], $p['category'], $p['status'], $p['is_featured'], $p['price'],
            $p['location_city'], $p['location_district'], $p['address'],
            $p['land_area'], $p['building_area'], $p['bedrooms'], $p['bathrooms'], $p['carports'], $p['floors'],
            $p['certificate'], $p['electricity_watt'], $p['year_built'], $p['facing'],
            $p['description'], json_encode($p['features'], JSON_UNESCAPED_UNICODE), $p['main_image'],
            json_encode($p['gallery'], JSON_UNESCAPED_SLASHES),
            $p['agent_id'], $p['views_count'], $now, $now,
        ]);
        $propIds[$p['code']] = (int) $pdo->lastInsertId();
    }

    // Seed realistic sales transactions spanning recent months for rich analytics & reports
    $transactions = [
        [
            'invoice' => 'INV-GJ-20260701',
            'prop' => $propIds['GJ-2026-008'],
            'buyer_id' => $buyer3,
            'buyer_name' => 'Hendra Wijaya',
            'buyer_email' => 'hendra.wijaya@example.com',
            'buyer_phone' => '+62 811 2234 5566',
            'buyer_nik' => '3174011205850002',
            'method' => 'cash_keras',
            'price' => 6400000000,
            'booking' => 50000000,
            'dp' => 6400000000,
            'tenor' => 0,
            'monthly' => 0,
            'status' => 'completed',
            'notes' => 'Pelunasan Cash Keras via transfer BCA. AJB & Balik Nama SHM selesai.',
            'date' => date('Y-m-d', strtotime('-110 days')),
        ],
        [
            'invoice' => 'INV-GJ-20260914',
            'prop' => $propIds['GJ-2026-005'],
            'buyer_id' => $buyer2,
            'buyer_name' => 'Nadia Kusuma',
            'buyer_email' => 'nadia.kusuma@example.com',
            'buyer_phone' => '+62 812 3409 8811',
            'buyer_nik' => '3173045608910004',
            'method' => 'kpr',
            'price' => 4850000000,
            'booking' => 25000000,
            'dp' => 970000000,
            'tenor' => 15,
            'monthly' => 33794000,
            'status' => 'completed',
            'notes' => 'Akad KPR Bank BCA bunga fixed 6.5% 5 tahun telah rampung.',
            'date' => date('Y-m-d', strtotime('-68 days')),
        ],
        [
            'invoice' => 'INV-GJ-20261018',
            'prop' => $propIds['GJ-2026-007'],
            'buyer_id' => $buyer3,
            'buyer_name' => 'Hendra Wijaya',
            'buyer_email' => 'hendra.wijaya@example.com',
            'buyer_phone' => '+62 811 2234 5566',
            'buyer_nik' => '3174011205850002',
            'method' => 'cash_bertahap',
            'price' => 8650000000,
            'booking' => 50000000,
            'dp' => 2595000000,
            'tenor' => 2,
            'monthly' => 252291667,
            'status' => 'dp_verified',
            'notes' => 'DP 30% telah terverifikasi. Skema Cash Bertahap 24x tanpa bunga.',
            'date' => date('Y-m-d', strtotime('-34 days')),
        ],
        [
            'invoice' => 'INV-GJ-20261112',
            'prop' => $propIds['GJ-2026-006'],
            'buyer_id' => $buyer1,
            'buyer_name' => 'Budi Santoso',
            'buyer_email' => 'pembeli@griyajaya.co.id',
            'buyer_phone' => '+62 818 0921 3344',
            'buyer_nik' => '3171022107880001',
            'method' => 'kpr',
            'price' => 11500000000,
            'booking' => 50000000,
            'dp' => 2300000000,
            'tenor' => 15,
            'monthly' => 80131000,
            'status' => 'kpr_process',
            'notes' => 'Booking Fee & DP 20% terverifikasi. Proses appraisal KPR Bank Mandiri.',
            'date' => date('Y-m-d', strtotime('-12 days')),
        ],
    ];

    $stmtTrx = $pdo->prepare(
        'INSERT INTO transactions (
            invoice_code, property_id, buyer_id, buyer_name, buyer_email, buyer_phone, buyer_nik,
            payment_method, property_price, booking_fee, down_payment, tenor_years, monthly_estimate,
            status, payment_proof, notes, transaction_date, created_at, updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, ?, ?, ?, ?)'
    );
    foreach ($transactions as $t) {
        $ts = $t['date'] . ' 10:30:00';
        $stmtTrx->execute([
            $t['invoice'], $t['prop'], $t['buyer_id'], $t['buyer_name'], $t['buyer_email'],
            $t['buyer_phone'], $t['buyer_nik'], $t['method'], $t['price'], $t['booking'],
            $t['dp'], $t['tenor'], $t['monthly'], $t['status'], $t['notes'], $t['date'], $ts, $ts,
        ]);
    }

    // Seed site visits
    $stmtVisit = $pdo->prepare(
        'INSERT INTO site_visits (property_id, user_id, visitor_name, visitor_email, visitor_phone, visit_date, visit_time, notes, status, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $visits = [
        [$propIds['GJ-2026-001'], $buyer1, 'Budi Santoso', 'pembeli@griyajaya.co.id', '+62 818 0921 3344', date('Y-m-d', strtotime('+3 days')), '10:00 WIB', 'Ingin melihat area courtyard & legalitas SHM.', 'confirmed'],
        [$propIds['GJ-2026-002'], $buyer2, 'Nadia Kusuma', 'nadia.kusuma@example.com', '+62 812 3409 8811', date('Y-m-d', strtotime('+5 days')), '14:00 WIB', 'Private viewing bersama keluarga & konsultan arsitek.', 'pending'],
        [$propIds['GJ-2026-003'], null, 'Dimas Pratama', 'dimas.pratama@example.com', '+62 817 6543 2109', date('Y-m-d', strtotime('+7 days')), '16:00 WIB', 'Tertarik potensi sewa & kondisi bangunan di Pererenan.', 'pending'],
    ];
    foreach ($visits as $v) {
        $stmtVisit->execute([...$v, $now]);
    }

    // Seed favorites for demo buyer
    $stmtFav = $pdo->prepare('INSERT INTO favorites (user_id, property_id, created_at) VALUES (?, ?, ?)');
    $stmtFav->execute([$buyer1, $propIds['GJ-2026-001'], $now]);
    $stmtFav->execute([$buyer1, $propIds['GJ-2026-003'], $now]);

    // Seed sample inquiry
    $stmtInq = $pdo->prepare(
        'INSERT INTO inquiries (name, email, phone, subject, message, status, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmtInq->execute([
        'Arif Budiman',
        'arif.budiman@example.com',
        '+62 812 9000 1122',
        'Konsultasi Pembelian Properti Investasi',
        'Halo tim Griya Jaya, saya tertarik mendapatkan brosur lengkap dan proyeksi kenaikan nilai properti di kawasan Pondok Indah dan Canggu.',
        'unread',
        $now,
    ]);
}
