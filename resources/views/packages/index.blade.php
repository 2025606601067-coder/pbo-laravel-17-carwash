@extends('layouts.app')

@section('title', 'Katalog Paket Layanan')
@section('header', 'Katalog Paket Cuci & Ceramic Coating')

@section('content')
    <div x-data="{
            editOpen: false,
            editAction: '',
            form: {
                code: '',
                name: '',
                category: 'express_wash',
                base_price: 75000,
                duration_minutes: 45,
                coating_layers: 0,
                description: '',
                is_active: true
            },
            openEdit(pkg, actionUrl) {
                this.editAction = actionUrl;
                this.form = {
                    code: pkg.code,
                    name: pkg.name,
                    category: pkg.category,
                    base_price: pkg.base_price,
                    duration_minutes: pkg.duration_minutes,
                    coating_layers: pkg.category === 'ceramic_coating' ? Math.max(1, Number(pkg.coating_layers || 2)) : 0,
                    description: pkg.description || '',
                    is_active: Boolean(pkg.is_active)
                };
                this.editOpen = true;
            }
        }" @keydown.escape.window="editOpen = false" class="space-y-5">

        <form method="POST" action="{{ route('packages.store') }}"
            x-data="{ category: '{{ old('category', 'express_wash') }}' }"
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-8 gap-3 items-end shadow-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kode Paket</label>
                <input type="text" name="code" value="{{ old('code') }}" placeholder="PKT-04" required
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono uppercase">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold mb-1.5">Nama Paket Layanan</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Cuci Salju & Vakum Interior"
                    required
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kategori Layanan</label>
                <select name="category" x-model="category"
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm">
                    <option value="express_wash">Cuci Cepat (Express)</option>
                    <option value="ceramic_coating">Poles & Coating</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Tarif Dasar (Rp)</label>
                <input type="number" name="base_price" min="15000" step="5000" value="{{ old('base_price', 75000) }}"
                    required
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Durasi (Menit)</label>
                <input type="number" name="duration_minutes" min="10" max="600" step="5"
                    value="{{ old('duration_minutes', 45) }}" required
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
            </div>
            <div x-show="category === 'ceramic_coating'" x-transition>
                <label class="block text-xs font-semibold mb-1.5">Lapisan Coating</label>
                <input type="number" name="coating_layers" min="1" max="5" value="{{ old('coating_layers', 2) }}"
                    :disabled="category !== 'ceramic_coating'"
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
            </div>
            <template x-if="category !== 'ceramic_coating'">
                <input type="hidden" name="coating_layers" value="0">
            </template>
            <div :class="category === 'ceramic_coating' ? '' : 'xl:col-span-2'">
                <button type="submit"
                    class="w-full min-h-[44px] sm:min-h-[38px] py-2 px-3 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-sm font-semibold transition cursor-pointer">
                    + Simpan Paket
                </button>
            </div>
        </form>

        <form method="GET" action="{{ route('packages.index') }}"
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-4 flex flex-col sm:flex-row gap-3 shadow-sm">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama paket cuci atau ceramic coating..."
                class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
            <select name="category"
                class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm">
                <option value="">Semua Kategori</option>
                <option value="express_wash" @selected(request('category') === 'express_wash')>Cuci Cepat (Express Wash)
                </option>
                <option value="ceramic_coating" @selected(request('category') === 'ceramic_coating')>Poles & Ceramic Coating
                </option>
            </select>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 sm:flex-initial min-h-[44px] sm:min-h-[38px] px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 dark:bg-hydro-600 dark:hover:bg-hydro-700 text-white text-sm font-semibold transition cursor-pointer">
                    Filter
                </button>
                @if(request()->filled('search') || request()->filled('category'))
                    <a href="{{ route('packages.index') }}"
                        class="min-h-[44px] sm:min-h-[38px] px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 text-xs sm:text-sm font-semibold inline-flex items-center justify-center hover:bg-slate-100 dark:hover:bg-obsidian-700 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl overflow-hidden shadow-sm">
            <div class="divide-y divide-slate-200 dark:divide-slate-700/70 lg:hidden">
                @forelse($packages as $p)
                    @php
                        $pkgPayload = [
                            'code' => $p->code,
                            'name' => $p->name,
                            'category' => $p->category,
                            'base_price' => $p->base_price,
                            'duration_minutes' => $p->duration_minutes,
                            'coating_layers' => $p->coating_layers,
                            'description' => $p->description,
                            'is_active' => $p->is_active,
                        ];
                    @endphp
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="font-mono text-xs font-bold text-hydro-600 dark:text-hydro-400">{{ $p->code }}</p>
                                    @unless($p->is_active)
                                        <span
                                            class="text-[10px] font-mono px-2 py-0.5 rounded bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300">Nonaktif</span>
                                    @endunless
                                </div>
                                <p class="font-semibold text-sm text-slate-900 dark:text-white">{{ $p->name }}</p>
                            </div>
                            <span
                                class="shrink-0 text-[11px] px-2.5 py-1 rounded-full font-medium {{ $p->category === 'ceramic_coating' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300' }}">
                                {{ $p->category === 'ceramic_coating' ? 'Poles & Coating' : 'Cuci Cepat' }}
                            </span>
                        </div>

                        <div class="font-mono text-xs text-slate-500 dark:text-slate-400">
                            Estimasi {{ $p->duration_minutes }} menit
                            @if($p->coating_layers > 0)
                                &bull; {{ $p->coating_layers }} Lapisan
                            @endif
                        </div>

                        <div
                            class="pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex flex-wrap items-center justify-between gap-2">
                            <p class="font-mono font-bold text-sm text-slate-900 dark:text-white">
                                Rp {{ number_format($p->base_price, 0, ',', '.') }}
                            </p>

                            <div class="flex items-center gap-2">
                                <button type="button" @click='openEdit(@json($pkgPayload), @json(route("packages.update", $p)))'
                                    class="min-h-[44px] px-3.5 py-2 rounded-lg border border-hydro-200 dark:border-hydro-700/60 text-xs font-semibold text-hydro-600 dark:text-hydro-400 hover:bg-hydro-50 dark:hover:bg-obsidian-700 transition cursor-pointer">
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('packages.destroy', $p) }}"
                                    onsubmit="return confirm('Hapus paket {{ $p->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="min-h-[44px] px-3.5 py-2 rounded-lg border border-rose-200 dark:border-rose-800/60 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-10 text-center text-sm text-slate-500">
                        Belum ada paket layanan yang terdaftar.
                    </div>
                @endforelse
            </div>

            <div class="hidden lg:block">
                <table class="w-full text-left text-sm">
                    <thead
                        class="bg-slate-50 dark:bg-obsidian-900/60 border-b border-slate-200 dark:border-slate-700 text-xs font-mono uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3.5">Kode</th>
                            <th class="px-4 py-3.5">Nama Paket</th>
                            <th class="px-4 py-3.5">Jenis Layanan</th>
                            <th class="px-4 py-3.5">Tarif Dasar</th>
                            <th class="px-4 py-3.5">Estimasi & Lapisan</th>
                            <th class="px-4 py-3.5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700/70">
                        @forelse($packages as $p)
                            @php
                                $pkgPayload = [
                                    'code' => $p->code,
                                    'name' => $p->name,
                                    'category' => $p->category,
                                    'base_price' => $p->base_price,
                                    'duration_minutes' => $p->duration_minutes,
                                    'coating_layers' => $p->coating_layers,
                                    'description' => $p->description,
                                    'is_active' => $p->is_active,
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-obsidian-700/30 transition">
                                <td class="px-4 py-3.5 font-mono font-bold text-hydro-600 dark:text-hydro-400">{{ $p->code }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold">{{ $p->name }}</p>
                                    @unless($p->is_active)
                                        <span class="text-[11px] font-mono text-slate-400">(Nonaktif)</span>
                                    @endunless
                                </td>
                                <td class="px-4 py-3.5">
                                    <span
                                        class="text-xs px-2.5 py-0.5 rounded-full font-medium {{ $p->category === 'ceramic_coating' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300' }}">
                                        {{ $p->category === 'ceramic_coating' ? 'Poles & Ceramic Coating' : 'Cuci Cepat (Express)' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-mono">Rp {{ number_format($p->base_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5 font-mono text-xs">
                                    {{ $p->duration_minutes }} menit
                                    @if($p->coating_layers > 0)
                                        &bull; {{ $p->coating_layers }} Lapisan
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <button type="button"
                                            @click='openEdit(@json($pkgPayload), @json(route("packages.update", $p)))'
                                            class="text-xs font-semibold text-hydro-600 dark:text-hydro-400 hover:underline cursor-pointer">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('packages.destroy', $p) }}"
                                            onsubmit="return confirm('Hapus paket {{ $p->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada paket layanan yang
                                    terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="editOpen" x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm"
            style="display: none;">
            <div @click.outside="editOpen = false"
                class="w-full max-w-lg bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <div>
                        <p class="font-mono text-xs font-bold text-hydro-600 dark:text-hydro-400" x-text="form.code"></p>
                        <h3 class="font-bold text-base text-slate-900 dark:text-white">Ubah Paket Layanan</h3>
                    </div>
                    <button type="button" @click="editOpen = false" aria-label="Tutup Modal"
                        class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 dark:hover:bg-obsidian-700 text-lg cursor-pointer">
                        &times;
                    </button>
                </div>

                <form method="POST" :action="editAction" class="p-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold mb-1.5">Nama Paket Layanan</label>
                        <input type="text" name="name" x-model="form.name" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold mb-1.5">Kategori Layanan</label>
                            <select name="category" x-model="form.category"
                                @change="form.coating_layers = (form.category === 'ceramic_coating' ? Math.max(1, Number(form.coating_layers || 2)) : 0)"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm">
                                <option value="express_wash">Cuci Cepat (Express)</option>
                                <option value="ceramic_coating">Poles & Ceramic Coating</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1.5">Tarif Dasar (Rp)</label>
                            <input type="number" name="base_price" min="15000" step="5000" x-model="form.base_price"
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold mb-1.5">Durasi Estimasi (Menit)</label>
                            <input type="number" name="duration_minutes" min="10" max="600" step="5"
                                x-model="form.duration_minutes" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
                        </div>
                        <div x-show="form.category === 'ceramic_coating'">
                            <label class="block text-xs font-semibold mb-1.5">Jumlah Lapisan Coating</label>
                            <input type="number" name="coating_layers" min="1" max="5" x-model="form.coating_layers"
                                :disabled="form.category !== 'ceramic_coating'"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
                        </div>
                        <template x-if="form.category !== 'ceramic_coating'">
                            <input type="hidden" name="coating_layers" value="0">
                        </template>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1.5">Deskripsi Singkat (Opsional)</label>
                        <textarea name="description" rows="2" x-model="form.description"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm"></textarea>
                    </div>

                    <label
                        class="inline-flex items-center gap-2.5 text-xs font-medium text-slate-700 dark:text-slate-300 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" x-model="form.is_active"
                            class="rounded border-slate-300 dark:border-slate-600 text-hydro-600 focus:ring-hydro-500">
                        <span>Paket aktif & tampil di formulir transaksi</span>
                    </label>

                    <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end gap-2">
                        <button type="button" @click="editOpen = false"
                            class="min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-600 text-xs sm:text-sm font-semibold hover:bg-slate-100 dark:hover:bg-obsidian-700 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="min-h-[44px] px-5 py-2 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-xs sm:text-sm font-semibold transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection