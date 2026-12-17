@extends('layouts.app')

@section('title', 'Kategori & Ukuran Mobil')
@section('header', 'Kategori Ukuran & Pengali Tarif Kendaraan')

@section('content')
    <form method="POST" action="{{ route('vehicles.store') }}"
        class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end shadow-sm">
        @csrf
        <div>
            <label for="vehicle_code" class="block text-xs font-semibold mb-1.5">Kode Kategori *</label>
            <input id="vehicle_code" type="text" name="code" value="{{ old('code') }}" maxlength="20"
                placeholder="Contoh: VEH-XL" required
                class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono uppercase">
        </div>
        <div class="sm:col-span-2">
            <label for="vehicle_name" class="block text-xs font-semibold mb-1.5">Nama Kategori Mobil *</label>
            <input id="vehicle_name" type="text" name="name" value="{{ old('name') }}" maxlength="100"
                placeholder="Contoh: Luxury MPV & Big SUV" required
                class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
        </div>
        <div>
            <label for="price_multiplier" class="block text-xs font-semibold mb-1.5">Pengali Harga *</label>
            <input id="price_multiplier" type="number" name="price_multiplier" step="0.05" min="1.00" max="5.00"
                value="{{ old('price_multiplier', '1.25') }}" required
                class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
        </div>
        <div>
            <label for="extra_minutes" class="block text-xs font-semibold mb-1.5">Tambahan Menit *</label>
            <input id="extra_minutes" type="number" name="extra_minutes" min="0" max="240"
                value="{{ old('extra_minutes', '15') }}" required
                class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
        </div>
        <div>
            <button type="submit"
                class="w-full min-h-[44px] sm:min-h-[38px] py-2 px-3 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-sm font-semibold transition cursor-pointer">
                + Tambah
            </button>
        </div>
        <div class="sm:col-span-2 lg:col-span-6">
            <label for="vehicle_description" class="block text-xs font-semibold mb-1.5">Keterangan Dimensi
                (Opsional)</label>
            <input id="vehicle_description" type="text" name="description" value="{{ old('description') }}" maxlength="255"
                placeholder="Contoh: Kendaraan bodi panjang dan atap tinggi seperti Alphard, Land Cruiser, atau HiAce."
                class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
        </div>
    </form>

    <form method="GET" action="{{ route('vehicles.index') }}"
        class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-4 flex flex-col sm:flex-row gap-3 shadow-sm">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama kategori mobil (contoh: SUV, Sedan, Hatchback)..."
            class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
        <div class="flex gap-2">
            <button type="submit"
                class="flex-1 sm:flex-initial min-h-[44px] sm:min-h-[38px] px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 dark:bg-hydro-600 dark:hover:bg-hydro-700 text-white text-sm font-semibold transition cursor-pointer">
                Cari
            </button>
            @if(request()->filled('search'))
                <a href="{{ route('vehicles.index') }}"
                    class="min-h-[44px] sm:min-h-[38px] px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 text-xs sm:text-sm font-semibold inline-flex items-center justify-center hover:bg-slate-100 dark:hover:bg-obsidian-700 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div
        class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl overflow-hidden shadow-sm">
        <div class="divide-y divide-slate-200 dark:divide-slate-700/70 lg:hidden">
            @forelse($vehicles as $v)
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-mono text-xs font-bold text-hydro-600 dark:text-hydro-400">{{ $v->code }}</span>
                            <p class="font-semibold text-sm text-slate-900 dark:text-white">{{ $v->name }}</p>
                            @if($v->description)
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $v->description }}</p>
                            @endif
                        </div>
                        <span class="shrink-0 font-mono text-xs text-slate-500">
                            {{ number_format($v->price_multiplier, 2) }}x &bull; +{{ $v->extra_minutes }} mnt
                        </span>
                    </div>

                    <form method="POST" action="{{ route('vehicles.update', $v) }}"
                        class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $v->name }}" required maxlength="100"
                            aria-label="Nama kategori {{ $v->name }}"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-xs font-medium">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="price_multiplier" step="0.05" min="1.00" max="5.00"
                                value="{{ $v->price_multiplier }}" required aria-label="Pengali harga {{ $v->name }}"
                                class="w-full px-2.5 py-2 rounded-lg border border-slate-300 dark:border-slate-600 bg-transparent font-mono text-base sm:text-xs">
                            <input type="number" name="extra_minutes" min="0" max="240" value="{{ $v->extra_minutes }}" required
                                aria-label="Tambahan menit {{ $v->name }}"
                                class="w-full px-2.5 py-2 rounded-lg border border-slate-300 dark:border-slate-600 bg-transparent font-mono text-base sm:text-xs">
                        </div>
                        <input type="text" name="description" value="{{ $v->description }}" maxlength="255"
                            placeholder="Keterangan singkat..." aria-label="Keterangan {{ $v->name }}"
                            class="sm:col-span-3 w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-xs">
                        <button type="submit"
                            class="sm:col-span-3 w-full min-h-[44px] px-3 py-2 rounded-lg bg-hydro-600 hover:bg-hydro-700 text-white text-xs font-semibold transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </form>

                    <div class="pt-2 border-t border-slate-100 dark:border-slate-700/60 flex justify-end">
                        <form method="POST" action="{{ route('vehicles.destroy', $v) }}"
                            onsubmit="return confirm('Hapus kategori kendaraan {{ $v->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="min-h-[44px] px-3.5 py-2 rounded-lg border border-rose-200 dark:border-rose-800/60 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition cursor-pointer">
                                Hapus Kategori
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-4 py-10 text-center text-sm text-slate-500">
                    Belum ada kategori kendaraan yang terdaftar.
                </div>
            @endforelse
        </div>

        <div class="hidden lg:block">
            <table class="w-full text-left text-sm">
                <thead
                    class="bg-slate-50 dark:bg-obsidian-900/60 border-b border-slate-200 dark:border-slate-700 text-xs font-mono uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3.5">Kode</th>
                        <th class="px-4 py-3.5">Kategori Kendaraan</th>
                        <th class="px-4 py-3.5">Pengali & Durasi</th>
                        <th class="px-4 py-3.5">Ubah Data</th>
                        <th class="px-4 py-3.5">Hapus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700/70">
                    @forelse($vehicles as $v)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-obsidian-700/30 transition">
                            <td class="px-4 py-3.5 font-mono font-bold text-hydro-600 dark:text-hydro-400">{{ $v->code }}</td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold">{{ $v->name }}</p>
                                @if($v->description)
                                    <p class="text-xs text-slate-500">{{ $v->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs">
                                <span class="font-semibold">{{ number_format($v->price_multiplier, 2) }}x lipat</span>
                                <span class="block text-slate-500">+{{ $v->extra_minutes }} menit</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <form method="POST" action="{{ route('vehicles.update', $v) }}"
                                    class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $v->name }}" required maxlength="100"
                                        class="w-40 px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-transparent text-xs">
                                    <input type="number" name="price_multiplier" step="0.05" min="1.00" max="5.00"
                                        value="{{ $v->price_multiplier }}" required
                                        class="w-20 px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-transparent font-mono text-xs">
                                    <input type="number" name="extra_minutes" min="0" max="240" value="{{ $v->extra_minutes }}"
                                        required
                                        class="w-20 px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-transparent font-mono text-xs">
                                    <input type="text" name="description" value="{{ $v->description }}" maxlength="255"
                                        placeholder="Keterangan..."
                                        class="w-40 px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-transparent text-xs">
                                    <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-hydro-600 hover:bg-hydro-700 text-white text-xs font-semibold cursor-pointer">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5">
                                <form method="POST" action="{{ route('vehicles.destroy', $v) }}"
                                    onsubmit="return confirm('Hapus kategori kendaraan {{ $v->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada kategori kendaraan yang
                                terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection