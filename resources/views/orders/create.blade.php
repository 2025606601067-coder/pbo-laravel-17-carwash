@extends('layouts.app')

@section('title', 'Catat Kendaraan Masuk')
@section('header', 'Catat Antrean Kendaraan Masuk')

@section('content')
    @php
        $selectedBay = old('wash_bay_id', request('bay_id'));
    @endphp

    <div x-data="orderCalculator(
                    {{ Js::from($vehicles) }},
                    {{ Js::from($packages) }},
                    {{ Js::from($memberships) }},
                    {{ Js::from(old('plate_number', '')) }},
                    {{ Js::from(old('customer_name', '')) }},
                    {{ Js::from((string) old('vehicle_type_id', $vehicles->first()?->id)) }},
                    {{ Js::from((string) old('service_package_id', $packages->first()?->id)) }},
                    {{ Js::from((string) old('membership_id', '')) }}
                )" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <form method="POST" action="{{ route('orders.store') }}"
            class="lg:col-span-2 bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-5 sm:p-6 space-y-5 shadow-sm">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="plate_number"
                        class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Plat Nomor Kendaraan
                        *</label>
                    <input id="plate_number" type="text" name="plate_number" x-model="plateNumber"
                        @input="matchMemberByPlate()" required minlength="4" maxlength="20" placeholder="Contoh: B 1234 XYZ"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 font-mono uppercase text-base sm:text-sm focus:border-hydro-500 focus:outline-none">
                </div>

                <div>
                    <label for="customer_name"
                        class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Nama Pelanggan
                        *</label>
                    <input id="customer_name" type="text" name="customer_name" x-model="customerName" required minlength="2"
                        maxlength="100" placeholder="Nama pemilik kendaraan"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm focus:border-hydro-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="vehicle_type_id"
                        class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Kategori & Ukuran
                        Mobil *</label>
                    <select id="vehicle_type_id" name="vehicle_type_id" x-model="vehicleId" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm focus:border-hydro-500 focus:outline-none">
                        @foreach ($vehicles as $v)
                            <option value="{{ $v->id }}">{{ $v->name }} (Tarif {{ number_format($v->price_multiplier, 2) }}x)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="service_package_id"
                        class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Pilih Paket Layanan
                        *</label>
                    <select id="service_package_id" name="service_package_id" x-model="packageId" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm focus:border-hydro-500 focus:outline-none">
                        @foreach ($packages as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->category === 'ceramic_coating' ? '[Coating]' : '[Cuci]' }} {{ $p->name }} &mdash; Rp
                                {{ number_format($p->base_price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="wash_bay_id"
                        class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Pilih Bilik Cuci (Wash
                        Bay) *</label>
                    <select id="wash_bay_id" name="wash_bay_id" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm focus:border-hydro-500 focus:outline-none">
                        <option value="" disabled @selected(empty($selectedBay))>Pilih bilik yang tersedia...</option>
                        @foreach ($bays as $b)
                            @php
                                $isFree = $b->status === 'available';
                                $statusText = $isFree ? 'Tersedia' : ($b->status === 'occupied' ? 'Sedang Terisi' : 'Perbaikan');
                                $typeTag = $b->bay_type === 'detailing' ? '[Detailing]' : '[Cuci]';
                            @endphp
                            <option value="{{ $b->id }}" @selected((string) $selectedBay === (string) $b->id) @disabled(!$isFree)>
                                {{ $b->bay_code }} {{ $typeTag }} &mdash; {{ $b->name }} ({{ $statusText }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="staff_id"
                        class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Petugas Penanggung
                        Jawab *</label>
                    <select id="staff_id" name="staff_id" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm focus:border-hydro-500 focus:outline-none">
                        @foreach ($staffs as $s)
                            <option value="{{ $s->id }}" @selected((string) old('staff_id', auth()->id()) === (string) $s->id)>
                                {{ $s->name }} ({{ $s->isAdmin() ? 'Supervisor' : 'Detailer' }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="membership_id"
                    class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Keanggotaan Member
                    (Opsional &mdash; Terdeteksi Otomatis via Plat)</label>
                <select id="membership_id" name="membership_id" x-model="membershipId" @change="syncNameFromMember()"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm focus:border-hydro-500 focus:outline-none">
                    <option value="">Pelanggan Reguler (Tanpa Diskon Member)</option>
                    @foreach ($memberships as $m)
                        <option value="{{ $m->id }}">{{ $m->plate_number }} &mdash; {{ $m->customer_name }}
                            ({{ ucfirst($m->tier) }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="notes" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Catatan
                    Kondisi Kendaraan (Opsional)</label>
                <textarea id="notes" name="notes" rows="2" maxlength="500"
                    placeholder="Contoh: Baret halus di bumper depan, velg kotor pekat, atau titip barang di bagasi..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-obsidian-900 text-base sm:text-sm focus:border-hydro-500 focus:outline-none">{{ old('notes') }}</textarea>
            </div>

            <div class="pt-2 flex flex-wrap items-center gap-3">
                <button type="submit"
                    class="min-h-[44px] px-5 py-2.5 rounded-xl bg-hydro-600 hover:bg-hydro-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                    Simpan Tiket Antrean
                </button>
                <a href="{{ route('dashboard') }}"
                    class="min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-obsidian-700 inline-flex items-center transition">
                    Batal
                </a>
            </div>
        </form>

        <div
            class="bg-white dark:bg-obsidian-800 border border-slate-200 dark:border-slate-700/70 rounded-2xl p-5 sm:p-6 h-fit space-y-5 shadow-sm">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-hydro-600 dark:text-hydro-400">Ringkasan Biaya
                    Otomatis</p>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white mt-1">Simulasi Tagihan & Durasi</h2>
            </div>

            <div class="space-y-3 text-sm border-y border-slate-200 dark:border-slate-700 py-4">
                <div class="flex justify-between">
                    <span class="text-slate-500 dark:text-slate-400">Harga Dasar Paket</span>
                    <span class="font-mono font-semibold" x-text="formatRupiah(basePrice)"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 dark:text-slate-400">Pengali Ukuran Mobil</span>
                    <span class="font-mono font-semibold" x-text="multiplier.toFixed(2) + 'x'"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 dark:text-slate-400" x-text="extraFeeLabel"></span>
                    <span class="font-mono font-semibold" x-text="formatRupiah(extraFee)"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 dark:text-slate-400">Subtotal Layanan</span>
                    <span class="font-mono font-semibold" x-text="formatRupiah(subtotal)"></span>
                </div>
                <div class="flex justify-between text-emerald-600 dark:text-emerald-400">
                    <span>Diskon Member (<span x-text="tierLabel"></span>)</span>
                    <span class="font-mono font-semibold" x-text="'- ' + formatRupiah(discount)"></span>
                </div>
            </div>

            <div class="flex items-baseline justify-between">
                <span class="text-sm font-bold text-slate-800 dark:text-slate-200">Total Bayar</span>
                <span class="text-2xl font-extrabold font-mono text-hydro-600 dark:text-hydro-400"
                    x-text="formatRupiah(total)"></span>
            </div>

            <div
                class="p-3.5 rounded-xl bg-slate-50 dark:bg-obsidian-900 border border-slate-200 dark:border-slate-700 text-xs space-y-1.5">
                <p class="font-semibold text-slate-800 dark:text-slate-200">Estimasi Waktu Pengerjaan: <span
                        class="font-mono text-hydro-600 dark:text-hydro-400" x-text="estimatedMinutes + ' Menit'"></span>
                </p>
                <p class="text-slate-500 dark:text-slate-400 leading-relaxed" x-text="sopNote"></p>
            </div>
        </div>
    </div>

    <script>
        function orderCalculator(vehicles, packages, memberships, initPlate, initCustomerName, initVehicle, initPackage, initMember) {
            return {
                vehicles,
                packages,
                memberships,
                plateNumber: initPlate,
                customerName: initCustomerName,
                vehicleId: initVehicle,
                packageId: initPackage,
                membershipId: initMember,

                normalizePlate(value) {
                    return String(value || '').trim().replace(/\s+/g, ' ').toUpperCase();
                },
                matchMemberByPlate() {
                    const clean = this.normalizePlate(this.plateNumber);
                    const found = this.memberships.find(m => this.normalizePlate(m.plate_number) === clean);
                    if (found) {
                        this.membershipId = String(found.id);
                        this.customerName = found.customer_name;
                    } else if (this.membershipId) {
                        const current = this.memberships.find(m => String(m.id) === String(this.membershipId));
                        if (!current || this.normalizePlate(current.plate_number) !== clean) {
                            this.membershipId = '';
                        }
                    }
                },
                syncNameFromMember() {
                    const found = this.memberships.find(m => String(m.id) === String(this.membershipId));
                    if (found) {
                        this.customerName = found.customer_name;
                        this.plateNumber = found.plate_number;
                    }
                },
                get selectedVehicle() {
                    return this.vehicles.find(v => String(v.id) === String(this.vehicleId)) || { price_multiplier: 1, extra_minutes: 0 };
                },
                get selectedPackage() {
                    return this.packages.find(p => String(p.id) === String(this.packageId)) || { base_price: 0, duration_minutes: 30, category: 'express_wash', coating_layers: 0 };
                },
                get selectedMember() {
                    return this.memberships.find(m => String(m.id) === String(this.membershipId)) || null;
                },
                get basePrice() {
                    return Number(this.selectedPackage.base_price || 0);
                },
                get multiplier() {
                    return Number(this.selectedVehicle.price_multiplier || 1);
                },
                get extraFeeLabel() {
                    return this.selectedPackage.category === 'ceramic_coating'
                        ? 'Biaya Chemical Coating'
                        : 'Biaya Cuci Kolong (Underbody)';
                },
                get extraFee() {
                    return this.selectedPackage.category === 'ceramic_coating'
                        ? (Math.max(1, Number(this.selectedPackage.coating_layers || 1)) * 175000)
                        : 10000;
                },
                get subtotal() {
                    return Math.round((this.basePrice * this.multiplier) + this.extraFee);
                },
                get discountRate() {
                    if (!this.selectedMember) return 0;
                    const rates = { silver: 0.05, gold: 0.12, platinum: 0.20 };
                    return rates[this.selectedMember.tier.toLowerCase()] || 0;
                },
                get tierLabel() {
                    return this.selectedMember ? this.selectedMember.tier.toUpperCase() : 'Reguler';
                },
                get discount() {
                    return Math.round(this.subtotal * this.discountRate);
                },
                get total() {
                    return Math.max(0, this.subtotal - this.discount);
                },
                get estimatedMinutes() {
                    const base = Number(this.selectedPackage.duration_minutes || 30);
                    const extra = Number(this.selectedVehicle.extra_minutes || 0);
                    const layerMins = this.selectedPackage.category === 'ceramic_coating'
                        ? (Math.max(1, Number(this.selectedPackage.coating_layers || 1)) * 35)
                        : 0;
                    return base + extra + layerMins;
                },
                get sopNote() {
                    return this.selectedPackage.category === 'ceramic_coating'
                        ? 'SOP Detailing: Chemical decontamination & clay bar, multi-stage paint correction, aplikasi 9H Nano Ceramic & infrared curing.'
                        : 'SOP Cuci Cepat: Pre-wash high pressure rinse & snow foam pH-neutral, two-bucket wash, underbody degreasing & air-blow drying.';
                },
                formatRupiah(val) {
                    return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
                }
            };
        }
    </script>
@endsection