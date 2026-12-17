@extends('layouts.app')

@section('title', 'Data Petugas & Shift')
@section('header', 'Manajemen Petugas Studio & Hak Akses')

@section('content')
    <div x-data="{
                editOpen: false,
                editAction: '',
                form: {
                    name: '',
                    email: '',
                    role: 'petugas',
                    shift: '',
                    phone: ''
                },
                openEdit(staff, actionUrl) {
                    this.editAction = actionUrl;
                    this.form = {
                        name: staff.name,
                        email: staff.email,
                        role: staff.role,
                        shift: staff.shift || '',
                        phone: staff.phone || ''
                    };
                    this.editOpen = true;
                }
            }" @keydown.escape.window="editOpen = false" class="space-y-5">

        <form method="POST" action="{{ route('staff.store') }}"
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3 items-end shadow-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama petugas" required
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Email Masuk</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@hydroshield.test" required
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kata Sandi</label>
                <input type="password" name="password" minlength="6" placeholder="Min. 6 karakter" required
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Peran Akses</label>
                <select name="role"
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm">
                    <option value="petugas" @selected(old('role') === 'petugas')>Petugas Studio</option>
                    <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Jadwal Shift</label>
                <input type="text" name="shift" value="{{ old('shift', 'Pagi (08:00 - 16:00)') }}" required
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
            </div>
            <button type="submit"
                class="min-h-[44px] sm:min-h-[38px] py-2 px-4 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-sm font-semibold transition cursor-pointer whitespace-nowrap">
                + Simpan Akun
            </button>
        </form>

        <div
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl overflow-hidden shadow-sm">
            {{-- Tampilan kartu untuk mobile & tablet (< 1024px) --}} <div
                class="divide-y divide-slate-200 dark:divide-slate-700/70 lg:hidden">
                @forelse ($staffs as $s)
                    @php
                        $staffPayload = [
                            'name' => $s->name,
                            'email' => $s->email,
                            'role' => $s->role->value,
                            'shift' => $s->shift,
                            'phone' => $s->phone,
                        ];
                    @endphp
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-semibold text-sm text-slate-900 dark:text-white">{{ $s->name }}</p>
                                <p class="font-mono text-xs text-slate-500 break-all">{{ $s->email }}</p>
                            </div>
                            <span
                                class="shrink-0 whitespace-nowrap px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $s->role->value === 'admin' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-slate-100 text-slate-700 dark:bg-obsidian-700 dark:text-slate-300' }}">
                                {{ $s->role->value === 'admin' ? 'Administrator' : 'Petugas Studio' }}
                            </span>
                        </div>

                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            Shift: <span class="text-slate-700 dark:text-slate-300 font-medium">{{ $s->shift }}</span>
                            @if ($s->phone)
                                <span class="font-mono"> &bull; {{ $s->phone }}</span>
                            @endif
                        </div>

                        <div
                            class="pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-xs font-semibold text-slate-700 dark:text-slate-300">
                                {{ $s->wash_orders_count }} Unit ditangani
                            </span>

                            <div class="flex items-center gap-2">
                                <button type="button" @click='openEdit(@json($staffPayload), @json(route("staff.update", $s)))'
                                    class="min-h-[44px] px-3.5 py-2 rounded-lg border border-hydro-200 dark:border-hydro-700/60 text-xs font-semibold text-hydro-600 dark:text-hydro-400 hover:bg-hydro-50 dark:hover:bg-obsidian-700 transition cursor-pointer">
                                    Edit
                                </button>

                                @if ($s->id !== auth()->id())
                                    <form method="POST" action="{{ route('staff.destroy', $s) }}"
                                        onsubmit="return confirm('Hapus akun petugas {{ $s->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="min-h-[44px] px-3.5 py-2 rounded-lg border border-rose-200 dark:border-rose-800/60 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic px-1">Akun aktif</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-10 text-center text-sm text-slate-500">
                        Belum ada data petugas.
                    </div>
                @endforelse
        </div>

        {{-- Tampilan tabel desktop (>= 1024px) --}}
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full table-auto text-left text-sm">
                <thead
                    class="bg-slate-50 dark:bg-obsidian-900/60 border-b border-slate-200 dark:border-slate-700 text-[11px] font-mono uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-3 xl:px-4 py-3.5">Petugas & Kontak</th>
                        <th class="px-2.5 xl:px-3 py-3.5 whitespace-nowrap">Peran</th>
                        <th class="px-2.5 xl:px-3 py-3.5">Jadwal Shift</th>
                        <th class="px-2.5 xl:px-3 py-3.5 text-center whitespace-nowrap"
                            title="Total kendaraan yang ditangani">Unit</th>
                        <th class="px-3 xl:px-4 py-3.5 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700/70">
                    @forelse ($staffs as $s)
                        @php
                            $staffPayload = [
                                'name' => $s->name,
                                'email' => $s->email,
                                'role' => $s->role->value,
                                'shift' => $s->shift,
                                'phone' => $s->phone,
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-obsidian-700/30 transition">
                            <td class="px-3 xl:px-4 py-3.5 align-middle">
                                <p class="font-semibold text-slate-900 dark:text-white leading-snug">{{ $s->name }}</p>
                                <p class="font-mono text-xs text-slate-500 dark:text-slate-400 mt-0.5 break-all">
                                    {{ $s->email }}
                                </p>
                                @if ($s->phone)
                                    <p class="font-mono text-[11px] text-slate-400 mt-0.5">{{ $s->phone }}</p>
                                @endif
                            </td>
                            <td class="px-2.5 xl:px-3 py-3.5 align-middle whitespace-nowrap">
                                <span
                                    class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $s->role->value === 'admin' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-slate-100 text-slate-700 dark:bg-obsidian-700 dark:text-slate-300' }}">
                                    {{ $s->role->value === 'admin' ? 'Administrator' : 'Petugas Studio' }}
                                </span>
                            </td>
                            <td
                                class="px-2.5 xl:px-3 py-3.5 align-middle text-xs text-slate-700 dark:text-slate-300 leading-snug">
                                {{ $s->shift }}
                            </td>
                            <td
                                class="px-2.5 xl:px-3 py-3.5 align-middle text-center font-mono text-xs font-semibold text-slate-700 dark:text-slate-300 whitespace-nowrap tabular-nums">
                                {{ $s->wash_orders_count }} Unit
                            </td>
                            <td class="px-3 xl:px-4 py-3.5 align-middle text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2.5 xl:gap-3">
                                    <button type="button"
                                        @click='openEdit(@json($staffPayload), @json(route("staff.update", $s)))'
                                        class="text-xs font-semibold text-hydro-600 dark:text-hydro-400 hover:underline cursor-pointer">
                                        Edit
                                    </button>

                                    @if ($s->id !== auth()->id())
                                        <form method="POST" action="{{ route('staff.destroy', $s) }}" class="inline"
                                            onsubmit="return confirm('Hapus akun petugas {{ $s->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Akun aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada data petugas.</td>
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
                    <p class="font-mono text-xs text-slate-500 dark:text-slate-400" x-text="form.email"></p>
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Ubah Data Petugas & Shift</h3>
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
                    <label class="block text-xs font-semibold mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" x-model="form.name" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">Peran Akses</label>
                        <select name="role" x-model="form.role"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm">
                            <option value="petugas">Petugas Studio</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">No. Telepon (Opsional)</label>
                        <input type="text" name="phone" x-model="form.phone" placeholder="0812xxxxxxxx"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1.5">Jadwal Shift</label>
                    <input type="text" name="shift" x-model="form.shift" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1.5">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="password" minlength="6"
                        placeholder="Kosongkan jika tidak ingin mengganti sandi"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-transparent text-base sm:text-sm">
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