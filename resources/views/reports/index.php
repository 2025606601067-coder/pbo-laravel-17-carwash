<?php require resource_path('views/layouts/header.php'); ?>

<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <h1 class="text-xl font-bold">Laporan Rekapitulasi Transaksi Selesai</h1>
    <form method="GET" class="flex gap-2 text-xs">
        <input type="date" name="start_date" value="<?= e($startDate) ?>" class="px-3 py-1.5 rounded bg-slate-900 border border-slate-700">
        <input type="date" name="end_date" value="<?= e($endDate) ?>" class="px-3 py-1.5 rounded bg-slate-900 border border-slate-700">
        <button class="px-4 py-1.5 rounded bg-purple-600 font-medium">Tampilkan</button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl">
        <p class="text-xs text-slate-400">Total Pendapatan Bersih</p>
        <p class="text-xl font-bold text-emerald-400">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></p>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl">
        <p class="text-xs text-slate-400">Total Diskon Member</p>
        <p class="text-xl font-bold text-amber-400">Rp <?= number_format($totalDiscount, 0, ',', '.') ?></p>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl">
        <p class="text-xs text-slate-400">Total PPN (11%)</p>
        <p class="text-xl font-bold text-sky-400">Rp <?= number_format($totalTax, 0, ',', '.') ?></p>
    </div>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-xl p-6 overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="border-b border-slate-800 text-slate-400 uppercase">
            <tr>
                <th class="py-2">Tanggal</th>
                <th class="py-2">Kode Antrean</th>
                <th class="py-2">Plat & Kendaraan</th>
                <th class="py-2">Paket</th>
                <th class="py-2">Petugas</th>
                <th class="py-2">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            <?php foreach ($transactions as $t): ?>
            <tr>
                <td class="py-2.5"><?= e($t->created_at->format('d/m/Y H:i')) ?></td>
                <td class="py-2.5 font-mono text-purple-400"><?= e($t->queue_code) ?></td>
                <td class="py-2.5"><?= e($t->plate_number) ?> (<?= e($t->vehicleType->name) ?>)</td>
                <td class="py-2.5"><?= e($t->servicePackage->name) ?></td>
                <td class="py-2.5"><?= e($t->staff->name) ?></td>
                <td class="py-2.5 text-emerald-400 font-semibold">Rp <?= number_format($t->total_price, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require resource_path('views/layouts/footer.php'); ?>