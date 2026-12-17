# 🚗 RV CARWASH — Sistem Manajemen Operasional Cuci Mobil & Nano Ceramic Coating

**RV CARWASH** adalah aplikasi web manajemen operasional pencucian kendaraan (*Express Wash*) dan studio perawatan bodi kendaraan (*Nano Ceramic Coating & Auto Detailing*) yang dibangun menggunakan framework **Laravel** dengan pendekatan **Pemrograman Berbasis Objek (PBO)**.

Aplikasi ini mengelola alur kerja harian tempat cuci mobil secara menyeluruh, mulai dari pencatatan kendaraan masuk, pembagian bilik cuci (*Wash Bay*) secara *real-time*, pengurutan antrean berdasarkan prioritas tingkat member, perhitungan tarif dan estimasi durasi secara dinamis sesuai ukuran kendaraan dan jumlah lapisan *coating*, hingga rekapitulasi laporan keuangan serta kinerja petugas.

---

## 👨‍💻 Identitas Mahasiswa

| Keterangan | Detail |
| :--- | :--- |
| **Nama** | Revianda Yulistyo |
| **NPM** | 2025606601067 |
| **Kelas** | B |
| **Program Studi** | S1 Sistem dan Teknologi Informasi |
| **Universitas** | Universitas Muhammadiyah Pringsewu (UMPRI) |

---

## 🛠️ Teknologi yang Digunakan

1. **Bahasa Pemrograman:** PHP `^8.2` *(versi lingkungan pengembangan pada file SQL dump: PHP 8.2.12)*
2. **Framework Backend:** Laravel `^12.0` *(versi terpasang di `composer.lock`: v12.77.0)*
3. **Database:** MySQL / MariaDB *(versi server pada file SQL dump: MariaDB 10.4.32, nama database: `db_pbo_carwash`)*
4. **Frontend & Styling:** Blade Template Engine, Tailwind CSS (CDN dan `@tailwindcss/vite ^4.0.0`), Alpine.js 3.x, Google Fonts (*Plus Jakarta Sans* & *JetBrains Mono*)
5. **Tools Pendukung:** Composer, Vite `^7.0.7`, PHPUnit `^11.5.50` *(terpasang 11.5.58)*, Laravel Tinker `^2.10.1` *(terpasang v2.11.1)*

---

## ✨ Daftar Fitur Aplikasi

1. **Autentikasi dan Hak Akses Berbasis Peran (RBAC)**
   Login dan logout menggunakan sesi Laravel (`AuthController`), dilengkapi opsi *ingat sesi masuk* dan tombol tampil/sembunyikan kata sandi. Hak akses dibagi menjadi **Administrator Studio (`admin`)** dan **Petugas Detailing & Bay (`petugas`)** melalui Backed Enum `UserRole` dan middleware `EnsureUserHasRole`.

2. **Dashboard Operasional dan Papan Antrean Real-Time**
   Menampilkan 4 kartu ringkasan harian (*Pendapatan Hari Ini*, *Kendaraan di Studio*, *Bilik Cuci Kosong*, dan *Member Aktif*), status setiap bilik cuci (*Tersedia*, *Terisi*, *Perbaikan*) dengan tombol pintasan **+ Isi**, serta papan antrean aktif yang memprioritaskan Member **Platinum**, **Gold**, **Silver**, lalu **Reguler**. Tersedia tombol *Mulai Cuci*, *Selesai & Bayar*, dan *Batalkan* yang otomatis memperbarui status bilik dan jumlah kunjungan member.

3. **Catat Kendaraan Masuk dan Simulasi Tarif Otomatis**
   Deteksi otomatis data member saat plat nomor diketikkan. Perhitungan biaya dan estimasi durasi ditampilkan secara langsung sesuai kategori layanan (*Express Wash* atau *Ceramic Coating*), pengali ukuran mobil, biaya tambahan (cuci kolong atau bahan kimia per lapisan *coating*), serta diskon member (**Silver 5%**, **Gold 12%**, **Platinum 20%**). Dilengkapi endpoint estimasi JSON (`/orders/estimate`), validasi `StoreWashOrderRequest`, dan penguncian transaksi database (`DB::transaction` dan `lockForUpdate()`) untuk mencegah bentrok pemilihan bilik.

4. **Riwayat dan Pencarian Transaksi**
   Pencarian riwayat berdasarkan nomor tiket antrean (`HS-YYMMDD-XXXX`), plat nomor kendaraan, atau nama pelanggan, dilengkapi filter status pengerjaan serta *pagination* 10 data per halaman.

5. **Manajemen Pelanggan Member**
   Tambah, ubah (melalui modal edit), hapus, pencarian, dan filter *tier* member. Dilengkapi pembuatan kode member otomatis (`MBR-XXXXXX`), pengaturan tingkat diskon, masa berlaku keanggotaan, dan pencatatan total kunjungan.

6. **Pengaturan Bilik Cuci (Wash Bay)**
   Seluruh pengguna dapat memantau status bilik cuci. Administrator dapat menambah bilik baru, mengubah status (`available`, `occupied`, `maintenance`), dan menghapus bilik yang belum memiliki riwayat transaksi.

7. **Manajemen Master Data (Khusus Administrator)**
   - **Katalog Paket Cuci & Coating:** CRUD paket layanan `express_wash` dan `ceramic_coating` (1–5 layer), filter kategori, pencarian, status aktif/nonaktif, dan proteksi hapus jika paket sudah digunakan pada transaksi.
   - **Kategori & Ukuran Mobil:** CRUD kategori kendaraan, pengali harga (`price_multiplier`), tambahan durasi (`extra_minutes`), dan keterangan dimensi dengan proteksi hapus bila sudah dipakai transaksi.
   - **Petugas & Detailer:** CRUD akun tim, peran akses, jadwal shift, nomor telepon, dan jumlah unit yang ditangani. Sistem mencegah penghapusan akun sendiri yang sedang login atau akun yang memiliki riwayat pengerjaan.

8. **Laporan Keuangan dan Kinerja Petugas (Khusus Administrator)**
   Rekapitulasi berdasarkan rentang tanggal mulai dan akhir untuk pendapatan bersih, pendapatan cuci cepat, pendapatan *ceramic coating*, total potongan member, serta jumlah unit selesai dan total nilai transaksi per petugas.

9. **Antarmuka Responsif, Mode Gelap/Terang, dan Panduan Halaman**
   Tata letak menyesuaikan layar desktop (tabel) dan perangkat mobile/tablet (kartu), dukungan tema gelap/terang tersimpan di `localStorage`, serta panel panduan penggunaan (tombol `?`) di setiap halaman.

---

## 🧩 Pemetaan Implementasi 14 Materi PBO

