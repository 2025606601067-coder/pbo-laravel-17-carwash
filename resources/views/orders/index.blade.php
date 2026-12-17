@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('header', 'Riwayat & Pencarian Transaksi')

@section('content')
    <form method="GET" action="{{ route('orders.index') }}"
        class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row gap-3 shadow-sm">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari plat nomor, kode antrean, atau nama pelanggan..."
            class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
        <select name="status"
            class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm">
            <option value="">Semua Status</option>
            <option value="waiting" @selected(request('status') === 'waiting')>Menunggu</option>
            <option value="in_progress" @selected(request('status') === 'in_progress')>Sedang Dicuci</option>
            <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
        </select>
        <div class="flex gap-2">
            <button type="submit"
                class="flex-1 sm:flex-initial min-h-[44px] sm:min-h-[38px] px-4 py-2 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-sm font-semibold transition cursor-pointer">Filter</button>
            @if(request()->filled('search') || request()->filled('status'))
                <a href="{{ route('orders.index') }}"
                    class="min-h-[44px] sm:min-h-[38px] px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 text-xs sm:text-sm font-semibold inline-flex items-center justify-center hover:bg-slate-100 dark:hover:bg-obsidian-700 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div
        class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl overflow-hidden shadow-sm">
        <div class="divide-y divide-slate-200 dark:divide-slate-700/70 lg:hidden">
            @forelse($orders as $order)
                @php
                    $badge = match ($order->status) {
                        'completed' => ['Selesai', 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'],
                        'in_progress' => ['Dikerjakan', 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'],
                        'cancelled' => ['Dibatalkan', 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300'],
                        default => ['Menunggu', 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300'],
                    };
                @endphp
                <div class="p-4 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="font-mono text-xs text-slate-500">{{ $order->queue_number }}</span>
                            <span
                                class="font-mono font-bold text-sm text-slate-900 dark:text-white">{{ $order->plate_number }}</span>
                        </div>
                        <span class="shrink-0 text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $badge[1] }}">
                            {{ $badge[0] }}
                        </span>
                    </div>

                    <div class="space-y-0.5">
                        <p class="font-semibold text-sm text-slate-900 dark:text-white">{{ $order->customer_name }}</p>
                        <p class="text-xs text-slate-600 dark:text-slate-300">{{ $order->vehicleType->name }}
                            ({{ $order->servicePackage->name }})</p>
                        <p class="text-xs font-mono text-slate-500">{{ $order->washBay->bay_code }} &bull; Petugas:
                            {{ $order->staff->name }}</p>
                    </div>

                    <div class="pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
                        <div>
                            <p class="font-mono font-bold text-sm text-slate-900 dark:text-white">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </p>
                            @if($order->discount_amount > 0)
                                <p class="text-[11px] text-emerald-600 dark:text-emerald-400">
                                    Hemat Rp {{ number_format($order->discount_amount, 0, ',', '.') }}
                                </p>
                            @endif
                        </div>
                        <span class="text-[11px] font-mono text-slate-400">
                            {{ $order->created_at?->format('d M Y, H:i') }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="px-4 py-10 text-center text-sm text-slate-500">
                    Tidak ada data transaksi yang ditemukan.
                </div>
            @endforelse
        </div>

        <div class="hidden lg:block">
            <table class="w-full text-left text-sm">
                <thead
                    class="bg-slate-50 dark:bg-obsidian-900/60 border-b border-slate-200 dark:border-slate-700 text-xs font-mono uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3.5">Antrean & Plat</th>
                        <th class="px-4 py-3.5">Pelanggan & Mobil</th>
                        <th class="px-4 py-3.5">Paket & Bilik</th>
                        <th class="px-4 py-3.5">Total Biaya</th>
                        <th class="px-4 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700/70">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-obsidian-700/30 transition">
                            <td class="px-4 py-3.5">
                                <p class="font-mono text-xs text-slate-500">{{ $order->queue_number }}</p>
                                <p class="font-mono font-bold text-slate-900 dark:text-white">{{ $order->plate_number }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold">{{ $order->customer_name }}</p>
                                <p class="text-xs text-slate-500">{{ $order->vehicleType->name }} ({{ $order->staff->name }})
                                </p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-medium">{{ $order->servicePackage->name }}</p>
                                <p class="text-xs font-mono text-hydro-600 dark:text-hydro-400">{{ $order->washBay->bay_code }}
                                </p>
                            </td>
                            <td class="px-4 py-3.5 font-mono font-semibold">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                @if($order->discount_amount > 0)
                                    <span class="block text-[11px] text-emerald-600">Hemat Rp
                                        {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @php
                                    $badge = match ($order->status) {
                                        'completed' => ['Selesai', 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'],
                                        'in_progress' => ['Dikerjakan', 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'],
                                        'cancelled' => ['Dibatalkan', 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300'],
                                        default => ['Menunggu', 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300'],
                                    };
                                @endphp
                                <span
                                    class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $badge[1] }}">{{ $badge[0] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada data transaksi yang
                                ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $orders->links() }}
@endsection