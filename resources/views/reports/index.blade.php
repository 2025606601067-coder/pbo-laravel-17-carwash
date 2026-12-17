@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('header', 'Laporan Pendapatan & Kinerja Petugas')

@section('content')
    <form method="GET" action="{{ route('reports.index') }}"
        class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-4 flex flex-wrap items-end gap-4 shadow-sm">
        <div>
            <label class="block text-xs font-semibold mb-1.5">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $startDate }}"
                class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ $endDate }}"
                class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-sm">
        </div>
        <button type="submit"
            class="px-5 py-2 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-sm font-semibold transition">Tampilkan
            Laporan</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div
            class="p-5 rounded-2xl bg-gradient-to-br from-sky-50 via-white to-sky-100/70 dark:from-sky-950/50 dark:via-obsidian-800 dark:to-obsidian-800 border border-sky-200/80 dark:border-sky-800/60 shadow-sm">
            <p class="text-[11px] font-mono uppercase text-sky-700 dark:text-sky-400 font-semibold">Pendapatan Bersih</p>
            <p class="text-xl font-bold mt-2 text-sky-950 dark:text-white">Rp
                {{ number_format($summary['net_revenue'], 0, ',', '.') }}</p>
        </div>
        <div
            class="p-5 rounded-2xl bg-gradient-to-br from-amber-50 via-white to-amber-100/70 dark:from-amber-950/40 dark:via-obsidian-800 dark:to-obsidian-800 border border-amber-200/80 dark:border-amber-800/60 shadow-sm">
            <p class="text-[11px] font-mono uppercase text-amber-700 dark:text-amber-400 font-semibold">Pendapatan Cuci
                Cepat</p>
            <p class="text-xl font-bold mt-2 text-amber-950 dark:text-white">Rp
                {{ number_format($summary['express_revenue'], 0, ',', '.') }}</p>
        </div>
        <div
            class="p-5 rounded-2xl bg-gradient-to-br from-indigo-50 via-white to-indigo-100/70 dark:from-indigo-950/40 dark:via-obsidian-800 dark:to-obsidian-800 border border-indigo-200/80 dark:border-indigo-800/60 shadow-sm">
            <p class="text-[11px] font-mono uppercase text-indigo-700 dark:text-indigo-400 font-semibold">Pendapatan Ceramic
                Coating</p>
            <p class="text-xl font-bold mt-2 text-indigo-950 dark:text-white">Rp
                {{ number_format($summary['coating_revenue'], 0, ',', '.') }}</p>
        </div>
        <div
            class="p-5 rounded-2xl bg-gradient-to-br from-emerald-50 via-white to-emerald-100/70 dark:from-emerald-950/40 dark:via-obsidian-800 dark:to-obsidian-800 border border-emerald-200/80 dark:border-emerald-800/60 shadow-sm">
            <p class="text-[11px] font-mono uppercase text-emerald-700 dark:text-emerald-400 font-semibold">Total Potongan
                Member</p>
            <p class="text-xl font-bold mt-2 text-emerald-950 dark:text-white">Rp
                {{ number_format($summary['total_discount'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-5 shadow-sm">
        <h3 class="font-bold text-base mb-4">Kinerja Penyelesaian Unit per Petugas</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($summary['staff_performance'] as $staff)
                <div
                    class="p-4 rounded-xl bg-slate-50/70 dark:bg-obsidian-900/50 border border-slate-200 dark:border-slate-700 space-y-1">
                    <p class="font-semibold">{{ $staff->name }}</p>
                    <p class="text-xs text-slate-500">{{ $staff->role->value === 'admin' ? 'Administrator' : 'Petugas Studio' }}
                    </p>
                    <p class="text-sm pt-2">Kendaraan Selesai: <strong>{{ $staff->completed_jobs }} Unit</strong></p>
                    <p class="text-sm font-mono text-hydro-600 dark:text-hydro-400">Total Nilai: Rp
                        {{ number_format((float) $staff->total_revenue, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection