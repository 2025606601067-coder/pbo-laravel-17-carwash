<?php require resource_path('views/layouts/header.php'); ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 h-fit">
        <h2 class="text-lg font-semibold text-purple-400 mb-4">Booking Cuci / Detailing</h2>
        <form action="<?= route('transactions.store') ?>" method="POST" class="space-y-3 text-sm">
            <?= csrf_field() ?>
            <div>
                <label class="block text-slate-300 mb-1">Kode Member (Opsional)</label>
                <input type="text" name="member_code" placeholder="Contoh: CW-GOLD-001" class="w-full px-3 py-2 rounded bg-slate-950 border border-slate-700">
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Nama Pelanggan</label>
                <input type="text" name="customer_name" required class="w-full px-3 py-2 rounded bg-slate-950 border border-slate-700">
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Nomor Plat Kendaraan</label>
                <input type="text" name="plate_number" placeholder="BE 1234 AB" required class="w-full px-3 py-2 rounded bg-slate-950 border border-slate-700 uppercase">
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Jenis Kendaraan</label>
                <select name="vehicle_type_id" required class="w-full px-3 py-2 rounded bg-slate-950 border border-slate-700">
                    <?php foreach ($vehicleTypes as $vt): ?>
                        <option value="<?= e($vt->id) ?>"><?= e($vt->name) ?> (x<?= e($vt->price_multiplier) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Paket Layanan</label>
                <select name="service_package_id" required class="w-full px-3 py-2 rounded bg-slate-950 border border-slate-700">
                    <?php foreach ($packages as $pkg): ?>
                        <option value="<?= e($pkg->id) ?>"><?= e($pkg->name) ?> - Rp <?= number_format($pkg->base_price, 0, ',', '.') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 mb-1">Pilih Bay (1-4)</label>
                    <select name="bay_number" required class="w-full px-3 py-2 rounded bg-slate-950 border border-slate-700">
                        <?php for ($b = 1; $b <= 4; $b++): ?>
                            <option value="<?= $b ?>">Bay #<?= $b ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Layer Coating</label>
                    <input type="number" name="coating_layers" value="1" min="1" max="5" class="w-full px-3 py-2 rounded bg-slate-950 border border-slate-700">
                </div>
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Petugas / Detailer</label>
                <select name="staff_id" required class="w-full px-3 py-2 rounded bg-slate-950 border border-slate-700">
                    <?php foreach ($staffs as $st): ?>
                        <option value="<?= e($st->id) ?>"><?= e($st->name) ?> (<?= e($st->specialty) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <label class="flex items-center gap-2 text-slate-300 pt-1">
                <input type="checkbox" name="include_vacuum" value="1" class="rounded bg-slate-950 border-slate-700">
                <span>Tambah Vakum Ekstra (+Rp 25.000 untuk Express Wash)</span>
            </label>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-purple-600 hover:bg-purple-500 font-semibold mt-2">
                Proses & Masuk Antrean
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-xl p-6">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <h2 class="text-lg font-semibold">Daftar Antrean & Riwayat Transaksi</h2>
            <form method="GET" class="flex flex-wrap gap-2 text-xs">
                <input type="text" name="search" value="<?= e(request('search')) ?>" placeholder="Cari plat / nama..." class="px-3 py-1.5 rounded bg-slate-950 border border-slate-700">
                <select name="category" class="px-3 py-1.5 rounded bg-slate-950 border border-slate-700">
                    <option value="">Semua Kategori</option>
                    <option value="express_wash" <?= request('category') === 'express_wash' ? 'selected' : '' ?>>Express Wash</option>
                    <option value="ceramic_coating" <?= request('category') === 'ceramic_coating' ? 'selected' : '' ?>>Ceramic Coating</option>
                </select>
                <select name="status" class="px-3 py-1.5 rounded bg-slate-950 border border-slate-700">
                    <option value="">Semua Status</option>
                    <option value="waiting" <?= request('status') === 'waiting' ? 'selected' : '' ?>>Waiting</option>
                    <option value="washing" <?= request('status') === 'washing' ? 'selected' : '' ?>>Washing</option>
                    <option value="finishing" <?= request('status') === 'finishing' ? 'selected' : '' ?>>Finishing</option>
                    <option value="completed" <?= request('status') === 'completed' ? 'selected' : '' ?>>Completed</option>
                </select>
                <button type="submit" class="px-3 py-1.5 rounded bg-purple-600 hover:bg-purple-500 font-medium">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-slate-800 text-slate-400 uppercase">
                    <tr>
                        <th class="py-3 px-2">Kode / Bay</th>
                        <th class="py-3 px-2">Kendaraan</th>
                        <th class="py-3 px-2">Layanan</th>
                        <th class="py-3 px-2">Total Biaya</th>
                        <th class="py-3 px-2">Status</th>
                        <th class="py-3 px-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php foreach ($transactions as $trx): ?>
                    <tr>
                        <td class="py-3 px-2">
                            <div class="font-mono text-purple-400"><?= e($trx->queue_code) ?></div>
                            <div class="text-slate-400">Bay #<?= e($trx->bay_number) ?> • <?= e($trx->staff->name) ?></div>
                        </td>
                        <td class="py-3 px-2">
                            <div class="font-semibold"><?= e($trx->plate_number) ?></div>
                            <div class="text-slate-400"><?= e($trx->customer_name) ?> (<?= e($trx->vehicleType->name) ?>)</div>
                        </td>
                        <td class="py-3 px-2">
                            <div><?= e($trx->servicePackage->name) ?></div>
                            <div class="text-slate-400">Est. <?= e($trx->estimated_minutes) ?> mnt</div>
                        </td>
                        <td class="py-3 px-2">
                            <div class="font-semibold text-emerald-400">Rp <?= number_format($trx->total_price, 0, ',', '.') ?></div>
                            <?php if ($trx->discount_amount > 0): ?>
                                <div class="text-amber-400">Diskon: -Rp <?= number_format($trx->discount_amount, 0, ',', '.') ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-2">
                            <form action="<?= route('transactions.status', $trx) ?>" method="POST">
                                <?= csrf_field() ?>
                                <?= method_field('PATCH') ?>
                                <select name="status" onchange="this.form.submit()" class="px-2 py-1 rounded bg-slate-950 border border-slate-700 text-xs">
                                    <?php foreach (['waiting', 'washing', 'finishing', 'completed'] as $st): ?>
                                        <option value="<?= $st ?>" <?= $trx->status === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </td>
                        <td class="py-3 px-2">
                            <?php if (auth()->user()->role === 'admin'): ?>
                                <form action="<?= route('transactions.destroy', $trx) ?>" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                    <?= csrf_field() ?>
                                    <?= method_field('DELETE') ?>
                                    <button class="text-rose-400 hover:underline">Hapus</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-4"><?= $transactions->links() ?></div>
    </div>
</div>

<?php require resource_path('views/layouts/footer.php'); ?>