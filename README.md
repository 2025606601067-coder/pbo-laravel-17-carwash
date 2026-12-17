1. Nama & Deskripsi Aplikasi

RV CARWASH adalah aplikasi web manajemen operasional pencucian kendaraan (Express Wash) dan studio perawatan bodi kendaraan (Nano Ceramic Coating & Auto Detailing) yang dibangun menggunakan framework Laravel dengan pendekatan Pemrograman Berbasis Objek (PBO).

Aplikasi ini mengelola alur kerja harian tempat cuci mobil, mulai dari pencatatan kendaraan masuk, pembagian bilik cuci (Wash Bay) secara real-time, pengurutan antrean berdasarkan prioritas tingkat member, perhitungan tarif dan estimasi durasi secara dinamis sesuai ukuran kendaraan dan jumlah lapisan coating, hingga rekapitulasi laporan keuangan serta kinerja petugas.

2. Identitas Mahasiswa

    Nama: Revianda Yulistyo
    NPM: 2025606601067
    Kelas: B
    Program Studi: S1 Sistem dan Teknologi Informasi, Universitas Muhammadiyah Pringsewu (UMPRI)

3. Teknologi yang Digunakan
    1. Bahasa Pemrograman: PHP ^8.2 (versi pada lingkungan pengembangan di file SQL dump: PHP 8.2.12)
    2. Framework Backend: Laravel ^12.0 (versi terpasang di composer.lock: v12.77.0)
    3. Database: MySQL / MariaDB (versi server pada file SQL dump: MariaDB 10.4.32, nama database: db_pbo_carwash)
    4. Frontend & Styling: Blade Template Engine, Tailwind CSS (CDN dan @tailwindcss/vite ^4.0.0), Alpine.js 3.x, Google Fonts (Plus Jakarta Sans dan JetBrains Mono)
    5. Tools Pendukung: Composer, Vite ^7.0.7, PHPUnit ^11.5.50 (terpasang 11.5.58), Laravel Tinker ^2.10.1 (terpasang v2.11.1)

