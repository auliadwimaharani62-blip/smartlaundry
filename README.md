# SmartLaundry — Sistem Pengelolaan Transaksi dan Layanan Antar-Jemput Cucian Online

Aplikasi web manajemen laundry berbasis **Laravel 10**, **MySQL**, **Bootstrap 5**, dan **Laravel Sanctum REST API** dengan sistem 2 peran (**Admin/Kasir** dan **Pelanggan**) serta layanan antar-jemput cucian.

---

## Fitur Utama

- **Autentikasi & Enkripsi Password:** Login, register, dan logout terhubung penuh dengan enkripsi password `bcrypt`.
- **Role-Based Access Control (RBAC):**
  - **Admin / Kasir:** Akses CRUD penuh untuk paket laundry, input berat cucian, hitung otomatis total harga, serta pembaruan status pengerjaan dan pembayaran.
  - **Pelanggan:** Registrasi mandiri, membuat pesanan baru dengan opsi **layanan antar-jemput**, serta melihat riwayat pesanannya sendiri.
- **UI States:** Dilengkapi *loading state*, *error validation state*, dan *empty state* pada alur CRUD.
- **REST API (Laravel Sanctum):** Mendukung autentikasi token dan pengelolaan data paket serta transaksi dalam format JSON.
- **Automated Feature Test:** 15 pengujian otomatis (PHPUnit) berjalan menggunakan SQLite in-memory tanpa mengganggu database utama.

---

## Struktur Folder Penting

```text
smartlaundry/
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/SmartLaundryApiController.php   # Controller REST API
│   │   └── ...                                 # Controller Web (Auth, Kasir, Pelanggan)
│   ├── Http/Middleware/RoleMiddleware.php      # Middleware proteksi RBAC
│   └── Models/                                 # User, Package, Transaction
├── database/
│   ├── migrations/                             # Skema tabel users, packages, transactions
│   └── seeders/DatabaseSeeder.php              # Data awal akun, paket, dan transaksi
├── resources/views/                            # Tampilan Blade + Bootstrap 5
├── routes/
│   ├── web.php                                 # Route halaman web
│   └── api.php                                 # Route REST API
└── tests/Feature/
    ├── SmartLaundryFeatureTest.php             # Feature test API, Auth, RBAC, Order
    └── SmartLaundryTest.php                    # Feature test alur web end-to-end
```

---

## Panduan Instalasi & Menjalankan Proyek

1. **Clone repository & masuk ke folder proyek:**
   ```bash
   git clone https://github.com/USERNAME_KAMU/smartlaundry.git
   cd smartlaundry
   ```

2. **Install dependensi PHP & frontend:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Salin file environment & generate key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database MySQL di `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smartlaundry
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi & seeder:**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server lokal:**
   ```bash
   php artisan serve --port=8001
   ```
   Akses aplikasi di browser melalui `[http://127.0.0.1:8001](http://127.0.0.1:8001)`.

7. **Jalankan Automated Feature Test:**
   ```bash
   php artisan test
   ```
   *(Pastikan ekstensi `pdo_sqlite` di PHP aktif untuk menjalankan test SQLite in-memory).*

---

## Akun Uji Coba

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin / Kasir** | `admin@gmail.com` | `admin` |
| **Pelanggan** | Daftar melalui halaman **Register** | *(sesuai input)* |

---

## Daftar Endpoint API

| Method | Endpoint | Auth | Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Public | Login dan mendapatkan token Sanctum |
| `POST` | `/api/logout` | `auth:sanctum` | Logout dan mencabut token |
| `GET` | `/api/packages` | Public | Mengambil daftar paket laundry |
| `GET` | `/api/transactions` | `auth:sanctum` | Melihat daftar transaksi (sesuai role) |
| `POST` | `/api/transactions` | `auth:sanctum` | Membuat pesanan laundry baru |

---

## Screenshot Aplikasi & Testing

- **Halaman Login & Landing Page:** *(tambahkan screenshot di sini)*
- **Dashboard Pelanggan:** *(tambahkan screenshot di sini)*
- **Dashboard Admin / Kasir:** *(tambahkan screenshot di sini)*
- **Hasil `php artisan test` (15 passed):** *(tambahkan screenshot di sini)*
