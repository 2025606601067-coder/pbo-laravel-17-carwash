<!DOCTYPE html>
<html lang="id" x-data="{
    dark: localStorage.getItem('hs_theme') === 'dark',
    sidebarOpen: false,
    helpOpen: false,
    toggleTheme() {
        this.dark = !this.dark;
        localStorage.setItem('hs_theme', this.dark ? 'dark' : 'light');
    }
}" :class="{ 'dark': dark }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rv CarWash') &mdash; Car Wash & Auto Detailing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        hydro: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            950: '#082f49',
                        },
                        obsidian: {
                            700: '#252f42',
                            800: '#161b26',
                            900: '#0f131b',
                            950: '#090c12',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html.dark {
            color-scheme: dark;
        }
    </style>
</head>

<body
    class="bg-slate-50 text-slate-800 dark:bg-obsidian-950 dark:text-slate-100 font-sans antialiased transition-colors duration-200 overflow-x-hidden">
    @php
        $helpGuide = match (true) {
            request()->routeIs('dashboard') => [
                'badge' => 'Panduan Halaman: Beranda & Antrean',
                'title' => 'Cara Memantau Bilik Cuci & Mengelola Antrean Aktif',
                'steps' => [
                    'Pantau 4 kartu ringkasan atas untuk melihat omzet selesai hari ini, jumlah unit di studio, dan bilik cuci yang kosong.',
                    'Periksa warna kartu bilik cuci: Hijau (Tersedia), Biru (Sedang Terisi), dan Kuning (Dalam Perbaikan).',
                    'Pada daftar antrean di bawah, sistem otomatis memprioritaskan Member Platinum, Gold, lalu Silver. Klik "Mulai Cuci" saat mobil masuk bilik, dan "Selesai & Bayar" setelah pengerjaan tuntas agar bilik otomatis kosong kembali.',
                ],
                'tip' => 'Klik "+ Isi" pada kartu bilik berwarna hijau untuk langsung mencatat kendaraan baru ke bilik tersebut.',
            ],
            request()->routeIs('orders.create') => [
                'badge' => 'Panduan Halaman: Catat Kendaraan Masuk',
                'title' => 'Langkah Membuat Tiket Antrean & Simulasi Tarif',
                'steps' => [
                    'Ketik Plat Nomor Kendaraan terlebih dahulu; jika terdaftar sebagai member aktif, nama pelanggan dan diskon member akan terisi otomatis.',
                    'Pilih Kategori Ukuran Mobil dan Paket Layanan untuk melihat rincian harga, pengali tarif, diskon, serta SOP pengerjaan di panel kanan secara real-time.',
                    'Pilih Bilik Cuci (Wash Bay) yang berstatus Tersedia dan Petugas Penanggung Jawab, lalu klik "Simpan Tiket Antrean".',
                ],
                'tip' => 'Jika pilihan Bilik Cuci kosong/tidak bisa dipilih, berarti seluruh bilik sedang terisi atau berstatus Perbaikan. Ubah status bilik di menu "Bilik Cuci (Wash Bay)".',
            ],
            request()->routeIs('orders.index') => [
                'badge' => 'Panduan Halaman: Riwayat Transaksi',
                'title' => 'Cara Mencari & Memfilter Data Transaksi',
                'steps' => [
                    'Gunakan kolom pencarian untuk melacak transaksi berdasarkan nomor tiket antrean (HS-...), plat nomor kendaraan, atau nama pelanggan.',
                    'Gunakan dropdown status untuk menyaring tiket yang masih Menunggu, Sedang Dicuci, Selesai, atau Dibatalkan.',
                    'Periksa kolom Total Biaya untuk melihat nominal akhir beserta potongan diskon member yang diterapkan pada transaksi tersebut.',
                ],
                'tip' => 'Untuk mengubah status pengerjaan tiket yang masih aktif, kembali ke halaman "Ringkasan & Antrean".',
            ],
            request()->routeIs('bays.*') => [
                'badge' => 'Panduan Halaman: Bilik Cuci (Wash Bay)',
                'title' => 'Mengatur Ketersediaan & Kapasitas Bilik Studio',
                'steps' => [
                    'Periksa status setiap bilik: Tersedia (siap menerima antrean), Sedang Terisi (ada kendaraan aktif), atau Dalam Perbaikan (dikunci sementara).',
                    'Admin dapat mengubah status bilik dari "Perbaikan" menjadi "Tersedia" menggunakan dropdown status lalu klik tombol "Ubah".',
                    'Gunakan formulir di bagian atas untuk menambahkan slot bilik cuci hidrolik atau studio detailing baru dengan kode unik.',
                ],
                'tip' => 'Hindari mengubah status bilik "Sedang Terisi" menjadi "Tersedia" secara manual sebelum transaksi di antrean diselesaikan.',
            ],
            request()->routeIs('memberships.*') => [
                'badge' => 'Panduan Halaman: Pelanggan Member',
                'title' => 'Pendaftaran Member & Skema Diskon Otomatis',
                'steps' => [
                    'Isi nama pelanggan, nomor WhatsApp, plat nomor unik, tingkat tier, dan tanggal masa berlaku pada formulir atas untuk mendaftarkan member baru.',
                    'Setiap tier memberikan potongan otomatis saat transaksi: Silver (5%), Gold (12%), dan Platinum (20%), sekaligus prioritas urutan antrean lebih tinggi.',
                    'Gunakan tombol "Edit" untuk memperpanjang masa berlaku atau menaikkan tier pelanggan lama.',
                ],
                'tip' => 'Pastikan penulisan plat nomor konsisten (contoh: B 1234 XYZ) agar sistem langsung mengenalinya saat input kendaraan masuk.',
            ],
            request()->routeIs('packages.*') => [
                'badge' => 'Panduan Halaman: Paket Cuci & Coating',
                'title' => 'Mengelola Katalog Layanan & Parameter Coating',
                'steps' => [
                    'Tambahkan paket baru dengan memilih kategori "Cuci Cepat (Express)" atau "Poles & Coating" beserta tarif dasar dan estimasi durasi.',
                    'Khusus kategori Poles & Coating, tentukan jumlah lapisan (1–5 layer) yang otomatis memengaruhi kalkulasi biaya kimia dan durasi curing.',
                    'Klik "Edit" dan hapus centang status aktif jika ingin menyembunyikan paket dari formulir transaksi tanpa menghapus riwayat lama.',
                ],
                'tip' => 'Paket yang sudah pernah digunakan pada riwayat transaksi tidak dapat dihapus demi menjaga integritas data laporan.',
            ],
            request()->routeIs('vehicles.*') => [
                'badge' => 'Panduan Halaman: Kategori & Ukuran Mobil',
                'title' => 'Pengaturan Pengali Tarif & Tambahan Durasi',
                'steps' => [
                    'Atur Pengali Harga (Multiplier) sesuai dimensi kendaraan (misalnya 1.00x untuk City Car dan 1.35x untuk Big SUV/MPV).',
                    'Isi Tambahan Durasi (Menit) untuk menyesuaikan estimasi waktu pengerjaan pada bodi kendaraan yang lebih besar.',
                    'Perubahan nilai pada tabel akan langsung berlaku pada simulasi biaya transaksi berikutnya.',
                ],
                'tip' => 'Gunakan kelipatan 0.05 pada pengali harga agar perhitungan tarif tetap rapi dan mudah dipahami kasir.',
            ],
            request()->routeIs('staff.*') => [
                'badge' => 'Panduan Halaman: Petugas & Detailer',
                'title' => 'Manajemen Akun Tim, Shift & Hak Akses',
                'steps' => [
                    'Buat akun baru dengan memilih peran "Petugas Studio" (operasional harian) atau "Administrator" (akses penuh master data & laporan keuangan).',
                    'Catat jadwal shift masing-masing petugas untuk memudahkan penugasan saat kendaraan masuk.',
                    'Gunakan tombol "Edit" untuk memperbarui shift, peran, atau mereset kata sandi akun petugas.',
                ],
                'tip' => 'Demi keamanan sistem, Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif login.',
            ],
            request()->routeIs('reports.*') => [
                'badge' => 'Panduan Halaman: Laporan Keuangan',
                'title' => 'Analisis Pendapatan Bersih & Kinerja Petugas',
                'steps' => [
                    'Tentukan rentang "Tanggal Mulai" dan "Tanggal Akhir" lalu klik "Tampilkan Laporan" untuk merekap seluruh transaksi berstatus Selesai.',
                    'Bandingkan kontribusi pendapatan antara layanan Cuci Cepat dan Ceramic Coating serta total potongan diskon member.',
                    'Evaluasi jumlah unit kendaraan yang diselesaikan dan nilai omzet masing-masing petugas pada bagian bawah halaman.',
                ],
                'tip' => 'Hanya transaksi dengan status "Selesai" yang dihitung ke dalam pendapatan bersih laporan.',
            ],
            default => [
                'badge' => 'Panduan Penggunaan Sistem',
                'title' => 'Alur Operasional Harian HydroShield',
                'steps' => [
                    'Catat kedatangan mobil melalui menu "Catat Kendaraan Masuk" dan alokasikan ke bilik cuci yang tersedia.',
                    'Pantau progres pencucian atau detailing di "Ringkasan & Antrean" lalu perbarui status pengerjaan secara berkala.',
                    'Selesaikan transaksi setelah pembayaran diterima agar bilik cuci otomatis terbuka untuk pelanggan berikutnya.',
                ],
                'tip' => 'Gunakan tombol Mode Gelap/Terang di pojok kanan atas sesuai kenyamanan pencahayaan area kasir.',
            ],
        };
    @endphp

    <div class="min-h-screen flex">
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden" style="display: none;"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-72 bg-white dark:bg-obsidian-900 border-r border-slate-200 dark:border-slate-800 flex flex-col transition-transform duration-200 ease-out">
            <div class="flex flex-col flex-1 min-h-0">
                <div
                    class="h-16 px-5 shrink-0 flex items-center justify-between border-b border-slate-200 dark:border-slate-800">
                    <div class="flex items-center gap-3 min-w-0">
                        <div
                            class="w-9 h-9 rounded-xl bg-hydro-600 text-white flex items-center justify-center font-mono font-bold text-sm shadow-sm shrink-0">
                            HS
                        </div>
                        {{-- Ganti teks judul di bawah sesuai nama usaha yang diinginkan --}}
                        <p
                            class="font-bold text-base tracking-tight text-slate-900 dark:text-white leading-tight truncate">
                            RV CARWASH
                        </p>
                    </div>
                    <button type="button" @click="sidebarOpen = false"
                        class="lg:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-lg text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 text-xl cursor-pointer"
                        aria-label="Tutup Menu">
                        &times;
                    </button>
                </div>

                <nav class="p-4 space-y-6 flex-1 overflow-y-auto">
                    <div>
                        <p
                            class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Operasional Harian</p>
                        <div class="space-y-1">
                            <a href="{{ route('dashboard') }}"
                                class="flex items-center min-h-[44px] sm:min-h-[40px] px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('dashboard') ? 'bg-hydro-50 text-hydro-700 border border-hydro-200/80 dark:bg-hydro-900/50 dark:text-hydro-300 dark:border-hydro-700/60 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 font-medium border border-transparent' }}">
                                <span>Ringkasan & Antrean</span>
                            </a>
                            <a href="{{ route('orders.create') }}"
                                class="flex items-center min-h-[44px] sm:min-h-[40px] px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('orders.create') ? 'bg-hydro-50 text-hydro-700 border border-hydro-200/80 dark:bg-hydro-900/50 dark:text-hydro-300 dark:border-hydro-700/60 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 font-medium border border-transparent' }}">
                                <span>Catat Kendaraan Masuk</span>
                            </a>
                            <a href="{{ route('orders.index') }}"
                                class="flex items-center min-h-[44px] sm:min-h-[40px] px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('orders.index') ? 'bg-hydro-50 text-hydro-700 border border-hydro-200/80 dark:bg-hydro-900/50 dark:text-hydro-300 dark:border-hydro-700/60 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 font-medium border border-transparent' }}">
                                <span>Riwayat Transaksi</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p
                            class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Layanan & Pelanggan</p>
                        <div class="space-y-1">
                            <a href="{{ route('bays.index') }}"
                                class="flex items-center min-h-[44px] sm:min-h-[40px] px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('bays.*') ? 'bg-hydro-50 text-hydro-700 border border-hydro-200/80 dark:bg-hydro-900/50 dark:text-hydro-300 dark:border-hydro-700/60 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 font-medium border border-transparent' }}">
                                Bilik Cuci (Wash Bay)
                            </a>
                            <a href="{{ route('memberships.index') }}"
                                class="flex items-center min-h-[44px] sm:min-h-[40px] px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('memberships.*') ? 'bg-hydro-50 text-hydro-700 border border-hydro-200/80 dark:bg-hydro-900/50 dark:text-hydro-300 dark:border-hydro-700/60 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 font-medium border border-transparent' }}">
                                Pelanggan Member
                            </a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('packages.index') }}"
                                    class="flex items-center min-h-[44px] sm:min-h-[40px] px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('packages.*') ? 'bg-hydro-50 text-hydro-700 border border-hydro-200/80 dark:bg-hydro-900/50 dark:text-hydro-300 dark:border-hydro-700/60 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 font-medium border border-transparent' }}">
                                    Paket Cuci & Coating
                                </a>
                                <a href="{{ route('vehicles.index') }}"
                                    class="flex items-center min-h-[44px] sm:min-h-[40px] px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('vehicles.*') ? 'bg-hydro-50 text-hydro-700 border border-hydro-200/80 dark:bg-hydro-900/50 dark:text-hydro-300 dark:border-hydro-700/60 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 font-medium border border-transparent' }}">
                                    Kategori & Ukuran Mobil
                                </a>
                                <a href="{{ route('staff.index') }}"
                                    class="flex items-center min-h-[44px] sm:min-h-[40px] px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('staff.*') ? 'bg-hydro-50 text-hydro-700 border border-hydro-200/80 dark:bg-hydro-900/50 dark:text-hydro-300 dark:border-hydro-700/60 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 font-medium border border-transparent' }}">
                                    Petugas & Detailer
                                </a>
                            @endif
                        </div>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <div>
                            <p
                                class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Administrasi & Laporan</p>
                            <div class="space-y-1">
                                <a href="{{ route('reports.index') }}"
                                    class="flex items-center min-h-[44px] sm:min-h-[40px] px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('reports.*') ? 'bg-hydro-50 text-hydro-700 border border-hydro-200/80 dark:bg-hydro-900/50 dark:text-hydro-300 dark:border-hydro-700/60 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 font-medium border border-transparent' }}">
                                    Laporan Keuangan
                                </a>
                            </div>
                        </div>
                    @endif
                </nav>
            </div>

            <div
                class="p-4 shrink-0 border-t border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-obsidian-950/60">
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-900 dark:text-white truncate">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">
                            {{ auth()->user()->role->label() }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="min-h-[44px] sm:min-h-[34px] px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 lg:pl-72 flex flex-col min-w-0">
            <header
                class="sticky top-0 z-30 h-16 bg-white/90 dark:bg-obsidian-900/90 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 px-4 sm:px-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true"
                        class="lg:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 cursor-pointer"
                        aria-label="Buka Navigasi">
                        &#9776;
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white truncate">
                        @yield('header', 'Ringkasan Operasional')
                    </h1>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" @click="helpOpen = !helpOpen" :aria-expanded="helpOpen"
                        aria-label="Buka atau tutup panduan halaman"
                        :class="helpOpen ? 'bg-hydro-600 text-white border-hydro-600' : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800'"
                        class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[34px] px-3 py-1.5 rounded-xl text-xs font-semibold border transition cursor-pointer">
                        ?
                    </button>
                    <button type="button" @click="toggleTheme()"
                        class="min-h-[44px] sm:min-h-[34px] px-3 py-1.5 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-800 transition cursor-pointer"
                        x-text="dark ? 'Mode Terang' : 'Mode Gelap'"></button>
                </div>
            </header>

            <div x-show="helpOpen" x-transition @keydown.escape.window="helpOpen = false"
                class="bg-hydro-50/90 dark:bg-obsidian-900 border-b border-hydro-200 dark:border-hydro-900/70 px-4 sm:px-6 py-4 text-xs text-slate-700 dark:text-slate-300"
                style="display: none;">
                <div class="max-w-7xl mx-auto flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                    <div class="space-y-2.5 max-w-4xl">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span
                                class="font-mono text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-hydro-600/15 text-hydro-700 dark:bg-hydro-900/60 dark:text-hydro-300">
                                {{ $helpGuide['badge'] }}
                            </span>
                            <h2 class="font-bold text-sm text-slate-900 dark:text-white">{{ $helpGuide['title'] }}</h2>
                        </div>

                        <ol
                            class="list-decimal list-inside space-y-1 leading-relaxed text-slate-700 dark:text-slate-300">
                            @foreach ($helpGuide['steps'] as $step)
                                <li>{{ $step }}</li>
                            @endforeach
                        </ol>

                        <p
                            class="px-3 py-2 rounded-xl bg-white/80 dark:bg-obsidian-800 border border-hydro-200/80 dark:border-slate-700 text-[11px] text-slate-600 dark:text-slate-300">
                            <strong class="text-hydro-700 dark:text-hydro-400">Tips Cepat:</strong>
                            {{ $helpGuide['tip'] }}
                        </p>
                    </div>

                    <button type="button" @click="helpOpen = false"
                        class="self-start min-h-[44px] sm:min-h-[34px] px-3.5 py-1.5 rounded-xl bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-obsidian-700 font-semibold text-slate-700 dark:text-slate-200 shrink-0 transition cursor-pointer">
                        Tutup Panduan
                    </button>
                </div>
            </div>

            <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">
                @if (session('success'))
                    <div
                        class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-emerald-900 dark:text-emerald-200 text-sm flex items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold">Berhasil Disimpan</p>
                            <p class="text-xs mt-0.5 opacity-90">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-rose-900 dark:text-rose-200 text-sm">
                        <p class="font-semibold">Perhatian &mdash; Tindakan Tidak Dapat Diproses</p>
                        <p class="text-xs mt-0.5 opacity-90">{{ session('error') }}</p>
                        <p class="text-[11px] mt-1.5 font-medium text-rose-700 dark:text-rose-300">Saran: Periksa
                            ketersediaan bilik cuci atau selesaikan antrean aktif terlebih dahulu.</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 text-amber-900 dark:text-amber-200 text-sm">
                        <p class="font-semibold mb-1">Mohon periksa kembali isian formulir Anda:</p>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>