| No | Materi PBO | Implementasi / Nama Class | Lokasi File & Penjelasan |
| :-: | :--- | :--- | :--- |
| 1 | **Konsep Dasar PBO** | Pemodelan domain bisnis cuci mobil & detailing dengan pemisahan tanggung jawab antar *layer*. | `app/Domain/`, `app/Models/`, `app/Services/`, `app/Http/` |
| 2 | **Class & Object** | `BayQueueTicket`, `WashOrder`, `WashBay`, `ServicePackage`, `VehicleType`, `Membership`, `User` | `app/Domain/Entities/BayQueueTicket.php`, `app/Models/*.php`. Contoh instansiasi: `new BayQueueTicket($order)` di `app/Services/QueueManagementService.php`. |
| 3 | **Property & Method** | `BayQueueTicket`, `Membership` (serta model lainnya) | `app/Domain/Entities/BayQueueTicket.php` (properti `$order`; method `getStatusLabel()`, `getPriorityWeight()`, `toDisplayCard()`)<br>`app/Models/Membership.php` (properti `$fillable`; method `washOrders()`, `isExpired()`). |
| 4 | **Constructor & Destructor** | `AbstractWashService`, `ExpressWashService`, `CeramicCoatingService` | `app/Domain/Services/AbstractWashService.php` (`__construct()` untuk inisialisasi & validasi state; `__destruct()` untuk pencatatan lifecycle objek ke log), `ExpressWashService.php`, `CeramicCoatingService.php`. |
| 5 | **Encapsulation** | `AbstractWashService`, `BayQueueTicket`, `ExpressWashService`, `CeramicCoatingService` | `AbstractWashService.php` (properti `private` `$basePrice`, `$baseDurationMinutes`; `protected` `$vehicleMultiplier`, `$vehicleExtraMinutes`, `$serviceName`; getter/setter tervalidasi)<br>`BayQueueTicket.php` (`private WashOrder $order`)<br>`ExpressWashService.php` (`private bool $includeUnderbodyFlush`)<br>`CeramicCoatingService.php` (`private int $coatingLayers`). |
| 6 | **Inheritance (Pewarisan)** | Parent: `AbstractWashService`<br>Child: `ExpressWashService`, `CeramicCoatingService` | `app/Domain/Services/ExpressWashService.php` dan `CeramicCoatingService.php` melakukan `extends AbstractWashService` dan memanggil `parent::__construct()`. |
| 7 | **Polymorphism** | `ExpressWashService`, `CeramicCoatingService` | Keduanya meng-override `calculateTotalCost()`, `estimateDurationMinutes()`, dan `getProcessProtocol()` dengan rumus tarif, durasi, dan SOP yang berbeda sesuai jenis layanan. |
| 8 | **Abstraction** | `AbstractWashService` | `app/Domain/Services/AbstractWashService.php` mendeklarasikan `abstract class` dan 3 *abstract method* wajib: `calculateTotalCost()`, `estimateDurationMinutes()`, `getProcessProtocol()`. |
| 9 | **Interface** | `QueueDisplayInterface` & `BayQueueTicket` | `app/Interfaces/QueueDisplayInterface.php` (kontrak method `toDisplayCard()`, `getStatusLabel()`, `getPriorityWeight()`) yang diimplementasikan oleh `BayQueueTicket.php` (`implements QueueDisplayInterface`). |
| 10 | **Static Property, Constant & Static Method** | `MembershipDiscountPolicy`, `WashServiceFactory`, `CeramicCoatingService` | `app/Domain/Policies/MembershipDiscountPolicy.php` (konstanta `SILVER_DISCOUNT`, `GOLD_DISCOUNT`, `PLATINUM_DISCOUNT`; static method `resolveDiscountRate()`, `calculateDiscountAmount()`)<br>`app/Services/WashServiceFactory.php` (static factory method `make()`)<br>`app/Domain/Services/CeramicCoatingService.php` (konstanta `LAYER_CHEMICAL_COST`, `CURING_MINUTES_PER_LAYER`). |
| 11 | **Final Class & Trait** | `MembershipDiscountPolicy` (`final class`) & `HasRupiahFormatter` (`trait`) | `app/Domain/Policies/MembershipDiscountPolicy.php` (dikunci dengan `final` agar tidak dapat diwarisi)<br>`app/Traits/HasRupiahFormatter.php` (`formatRupiah()`, `formatDuration()` digunakan pada `AbstractWashService` dan `BayQueueTicket`). |
| 12 | **Namespace & Autoloading (PSR-4)** | Pemetaan namespace `App\`, `Database\Factories\`, dan `Database\Seeders\` | Dikonfigurasi pada `composer.json` dan diterapkan pada seluruh direktori di dalam `app/` (`Domain/`, `Enums/`, `Exceptions/`, `Http/`, `Interfaces/`, `Models/`, `Services/`, `Traits/`). |
| 13 | **Exception Handling** | `BayUnavailableException`, `InvalidWashServiceException` | `app/Exceptions/BayUnavailableException.php` & `InvalidWashServiceException.php` (dengan method `render()`). Dilempar pada `AbstractWashService`, `CeramicCoatingService`, `WashServiceFactory`, dan `QueueManagementService`, lalu ditangkap dengan `try-catch` di `app/Http/Controllers/WashOrderController.php`. |
| 14 | **Enums, Dependency Injection & Service Layer** | `UserRole`, `QueueManagementService`, `DetailingReportService` | `app/Enums/UserRole.php` (Backed Enum `ADMIN = 'admin'`, `PETUGAS = 'petugas'`)<br>`QueueManagementService` diinjeksikan ke `DashboardController` & `WashOrderController`<br>`DetailingReportService` diinjeksikan ke `ReportController`. |

---

## 🚀 Panduan Instalasi & Konfigurasi Database

### Prasyarat
- PHP `>= 8.2` dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, dan `json`
- Composer
- MySQL / MariaDB (misalnya Laragon atau XAMPP)
- Git

### Langkah-langkah Instalasi

1. **Clone repository dan masuk ke folder proyek:**
   ```bash
   git clone https://github.com/2025606601067-coder/pbo-laravel-17-carwash.git
   cd pbo-laravel-17-carwash
   ```

2. **Install dependensi PHP melalui Composer:**
   ```bash
   composer install
   ```

3. **Salin file environment dan buat application key:**
   - Git Bash / Linux / macOS:
     ```bash
     cp .env.example .env
     ```
   - Command Prompt Windows:
     ```cmd
     copy .env.example .env
     ```
   - Generate key:
     ```bash
     php artisan key:generate
     ```

4. **Buat database baru di MySQL / phpMyAdmin:**
   Buat database dengan nama:
   ```sql
   db_pbo_carwash
   ```

5. **Sesuaikan konfigurasi `.env`:**
   Ubah konfigurasi aplikasi dan koneksi database dari `sqlite` menjadi `mysql`:
   ```env
   APP_NAME="RV CARWASH"
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_pbo_carwash
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Siapkan struktur tabel dan data awal:**
   Import file `database/db_pbo_carwash.sql` ke database `db_pbo_carwash` melalui phpMyAdmin (atau jalankan migrasi & seeder jika diperlukan).

7. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```

8. **Akses aplikasi di browser:**
   Buka alamat `http://127.0.0.1:8000`

### 🔑 Catatan Akun Login
- Jika melakukan **import `database/db_pbo_carwash.sql`**, akun administrator yang tersedia adalah `admin19@rv.id` *(kata sandi mengikuti konfigurasi yang disimpan saat ekspor database)*.
- Jika menjalankan **`php artisan migrate --seed`**, akun admin dan petugas dibuat otomatis oleh `database/seeders/DatabaseSeeder.php` dengan kata sandi bawaan `password123` *(silakan cek email akun masing-masing di file tersebut)*.

### 🧪 Pengujian Otomatis (Opsional)
```bash
php artisan test
```

---

## 📸 Screenshot Tampilan Aplikasi

### 1. Halaman Login
![Halaman Login](docs/screenshots/login.png)

### 2. Dashboard dan Papan Antrean Bilik Cuci
![Dashboard](docs/screenshots/dashboard.png)
![Papan Antrean](docs/screenshots/queue.png)

### 3. Form Catat Kendaraan Masuk dan Simulasi Tarif
![Catat Kendaraan Masuk](docs/screenshots/create-order.png)
![Riwayat Kendaraan Masuk](docs/screenshots/history-order.png)

### 4. Manajemen Pelanggan Member dan Bilik Cuci
![Manajemen Member](docs/screenshots/memberships.png)
![Bilik Cuci](docs/screenshots/bays.png)

### 5. Paket Cuci & Coating
![Paket Cuci & Coating](docs/screenshots/katalog.png)

### 6. Kategori & Ukuran Mobil
![Kategori & Ukuran Mobil](docs/screenshots/category.png)

### 7. Akun Admin & Petugas
![Akun Admin & Petugas](docs/screnshots/auth.png)

### 8. Laporan Keuangan dan Kinerja Petugas
![Laporan Keuangan](docs/screenshots/financial-reports.png)

---

## 🎥 Video Demonstrasi Aplikasi

Tonton video demonstrasi aplikasi dan penjelasan implementasi 14 materi PBO melalui tautan berikut:

- **YouTube:** [https://youtu.be/jamzEmiWLxI](https://youtu.be/jamzEmiWLxI)