4. Daftar Fitur Aplikasi
    1. Autentikasi dan Hak Akses Berbasis Peran (RBAC)
       Login dan logout menggunakan sesi Laravel (AuthController), dilengkapi opsi ingat sesi masuk dan tombol tampil/sembunyikan kata sandi. Hak akses dibagi menjadi Administrator Studio (admin) dan Petugas Detailing & Bay (petugas) melalui Backed Enum UserRole dan middleware EnsureUserHasRole.

    2. Dashboard Operasional dan Papan Antrean Real-Time
       Menampilkan 4 kartu ringkasan harian (Pendapatan Hari Ini, Kendaraan di Studio, Bilik Cuci Kosong, dan Member Aktif), status setiap bilik cuci (Tersedia, Terisi, Perbaikan) dengan tombol pintasan + Isi, serta papan antrean aktif yang memprioritaskan Member Platinum, Gold, Silver, lalu Reguler. Tersedia tombol Mulai Cuci, Selesai & Bayar, dan Batalkan yang otomatis memperbarui status bilik dan jumlah kunjungan member.

    3. Catat Kendaraan Masuk dan Simulasi Tarif Otomatis
       Deteksi otomatis data member saat plat nomor diketikkan. Perhitungan biaya dan estimasi durasi ditampilkan secara langsung sesuai kategori layanan (Express Wash atau Ceramic Coating), pengali ukuran mobil, biaya tambahan (cuci kolong atau bahan kimia per lapisan coating), serta diskon member (Silver 5%, Gold 12%, Platinum 20%). Dilengkapi endpoint estimasi JSON (/orders/estimate), validasi StoreWashOrderRequest, dan penguncian transaksi database (DB::transaction dan lockForUpdate()) untuk mencegah bentrok pemilihan bilik.

    4. Riwayat dan Pencarian Transaksi
       Pencarian riwayat berdasarkan nomor tiket antrean (HS-YYMMDD-XXXX), plat nomor kendaraan, atau nama pelanggan, dilengkapi filter status pengerjaan serta pagination 10 data per halaman.

    5. Manajemen Pelanggan Member
       Tambah, ubah (melalui modal edit), hapus, pencarian, dan filter tier member. Pembuatan kode member otomatis (MBR-XXXXXX), pengaturan tingkat diskon, masa berlaku keanggotaan, dan pencatatan total kunjungan.

    6. Pengaturan Bilik Cuci (Wash Bay)
       Seluruh pengguna dapat memantau status bilik cuci. Administrator dapat menambah bilik baru, mengubah status (available, occupied, maintenance), dan menghapus bilik yang belum memiliki riwayat transaksi.

    7. Manajemen Master Data (Khusus Administrator)
    - Katalog Paket Cuci & Coating: CRUD paket layanan express_wash dan ceramic_coating (1-5 layer), filter kategori, pencarian, status aktif/nonaktif, dan proteksi hapus jika paket sudah digunakan pada transaksi.
    - Kategori & Ukuran Mobil: CRUD kategori kendaraan, pengali harga (price_multiplier), tambahan durasi (extra_minutes), dan keterangan dimensi dengan proteksi hapus bila sudah dipakai transaksi.
    - Petugas & Detailer: CRUD akun tim, peran akses, jadwal shift, nomor telepon, dan jumlah unit yang ditangani. Sistem mencegah penghapusan akun sendiri yang sedang login atau akun yang memiliki riwayat pengerjaan.
    8. Laporan Keuangan dan Kinerja Petugas (Khusus Administrator)
       Rekapitulasi berdasarkan rentang tanggal mulai dan akhir untuk pendapatan bersih, pendapatan cuci cepat, pendapatan ceramic coating, total potongan member, serta jumlah unit selesai dan total nilai transaksi per petugas.

    9. Antarmuka Responsif, Mode Gelap/Terang, dan Panduan Halaman
       Tata letak menyesuaikan layar desktop (tabel) dan perangkat mobile/tablet (kartu), dukungan tema gelap/terang tersimpan di localStorage, serta panel panduan penggunaan (tombol ?) di setiap halaman.

