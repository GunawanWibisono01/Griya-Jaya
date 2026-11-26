# Griya Jaya Realty — Sistem Informasi Penjualan Rumah

Aplikasi web **Sistem Informasi Penjualan Rumah** berbasis **PHP 8.3 (MVC Native)** dan **Bootstrap 5.3** dengan desain editorial properti modern bergaya internasional (*Warm Alabaster, Deep Heritage Forest & Antique Brass*), dilengkapi dukungan **Dual-Engine Database (MySQL & SQLite otomatis)** serta siap deploy 1-klik ke **Railway**.

---

## Fitur Utama

### 1. Portal Pembeli & Katalog Publik
- **Beranda Editorial Properti**: Full-bleed hero arsitektur, pencarian cepat lintas kota/kategori/harga, kurasi hunian unggulan, dan tim Property Advisor.
- **Katalog Hunian Interaktif (`/properti`)**: Filter multi-kriteria (kata kunci, kota, tipe properti, rentang harga, jumlah kamar tidur, status ketersediaan) & pengurutan dinamis.
- **Detail Properti Lengkap (`/properti/{slug}`)**: Galeri foto arsitektur dengan *Fullscreen Lightbox*, spesifikasi teknis (LT/LB, KT/KM, sertifikat SHM/HGB, daya listrik, arah hadap), fasilitas unggulan, kalkulator KPR cepat, formulir **Pemesanan Unit (SPR)**, serta penjadwalan **Private Viewing / Survei Lokasi**.
- **Simulasi KPR Lengkap (`/kpr`)**: Perhitungan cicilan anuitas real-time, grafik komposisi DP vs Pokok vs Bunga (Chart.js), rekomendasi penghasilan minimum, serta tabel amortisasi tahunan.
- **Portal Klien (`/akun`)**: Pelacakan status transaksi, unggah bukti transfer Booking Fee, cetak **Surat Pemesanan Rumah (SPR) / Invoice resmi**, jadwal survei, dan daftar hunian favorit (*wishlist*).

### 2. Panel Manajemen & Penjualan (`/admin`)
- **Dashboard Eksekutif**: Ringkasan KPI (Total GMV, Realisasi Lunas, Inventaris Tersedia, Booking Aktif, Jadwal Survei), grafik tren penjualan bulanan & komposisi tipe properti.
- **Manajemen Inventaris Rumah (`/admin/properti`)**: CRUD properti lengkap, unggah foto utama atau pilih preset arsitektur, atur unit unggulan (*featured*), dan status ketersediaan.
- **Manajemen Transaksi Penjualan (`/admin/transaksi`)**: Pencatatan transaksi online maupun *walk-in* manual, verifikasi bukti bayar, update status workflow dengan **sinkronisasi otomatis status unit** (*DP/KPR → Dipesan, Lunas → Terjual, Dibatalkan → Tersedia*), serta cetak SPR/Invoice.
- **Manajemen Survei & Konsultasi (`/admin/survei`)**: Konfirmasi jadwal *Private Viewing* dan tindak lanjut pesan konsultasi klien.
- **Manajemen Agen & Pelanggan (`/admin/pengguna`)**: Direktori Administrator, Property Advisor, dan Klien.
- **Laporan Penjualan (`/admin/laporan`)**: Filter rentang tanggal/metode bayar/status, **Ekspor CSV (Excel Indonesia UTF-8)**, dan cetak laporan eksekutif (`@media print`).

---

## Skema Basis Data (ERD)

Aplikasi mendukung **MySQL 8.x** (Railway MySQL / XAMPP / VPS) sekaligus **SQLite** secara otomatis tanpa konfigurasi tambahan (*auto-migrate & seed* saat booting pertama). Skema SQL referensi juga tersedia pada [`database/schema_mysql.sql`](database/schema_mysql.sql).

