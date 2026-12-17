@extends('layouts.app')

@section('title', 'Beranda & Papan Antrean')
@section('header', 'Beranda & Papan Antrean Bilik Cuci')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-gradient-to-br from-sky-50 via-white to-sky-100/70 dark:from-sky-950/50 dark:via-obsidian-800 dark:to-obsidian-800 border border-sky-200/80 dark:border-sky-800/60 shadow-sm">
            <p class="text-[11px] font-mono uppercase tracking-wider text-sky-700 dark:text-sky-400 font-semibold">Pendapatan Hari Ini</p>
            <p class="text-2xl font-bold mt-2 text-sky-950 dark:text-white">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-sky-700/80 dark:text-sky-300/80 mt-2">Total transaksi selesai</p>
        </div>

        <div class="p-5 rounded-2xl bg-gradient-to-br from-amber-50 via-white to-amber-100/70 dark:from-amber-950/40 dark:via-obsidian-800 dark:to-obsidian-800 border border-amber-200/80 dark:border-amber-800/60 shadow-sm">
            <p class="text-[11px] font-mono uppercase tracking-wider text-amber-700 dark:text-amber-400 font-semibold">Kendaraan di Studio</p>
            <p class="text-2xl font-bold mt-2 text-amber-950 dark:text-white">{{ $activeQueueCount }} Unit</p>
            <p class="text-xs text-amber-700/80 dark:text-amber-300/80 mt-2">Menunggu & sedang dikerjakan</p>
        </div>

        <div class="p-5 rounded-2xl bg-gradient-to-br from-emerald-50 via-white to-emerald-100/70 dark:from-emerald-950/40 dark:via-obsidian-800 dark:to-obsidian-800 border border-emerald-200/80 dark:border-emerald-800/60 shadow-sm">
            <p class="text-[11px] font-mono uppercase tracking-wider text-emerald-700 dark:text-emerald-400 font-semibold">Bilik Cuci Kosong</p>
            <p class="text-2xl font-bold mt-2 text-emerald-950 dark:text-white">{{ $availableBaysCount }} dari {{ $totalBaysCount }} Bilik</p>
            <p class="text-xs text-emerald-700/80 dark:text-emerald-300/80 mt-2">Siap menerima kendaraan baru</p>
        </div>

        <div class="p-5 rounded-2xl bg-gradient-to-br from-indigo-50 via-white to-indigo-100/70 dark:from-indigo-950/40 dark:via-obsidian-800 dark:to-obsidian-800 border border-indigo-200/80 dark:border-indigo-800/60 shadow-sm">
            <p class="text-[11px] font-mono uppercase tracking-wider text-indigo-700 dark:text-indigo-400 font-semibold">Member Aktif</p>
            <p class="text-2xl font-bold mt-2 text-indigo-950 dark:text-white">{{ $activeMembersCount }} Pelanggan</p>
            <p class="text-xs text-indigo-700/80 dark:text-indigo-300/80 mt-2">Tier Silver, Gold & Platinum</p>
        </div>
    </div>

    <section class="space-y-3">
        <div class="flex items-center justify-between flex-wrap gap-2">
            <h3 class="text-xs font-mono uppercase tracking-wider text-slate-600 dark:text-slate-400 font-semibold">Kondisi Bilik Cuci Saat Ini</h3>
            <div class="flex items-center flex-wrap gap-4 text-xs text-slate-600 dark:text-slate-300">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Tersedia</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>Sedang Terisi</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>Perbaikan</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($bays as $bay)
                @php
                    $statusMap = [
                        'available'   => ['label' => 'Tersedia', 'card' => 'bg-emerald-50/80 dark:bg-emerald-950/30 border-emerald-300 dark:border-emerald-800/70', 'badge' => 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300', 'line' => 'border-emerald-200/70 dark:border-emerald-800/50'],
                        'occupied'    => ['label' => 'Terisi', 'card' => 'bg-sky-50/80 dark:bg-sky-950/35 border-sky-300 dark:border-sky-800/70', 'badge' => 'bg-sky-500/15 text-sky-700 dark:text-sky-300', 'line' => 'border-sky-200/70 dark:border-sky-800/50'],
                        'maintenance' => ['label' => 'Perbaikan', 'card' => 'bg-amber-50/80 dark:bg-amber-950/30 border-amber-300 dark:border-amber-800/70', 'badge' => 'bg-amber-500/15 text-amber-700 dark:text-amber-300', 'line' => 'border-amber-200/70 dark:border-amber-800/50'],
                    ];
                    $cfg = $statusMap[$bay->status] ?? $statusMap['maintenance'];
                    $typeLabel = $bay->bay_type === 'detailing' ? 'Studio Poles & Coating' : 'Bilik Cuci Hidrolik';
                @endphp

                <div class="p-4 rounded-2xl border shadow-sm transition {{ $cfg['card'] }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded-md bg-white/90 dark:bg-obsidian-800 text-slate-800 dark:text-slate-200 border border-slate-200/80 dark:border-slate-600/80 whitespace-nowrap">
                            {{ $bay->bay_code }}
                        </span>
                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full whitespace-nowrap {{ $cfg['badge'] }}">
                            {{ $cfg['label'] }}
                        </span>
                    </div>

                    <h4 class="font-bold text-sm mt-3 text-slate-900 dark:text-white">{{ $bay->name }}</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">{{ $typeLabel }}</p>

                    @if ($bay->activeOrder)
                        <div class="mt-3 pt-3 border-t {{ $cfg['line'] }} text-xs space-y-0.5">
                            <p class="font-mono font-bold text-sky-700 dark:text-sky-300">{{ $bay->activeOrder->plate_number }}</p>
                            <p class="text-slate-700 dark:text-slate-300 truncate">{{ $bay->activeOrder->servicePackage->name }}</p>
                        </div>
                    @else
                        <div class="mt-3 pt-3 border-t {{ $cfg['line'] }} flex items-center justify-between text-xs">
                            <span class="text-slate-600 dark:text-slate-400">
                                {{ $bay->status === 'available' ? 'Siap menerima kendaraan' : 'Tidak dapat digunakan' }}
                            </span>
                            @if ($bay->status === 'available')
                                <a href="{{ route('orders.create', ['bay_id' => $bay->id]) }}" class="min-h-[44px] sm:min-h-0 inline-flex items-center font-semibold text-emerald-700 dark:text-emerald-400 hover:underline whitespace-nowrap">+ Isi</a>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl overflow-hidden shadow-sm">
        <div class="px-6 py-4 bg-slate-50/80 dark:bg-obsidian-900/50 border-b border-slate-200 dark:border-slate-700/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Daftar Kendaraan dalam Antrean & Pengerjaan</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400">Urutan otomatis mendahulukan pelanggan Member Platinum, Gold, lalu Silver.</p>
            </div>
            <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-hydro-700 dark:text-hydro-400 hover:underline whitespace-nowrap">Lihat Semua Riwayat &rarr;</a>
        </div>

        <div class="divide-y divide-slate-200 dark:divide-slate-700/70">
            @forelse ($liveQueueBoard as $card)
                <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-slate-50/70 dark:hover:bg-obsidian-700/30 transition">
                    <div class="space-y-1.5 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-hydro-600 text-white whitespace-nowrap">{{ $card['queue_number'] }}</span>
                            <span class="font-mono text-sm font-bold text-slate-900 dark:text-white whitespace-nowrap">{{ $card['plate_number'] }}</span>
                            <span class="inline-flex items-center whitespace-nowrap text-xs font-semibold px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200 dark:bg-obsidian-700 dark:text-slate-200 dark:border-slate-600/80 font-mono">{{ $card['bay_code'] }}</span>

                            @if ($card['status'] === 'waiting')
                                <span class="inline-flex items-center whitespace-nowrap text-xs px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-amber-300 border border-amber-200 dark:border-amber-800/70 font-medium">Menunggu Giliran</span>
                            @else
                                <span class="inline-flex items-center whitespace-nowrap text-xs px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-800 dark:bg-sky-950/80 dark:text-sky-300 border border-sky-200 dark:border-sky-800/70 font-medium">Sedang Dikerjakan</span>
                            @endif

                            @if ($card['member_tier'])
                                <span class="inline-flex items-center whitespace-nowrap text-xs px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-950/80 dark:text-indigo-200 border border-indigo-200 dark:border-indigo-700/70 font-semibold capitalize">
                                    Member {{ $card['member_tier'] }}
                                </span>
                            @endif
                        </div>

                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $card['customer_name'] }} &mdash; {{ $card['vehicle_name'] }}</p>
                        <p class="text-xs text-slate-600 dark:text-slate-400">
                            Layanan: <strong class="text-slate-800 dark:text-slate-200">{{ $card['package_name'] }}</strong> &bull; Estimasi {{ $card['formatted_duration'] }} &bull; Petugas: {{ $card['staff_name'] }}
                        </p>

                        @if (!empty($card['notes']))
                            <p class="text-xs text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 border border-amber-200/80 dark:border-amber-800/60 rounded-lg px-2.5 py-1 inline-block">
                                Catatan: {{ $card['notes'] }}
                            </p>
                        @endif
                    </div>

                    <div class="flex items-center justify-between lg:justify-end gap-3 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-700/50 shrink-0">
                        <span class="text-sm font-bold font-mono text-slate-900 dark:text-white whitespace-nowrap">{{ $card['formatted_total'] }}</span>

                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('orders.status', $card['id']) }}">
                                @csrf
                                @method('PATCH')
                                @if ($card['status'] === 'waiting')
                                    <input type="hidden" name="status" value="in_progress">
                                    <button type="submit" class="min-h-[44px] sm:min-h-[34px] px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer whitespace-nowrap">
                                        Mulai Cuci
                                    </button>
                                @else
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="min-h-[44px] sm:min-h-[34px] px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer whitespace-nowrap">
                                        Selesai & Bayar
                                    </button>
                                @endif
                            </form>

                            <form method="POST" action="{{ route('orders.status', $card['id']) }}" onsubmit="return confirm('Batalkan tiket antrean {{ $card['queue_number'] }} ({{ $card['plate_number'] }})?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="min-h-[44px] sm:min-h-[34px] px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-300 dark:hover:bg-rose-950/50 dark:hover:text-rose-300 dark:hover:border-rose-700 text-xs font-medium transition cursor-pointer whitespace-nowrap">
                                    Batalkan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center space-y-3">
                    <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada kendaraan yang mengantre saat ini.</p>
                    <a href="{{ route('orders.create') }}" class="inline-flex items-center min-h-[44px] px-4 py-2 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-xs font-semibold">
                        + Catat Kendaraan Pertama
                    </a>
                </div>
            @endforelse
        </div>
    </section>
@endsection