5. Pemetaan Implementasi 14 Materi PBO
    1. Konsep Dasar PBO
       Penerapan pemodelan domain bisnis cuci mobil dan detailing dengan pemisahan tanggung jawab antar layer.
       Letak file: app/Domain/, app/Models/, app/Services/, app/Http/

    2. Class & Object
       Nama class: BayQueueTicket, WashOrder, WashBay, ServicePackage, VehicleType, Membership, User
       Letak file:
    - app/Domain/Entities/BayQueueTicket.php
    - app/Models/WashOrder.php
    - app/Models/WashBay.php
    - app/Models/ServicePackage.php
    - app/Models/VehicleType.php
    - app/Models/Membership.php
    - app/Models/User.php
      Contoh instansiasi objek: new BayQueueTicket($order) di app/Services/QueueManagementService.php
    3. Property & Method
       Nama class: BayQueueTicket, Membership (serta model lainnya)
       Letak file:
    - app/Domain/Entities/BayQueueTicket.php (properti $order; method getStatusLabel(), getPriorityWeight(), toDisplayCard())
    - app/Models/Membership.php (properti $fillable; method washOrders(), isExpired())
    4. Constructor & Destructor
       Nama class: AbstractWashService, ExpressWashService, CeramicCoatingService
       Letak file:
    - app/Domain/Services/AbstractWashService.php (**construct() untuk inisialisasi dan validasi state; **destruct() untuk pencatatan lifecycle objek ke log)
    - app/Domain/Services/ExpressWashService.php
    - app/Domain/Services/CeramicCoatingService.php
    5. Encapsulation
       Nama class: AbstractWashService (serta BayQueueTicket, ExpressWashService, CeramicCoatingService)
       Letak file:
    - app/Domain/Services/AbstractWashService.php (properti private $basePrice, $baseDurationMinutes; protected $vehicleMultiplier, $vehicleExtraMinutes, $serviceName; getter dan setter tervalidasi: getBasePrice(), setBasePrice(), getBaseDurationMinutes(), setBaseDurationMinutes(), getServiceName())
    - app/Domain/Entities/BayQueueTicket.php (private WashOrder $order)
    - app/Domain/Services/ExpressWashService.php (private bool $includeUnderbodyFlush)
    - app/Domain/Services/CeramicCoatingService.php (private int $coatingLayers)
    6. Inheritance (Pewarisan)
       Nama class: AbstractWashService (Parent), ExpressWashService dan CeramicCoatingService (Child)
       Letak file:
    - app/Domain/Services/AbstractWashService.php
    - app/Domain/Services/ExpressWashService.php (extends AbstractWashService, memanggil parent::\_\_construct())
    - app/Domain/Services/CeramicCoatingService.php (extends AbstractWashService, memanggil parent::\_\_construct())
    7. Polymorphism
       Nama class: ExpressWashService, CeramicCoatingService
       Letak file:
    - app/Domain/Services/ExpressWashService.php
    - app/Domain/Services/CeramicCoatingService.php
      Keduanya meng-override calculateTotalCost(), estimateDurationMinutes(), dan getProcessProtocol() dengan rumus tarif, durasi, dan SOP yang berbeda sesuai jenis layanan.
    8. Abstraction
       Nama class: AbstractWashService
       Letak file: app/Domain/Services/AbstractWashService.php
       Deklarasi abstract class dan 3 abstract method wajib: calculateTotalCost(), estimateDurationMinutes(), getProcessProtocol().

    9. Interface
       Nama interface & implementasi: QueueDisplayInterface dan BayQueueTicket
       Letak file:
    - app/Interfaces/QueueDisplayInterface.php (kontrak method toDisplayCard(), getStatusLabel(), getPriorityWeight())
    - app/Domain/Entities/BayQueueTicket.php (implements QueueDisplayInterface)
    10. Static Property, Constant & Static Method
        Nama class: MembershipDiscountPolicy, WashServiceFactory, CeramicCoatingService
        Letak file:
    - app/Domain/Policies/MembershipDiscountPolicy.php (konstanta SILVER_DISCOUNT, GOLD_DISCOUNT, PLATINUM_DISCOUNT; static method resolveDiscountRate() dan calculateDiscountAmount())
    - app/Services/WashServiceFactory.php (static factory method make())
    - app/Domain/Services/CeramicCoatingService.php (konstanta LAYER_CHEMICAL_COST dan CURING_MINUTES_PER_LAYER)
    11. Final Class & Trait
        Nama class & trait: MembershipDiscountPolicy (final class) dan HasRupiahFormatter (trait)
        Letak file:
    - app/Domain/Policies/MembershipDiscountPolicy.php (dikunci dengan kata kunci final agar tidak dapat diwarisi)
    - app/Traits/HasRupiahFormatter.php (menyediakan formatRupiah() dan formatDuration(), digunakan pada AbstractWashService dan BayQueueTicket)
    12. Namespace & Autoloading (PSR-4)
        Pemetaan namespace App\, Database\Factories\, dan Database\Seeders\ secara PSR-4.
        Letak file:
    - composer.json
    - Direktori: app/Domain/Entities/, app/Domain/Policies/, app/Domain/Services/, app/Enums/, app/Exceptions/, app/Http/Controllers/, app/Http/Middleware/, app/Http/Requests/, app/Interfaces/, app/Models/, app/Services/, app/Traits/
    13. Exception Handling
        Nama class: BayUnavailableException, InvalidWashServiceException
        Letak file:
    - app/Exceptions/BayUnavailableException.php (custom exception dengan method render())
    - app/Exceptions/InvalidWashServiceException.php (custom exception dengan method render())
      Dilempar pada AbstractWashService, CeramicCoatingService, WashServiceFactory, dan QueueManagementService, lalu ditangkap menggunakan blok try-catch di app/Http/Controllers/WashOrderController.php.
    14. Enums, Dependency Injection & Service Layer
        Nama enum & class: UserRole, QueueManagementService, DetailingReportService
        Letak file:
    - app/Enums/UserRole.php (Backed Enum ADMIN = 'admin' dan PETUGAS = 'petugas')
    - app/Services/QueueManagementService.php (diinjeksikan melalui constructor ke DashboardController dan WashOrderController)
    - app/Services/DetailingReportService.php (diinjeksikan melalui constructor ke ReportController)
    - app/Http/Controllers/DashboardController.php
    - app/Http/Controllers/WashOrderController.php
    - app/Http/Controllers/ReportController.php

