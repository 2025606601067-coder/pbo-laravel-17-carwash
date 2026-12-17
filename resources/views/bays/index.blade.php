@extends('layouts.app')

@section('title', 'Slot Bilik Cuci')
@section('header', 'Pengaturan Bilik Cuci & Studio Detailing')

@section('content')
    @if(auth()->user()->isAdmin())
        <form method="POST" action="{{ route('bays.store') }}"
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-5 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 items-end shadow-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kode Bilik</label>
                <input type="text" name="bay_code" value="{{ old('bay_code') }}" placeholder="Contoh: BLK-05" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-sm font-mono uppercase">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Nama Bilik Cuci</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Bilik Cuci Hidrolik 3" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Jenis Ruangan</label>
                <select name="bay_type"
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-sm">
                    <option value="wash" @selected(old('bay_type') === 'wash')>Bilik Cuci (Wash)</option>
                    <option value="detailing" @selected(old('bay_type') === 'detailing')>Ruang Poles & Coating</option>
                </select>
            </div>
            <button type="submit"
                class="py-2 px-4 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-sm font-semibold transition cursor-pointer">+
                Tambah Bilik</button>
        </form>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($bays as $bay)
            @php
                $normalizedStatus = match (strtolower((string) $bay->status)) {
                    'available', 'tersedia' => 'available',
                    'occupied', 'terisi' => 'occupied',
                    default => 'maintenance',
                };

                $isDetailingName = str_contains(strtolower($bay->name), 'poles')
                    || str_contains(strtolower($bay->name), 'coating')
                    || str_contains(strtolower($bay->name), 'inframerah');

                $normalizedType = in_array($bay->bay_type, ['wash', 'detailing'], true)
                    ? $bay->bay_type
                    : ($isDetailingName ? 'detailing' : 'wash');

                $badge = match ($normalizedStatus) {
                    'available' => ['text' => 'Tersedia', 'style' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'],
                    'occupied' => ['text' => 'Sedang Terisi', 'style' => 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300'],
                    default => ['text' => 'Dalam Perbaikan', 'style' => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'],
                };
            @endphp
            <div
                class="p-5 rounded-2xl bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs font-bold text-hydro-600 dark:text-hydro-400">{{ $bay->bay_code }}</span>
                        <span
                            class="text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $badge['style'] }}">{{ $badge['text'] }}</span>
                    </div>
                    <h4 class="font-bold text-base">{{ $bay->name }}</h4>
                    <p class="text-xs text-slate-500">
                        {{ $normalizedType === 'detailing' ? 'Ruang Poles & Coating' : 'Bilik Cuci Hidrolik' }}</p>
                </div>

                @if(auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('bays.update', $bay) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="name" value="{{ $bay->name }}">
                        <input type="hidden" name="bay_type" value="{{ $normalizedType }}">
                        <select name="status"
                            class="text-xs px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900">
                            <option value="available" @selected($normalizedStatus === 'available')>Tersedia</option>
                            <option value="occupied" @selected($normalizedStatus === 'occupied')>Terisi</option>
                            <option value="maintenance" @selected($normalizedStatus === 'maintenance')>Perbaikan</option>
                        </select>
                        <button type="submit"
                            class="px-3.5 py-2 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-xs font-semibold transition cursor-pointer">Ubah</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
@endsection