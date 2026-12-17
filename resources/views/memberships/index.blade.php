@extends('layouts.app')

@section('title', 'Pelanggan Member')
@section('header', 'Manajemen Pelanggan Member & Diskon')

@section('content')
    <div x-data="{
            editOpen: false,
            editAction: '',
            form: {
                member_code: '',
                customer_name: '',
                phone: '',
                plate_number: '',
                tier: 'silver',
                expires_at: ''
            },
            openEdit(member, actionUrl) {
                this.editAction = actionUrl;
                this.form = {
                    member_code: member.member_code,
                    customer_name: member.customer_name,
                    phone: member.phone,
                    plate_number: member.plate_number,
                    tier: member.tier,
                    expires_at: member.expires_at
                };
                this.editOpen = true;
            }
        }" @keydown.escape.window="editOpen = false" class="space-y-5">

        <form method="POST" action="{{ route('memberships.store') }}"
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3 items-end shadow-sm">
            @csrf
            <div>
                <label for="customer_name" class="block text-xs font-semibold mb-1.5">Nama Pelanggan *</label>
                <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}"
                    maxlength="100" placeholder="Nama lengkap" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
            </div>
            <div>
                <label for="phone" class="block text-xs font-semibold mb-1.5">Nomor WhatsApp *</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" maxlength="20"
                    placeholder="0812xxxxxxxx" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
            </div>
            <div>
                <label for="plate_number" class="block text-xs font-semibold mb-1.5">Nomor Polisi *</label>
                <input id="plate_number" type="text" name="plate_number" value="{{ old('plate_number') }}"
                    maxlength="20" placeholder="BE 1234 XY" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono uppercase">
            </div>
            <div>
                <label for="tier" class="block text-xs font-semibold mb-1.5">Tingkat Member *</label>
                <select id="tier" name="tier"
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm">
                    <option value="silver" @selected(old('tier') === 'silver')>Silver (Diskon 5%)</option>
                    <option value="gold" @selected(old('tier') === 'gold')>Gold (Diskon 12%)</option>
                    <option value="platinum" @selected(old('tier') === 'platinum')>Platinum (Diskon 20%)</option>
                </select>
            </div>
            <div class="flex flex-col sm:flex-row gap-2 sm:col-span-2 lg:col-span-1">
                <div class="flex-1 min-w-0">
                    <label for="expires_at" class="block text-xs font-semibold mb-1.5">Masa Berlaku *</label>
                    <input id="expires_at" type="date" name="expires_at"
                        min="{{ now()->addDay()->toDateString() }}"
                        value="{{ old('expires_at', now()->addYear()->toDateString()) }}" required
                        class="w-full px-2.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-xs font-mono">
                </div>
                <button type="submit"
                    class="sm:self-end min-h-[44px] sm:min-h-[38px] px-4 py-2 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-sm font-semibold transition shrink-0 cursor-pointer">
                    + Daftar
                </button>
            </div>
        </form>

        <form method="GET" action="{{ route('memberships.index') }}"
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-4 flex flex-col sm:flex-row gap-3 shadow-sm">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama pelanggan, nomor polisi, atau kode member..."
                class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
            <select name="tier"
                class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm">
                <option value="">Semua Tingkat Tier</option>
                <option value="silver" @selected(request('tier') === 'silver')>Silver (Diskon 5%)</option>
                <option value="gold" @selected(request('tier') === 'gold')>Gold (Diskon 12%)</option>
                <option value="platinum" @selected(request('tier') === 'platinum')>Platinum (Diskon 20%)</option>
            </select>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 sm:flex-initial min-h-[44px] sm:min-h-[38px] px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 dark:bg-hydro-600 dark:hover:bg-hydro-700 text-white text-sm font-semibold transition cursor-pointer">
                    Cari
                </button>
                @if(request()->filled('search') || request()->filled('tier'))
                    <a href="{{ route('memberships.index') }}"
                        class="min-h-[44px] sm:min-h-[38px] px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 text-xs sm:text-sm font-semibold inline-flex items-center justify-center hover:bg-slate-100 dark:hover:bg-obsidian-700 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl overflow-hidden shadow-sm">
            <div class="divide-y divide-slate-200 dark:divide-slate-700/70 lg:hidden">
                @forelse($memberships as $m)
                    @php
                        $tierBadge = match ($m->tier) {
                            'platinum' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300',
                            'gold' => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
                            default => 'bg-slate-100 text-slate-800 dark:bg-obsidian-700 dark:text-slate-200',
                        };
                        $tierDiscount = match ($m->tier) {
                            'platinum' => '20%',
                            'gold' => '12%',
                            default => '5%',
                        };
                        $memberPayload = [
                            'member_code' => $m->member_code,
                            'customer_name' => $m->customer_name,
                            'phone' => $m->phone,
                            'plate_number' => $m->plate_number,
                            'tier' => $m->tier,
                            'expires_at' => $m->expires_at->toDateString(),
                        ];
                    @endphp
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-mono text-xs font-bold text-hydro-600 dark:text-hydro-400 break-all">
                                    {{ $m->member_code }}</p>
                                <p class="font-mono font-bold text-sm text-slate-900 dark:text-white">{{ $m->plate_number }}</p>
                            </div>
                            <span
                                class="shrink-0 uppercase text-[11px] font-semibold px-2.5 py-1 rounded-full {{ $tierBadge }}">
                                {{ $m->tier }} ({{ $tierDiscount }})
                            </span>
                        </div>

                        <div class="space-y-0.5">
                            <p class="font-semibold text-sm text-slate-900 dark:text-white">{{ $m->customer_name }}</p>
                            <p class="text-xs font-mono text-slate-500">{{ $m->phone }} &bull; {{ $m->total_visits }}x kunjungan</p>
                        </div>

                        <div
                            class="pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex flex-wrap items-center justify-between gap-2">
                            <p
                                class="font-mono text-xs {{ $m->isExpired() ? 'text-rose-600 dark:text-rose-400 font-bold' : 'text-slate-500 dark:text-slate-400' }}">
                                Berlaku s/d {{ $m->expires_at->format('d M Y') }}{{ $m->isExpired() ? ' (Kedaluwarsa)' : '' }}
                            </p>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                    @click='openEdit(@json($memberPayload), @json(route("memberships.update", $m)))'
                                    class="min-h-[44px] px-3.5 py-2 rounded-lg border border-hydro-200 dark:border-hydro-700/60 text-xs font-semibold text-hydro-600 dark:text-hydro-400 hover:bg-hydro-50 dark:hover:bg-obsidian-700 transition cursor-pointer">
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('memberships.destroy', $m) }}"
                                    onsubmit="return confirm('Hapus data member {{ $m->customer_name }}?')">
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
                        Belum ada pelanggan member yang sesuai pencarian.
                    </div>
                @endforelse
            </div>

            <div class="hidden lg:block">
                <table class="w-full text-left text-sm">
                    <thead
                        class="bg-slate-50 dark:bg-obsidian-900/60 border-b border-slate-200 dark:border-slate-700 text-xs font-mono uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3.5">Kode Member</th>
                            <th class="px-4 py-3.5">Pemilik & WhatsApp</th>
                            <th class="px-4 py-3.5">Nomor Polisi</th>
                            <th class="px-4 py-3.5">Tingkat & Riwayat</th>
                            <th class="px-4 py-3.5">Berlaku Hingga</th>
                            <th class="px-4 py-3.5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700/70">
                        @forelse($memberships as $m)
                            @php
                                $tierBadge = match ($m->tier) {
                                    'platinum' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300',
                                    'gold' => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
                                    default => 'bg-slate-100 text-slate-800 dark:bg-obsidian-700 dark:text-slate-200',
                                };
                                $tierDiscount = match ($m->tier) {
                                    'platinum' => '20%',
                                    'gold' => '12%',
                                    default => '5%',
                                };
                                $memberPayload = [
                                    'member_code' => $m->member_code,
                                    'customer_name' => $m->customer_name,
                                    'phone' => $m->phone,
                                    'plate_number' => $m->plate_number,
                                    'tier' => $m->tier,
                                    'expires_at' => $m->expires_at->toDateString(),
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-obsidian-700/30 transition">
                                <td class="px-4 py-3.5 font-mono font-bold text-hydro-600 dark:text-hydro-400">
                                    {{ $m->member_code }}</td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold">{{ $m->customer_name }}</p>
                                    <p class="text-xs text-slate-500 font-mono">{{ $m->phone }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-mono font-bold">{{ $m->plate_number }}</td>
                                <td class="px-4 py-3.5 text-xs">
                                    <span
                                        class="uppercase font-semibold px-2.5 py-0.5 rounded-full {{ $tierBadge }}">{{ $m->tier }} ({{ $tierDiscount }})</span>
                                    <span class="text-slate-500 ml-1">&bull; {{ $m->total_visits }}x kunjungan</span>
                                </td>
                                <td
                                    class="px-4 py-3.5 font-mono text-xs {{ $m->isExpired() ? 'text-rose-600 dark:text-rose-400 font-bold' : '' }}">
                                    {{ $m->expires_at->format('d M Y') }} {{ $m->isExpired() ? '(Kedaluwarsa)' : '' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <button type="button"
                                            @click='openEdit(@json($memberPayload), @json(route("memberships.update", $m)))'
                                            class="text-xs font-semibold text-hydro-600 dark:text-hydro-400 hover:underline cursor-pointer">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('memberships.destroy', $m) }}"
                                            onsubmit="return confirm('Hapus data member {{ $m->customer_name }}?')">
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
                                <td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada pelanggan member yang
                                    sesuai pencarian.</td>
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
                        <p class="font-mono text-xs font-bold text-hydro-600 dark:text-hydro-400" x-text="form.member_code">
                        </p>
                        <h3 class="font-bold text-base text-slate-900 dark:text-white">Ubah Data Pelanggan Member</h3>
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
                        <label for="edit_customer_name" class="block text-xs font-semibold mb-1.5">Nama Pelanggan *</label>
                        <input id="edit_customer_name" type="text" name="customer_name" x-model="form.customer_name"
                            maxlength="100" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit_phone" class="block text-xs font-semibold mb-1.5">Nomor WhatsApp *</label>
                            <input id="edit_phone" type="text" name="phone" x-model="form.phone" maxlength="20" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
                        </div>
                        <div>
                            <label for="edit_plate_number" class="block text-xs font-semibold mb-1.5">Nomor Polisi *</label>
                            <input id="edit_plate_number" type="text" name="plate_number" x-model="form.plate_number"
                                maxlength="20" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono uppercase">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit_tier" class="block text-xs font-semibold mb-1.5">Tingkat Member *</label>
                            <select id="edit_tier" name="tier" x-model="form.tier"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm">
                                <option value="silver">Silver (Diskon 5%)</option>
                                <option value="gold">Gold (Diskon 12%)</option>
                                <option value="platinum">Platinum (Diskon 20%)</option>
                            </select>
                        </div>
                        <div>
                            <label for="edit_expires_at" class="block text-xs font-semibold mb-1.5">Masa Berlaku Hingga *</label>
                            <input id="edit_expires_at" type="date" name="expires_at" x-model="form.expires_at" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
                        </div>
                    </div>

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