6. Panduan Instalasi & Konfigurasi Database dari Awal

    Prasyarat:
    - PHP >= 8.2 dengan ekstensi pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, dan json
    - Composer
    - MySQL / MariaDB (misalnya Laragon atau XAMPP)
    - Git

    Langkah-langkah instalasi:
    1. Clone repository dan masuk ke folder proyek:
       git clone https://github.com/2025606601067-coder/pbo-laravel-17-carwash.git
       cd pbo-laravel-17-carwash

    2. Install dependensi PHP melalui Composer:
       composer install

    3. Salin file environment dan buat application key:
    - Di Git Bash / Linux / macOS: cp .env.example .env
    - Di Command Prompt Windows: copy .env.example .env
    - Lalu jalankan: php artisan key:generate
    4. Buat database baru di MySQL / phpMyAdmin dengan nama:
       db_pbo_carwash

    5. Buka file .env dan sesuaikan konfigurasi aplikasi serta koneksi database menjadi MySQL (bawaan .env.example menggunakan sqlite):
       APP_NAME="RV CARWASH"
       APP_URL=http://127.0.0.1:8000

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=db_pbo_carwash
    DB_USERNAME=root
    DB_PASSWORD= 6. Siapkan struktur tabel dan data awal (pilih salah satu cara berikut):
    (Import SQL Dump): import file database/db_pbo_carwash.sql ke database db_pbo_carwash melalui phpMyAdmin
    7. Jalankan server pengembangan lokal:
       php artisan serve

    8. Buka browser dan akses alamat:
       http://127.0.0.1:8000

    Catatan Akun Login:
    - Jika melakukan import database/db_pbo_carwash.sql, akun administrator yang tersedia adalah admin19@rv.id (kata sandi mengikuti konfigurasi yang disimpan saat ekspor database).
    - Jika menjalankan php artisan migrate --seed, akun admin dan petugas dibuat otomatis oleh database/seeders/DatabaseSeeder.php dengan kata sandi bawaan password123 (silakan cek email akun masing-masing di file tersebut).

    Pengujian otomatis (opsional):
    php artisan test

7. Screenshot Tampilan Aplikasi yang Berjalan
    1. Halaman Login
       ![Halaman Login](docs/screenshots/login.png)

    2. Dashboard dan Papan Antrean Bilik Cuci
       ![Dashboard](docs/screenshots/dashboard.png)  
       ![Papan Antrean](docs/screenshots/queue.png)

    3. Form Catat Kendaraan Masuk dan Simulasi Tarif
       ![Catat Kendaraan Masuk](docs/screenshots/create-order.png)
       ![Riwayat Kendaraan Masuk](docs/screenshots/history-order.png)

    4. Manajemen Pelanggan Member dan Bilik Cuci
       ![Manajemen Member](docs/screenshots/memberships.png)
       ![Bilik Cuci](docs/screenshots/bays.png)

    5. Paket Cuci & Coating
       ![Paket Cuci & Coating](docs/screenshots/katalog.png)

    6. Kategori & Ukuran Mobil
       ![Kategori & Ukuran Mobil](docs/screenshots/category.png)

    7. Akun Admin & Petugas
       ![Akun Admin & Petugas](docs/screnshots/auth.png)

    8. Laporan Keuangan dan Kinerja Petugas
       ![Laporan Keuangan](docs/screenshots/financial-reports.png)

8. Tautan (Link) Video YouTube Demonstrasi
    1. Link Video Demonstrasi Aplikasi dan Penjelasan 14 Materi PBO:
       https://youtu.be/GANTI_DENGAN_ID_VIDEO_ANDA
