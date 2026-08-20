# Sistem Manajemen Toko (PHP Native + MySQL)

Sistem Manajemen Toko berbasis web modern, minimalis, dan ringan yang dibangun menggunakan **PHP Native**, **MySQL / MariaDB**, **HTML5**, **CSS3 (Custom Utility)**, dan **JavaScript Vanilla** dengan **Role Based Access Control (RBAC)** ketat untuk **ADMIN**, **KASIR (POS)**, dan **GUDANG (WAREHOUSE)**.

---

## 🛠️ Panduan Instalasi (XAMPP / Apache + MySQL)

### 1. Ekstrak Folder Project
Pindahkan folder `store-management` ke dalam direktori web server Anda:
- **XAMPP Windows**: `C:/xampp/htdocs/store-management`
- **Linux (Ubuntu/Debian)**: `/var/www/html/store-management`
- **macOS (MAMP/XAMPP)**: `/Applications/MAMP/htdocs/store-management`

### 2. Konfigurasi Database
1. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau MySQL CLI.
2. Buat database baru bernama: `store_management`
3. Import file struktur tabel:
   - `database/schema.sql`
4. Import file seed master data:
   - `database/seed.sql`

### 3. Konfigurasi Koneksi PHP
Buka file `config/database.php` dan sesuaikan kredensial MySQL Anda jika berbeda:
```php
$host = 'localhost';
$db   = 'store_management';
$user = 'root';
$pass = '';
```

Buka file `config/config.php` dan pastikan `APP_URL` sesuai:
```php
define('APP_URL', 'http://localhost/store-management');
```

### 4. Buka Aplikasi di Browser
Akses URL:
👉 `http://localhost/store-management/`

---

## 🔐 Akun Default untuk Pengujian

| Role | Username | Password | Direct Landing Page |
| :--- | :--- | :--- | :--- |
| **ADMIN** | `admin` | `Admin@12345` | `/admin/dashboard.php` |
| **KASIR** | `cashier` | `Cashier@12345` | `/cashier/pos.php` |
| **GUDANG** | `warehouse` | `Warehouse@12345` | `/warehouse/products.php` |

*Catatan: Semua password di-hash menggunakan algoritma `password_hash($pwd, PASSWORD_DEFAULT)`.*

---

## 🛡️ Fitur Keamanan Terintegrasi
- **RBAC Server-Side Guard**: Setiap folder dilindungi `require_role(...)`. Kasir tidak dapat mengakses admin atau gudang, dan sebaliknya (HTTP 403).
- **SQL Injection Prevention**: 100% Prepared Statements via PDO.
- **Database Transaction (Locking)**: Menggunakan `BEGIN`, `SELECT ... FOR UPDATE`, `COMMIT`, `ROLLBACK` saat checkout POS untuk mencegah overselling / stok minus saat concurrent cashier.
- **XSS Sanitization**: Filter `htmlspecialchars()` pada semua output user & database.
- **CSRF Protection**: Token verifikasi di setiap form submission / POST action.
- **Brute Force Defense**: Rate limiter otomatis memblokir IP/User setelah 5x percobaan gagal selama 15 menit.
- **Session Security**: Cookie `HttpOnly`, `SameSite=Strict`, `session_regenerate_id()` saat login sukses.
- **Admin Protection**: Admin utama (`SYSTEM_ADMIN_ID = 1`) tidak dapat dihapus atau dinonaktifkan oleh siapapun.
- **IDOR Protection**: Validasi relasi user dan kepemilikan invoice / record di tingkat query backend.