```mermaid
erDiagram
    users ||--o{ properties : "mengelola (agent_id)"
    users ||--o{ transactions : "membeli (buyer_id)"
    users ||--o{ site_visits : "menjadwalkan"
    users ||--o{ favorites : "menyimpan"
    properties ||--o{ transactions : "terjual pada"
    properties ||--o{ site_visits : "dikunjungi"
    properties ||--o{ favorites : "difavoritkan"

    users {
        int id PK
        string name
        string email UK
        string phone
        string password_hash
        string role "admin | agent | customer"
    }
    properties {
        int id PK
        string code UK
        string slug UK
        string title
        string category
        string status "available | booked | sold"
        bigint price
        string location_city
        int land_area
        int building_area
        string certificate "SHM | HGB"
        int agent_id FK
    }
    transactions {
        int id PK
        string invoice_code UK
        int property_id FK
        int buyer_id FK
        string payment_method "kpr | cash_keras | cash_bertahap"
        bigint property_price
        bigint booking_fee
        bigint down_payment
        string status "pending | dp_verified | kpr_process | completed | cancelled"
        date transaction_date
    }
    site_visits {
        int id PK
        int property_id FK
        int user_id FK
        string visitor_name
        date visit_date
        string visit_time
        string status
    }
    favorites {
        int id PK
        int user_id FK
        int property_id FK
    }
    inquiries {
        int id PK
        string name
        string email
        string subject
        text message
        string status
    }
```

---

## Akun Demo Siap Pakai

| Peran | Email | Kata Sandi | Akses |
| :--- | :--- | :--- | :--- |
| **Administrator (Gunawan Wibisono)** | `pakgunz01@gmail.com` | `admin123` | Panel Manajemen Penuh (`/admin`) |
| **Agen Properti** | `clarissa@griyajaya.co.id` | `agen123` | Panel Manajemen & Properti (`/admin`) |
| **Pembeli / Klien** | `pembeli@griyajaya.co.id` | `pembeli123` | Portal Klien, Pesanan & Favorit (`/akun`) |

---

## Panduan Deploy ke Railway (Sangat Mudah!)

Repository ini sudah dilengkapi `Dockerfile`, `docker-entrypoint.sh`, `railway.json`, dan endpoint healthcheck `/api/health`.

### Opsi A — Deploy Instan (Tanpa Setup Database Manual)
1. Buka [Railway](https://railway.app) → **New Project** → **Deploy from GitHub Repo**.
2. Pilih repository **`GunawanWibisono01/Griya-Jaya`**.
3. Railway akan otomatis mendeteksi `Dockerfile` dan `railway.json`, membuild container PHP 8.3 + Apache, lalu menjalankan aplikasi dengan database **SQLite** yang langsung terisi data contoh!
4. Klik **Settings → Networking → Generate Domain** untuk mendapatkan URL publik `https://...up.railway.app`.

### Opsi B — Deploy dengan Database MySQL Railway (`griya_db`) — Direkomendasikan
1. Di dalam Project Railway yang sama, klik **+ New → Database → Add MySQL** (atau hubungkan ke MySQL yang sudah memiliki database `griya_db`).
2. Pada service aplikasi **Griya-Jaya**, masuk ke tab **Variables** lalu tambahkan:
   - `MYSQL_URL` = `${{MySQL.MYSQL_URL}}`
   - `DB_DATABASE` = `griya_db`
3. Railway akan otomatis redeploy, lalu `database/bootstrap.php` langsung membuat seluruh tabel di database `griya_db` dan mengisi data properti awal secara otomatis!

### Koneksi MySQL Lokal (XAMPP / Laragon)
Salin `.env.example` menjadi `.env`, pastikan database `griya_db` sudah dibuat di phpMyAdmin/MySQL, lalu jalankan aplikasi — seluruh tabel & data awal otomatis dibuat saat halaman pertama dibuka (atau impor manual lewat [`database/schema_mysql.sql`](database/schema_mysql.sql)).

---

## Menjalankan Secara Lokal

### Menggunakan PHP Built-in Server (PHP 8.1+)
```bash
php -S 127.0.0.1:8080 -t public router.php
```
Lalu buka `http://127.0.0.1:8080` di browser Anda.

### Menggunakan Docker
```bash
docker build -t griya-jaya .
docker run -p 8080:8080 griya-jaya
```
