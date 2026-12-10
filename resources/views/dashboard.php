<?php require resource_path('views/layouts/header.php'); ?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-xl">
        <p class="text-xs text-slate-400 uppercase">Pendapatan Selesai Hari Ini</p>
        <p class="text-2xl font-bold text-emerald-400 mt-1">Rp <?= number_format($todayRevenue, 0, ',', '.') ?></p>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-xl">
        <p class="text-xs text-slate-400 uppercase">Kendaraan Aktif di Bay</p>
        <p class="text-2xl font-bold text-purple-400 mt-1"><?= e($activeCount) ?> / 4 Bay</p>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-xl">
        <p class="text-xs text-slate-400 uppercase">Detailer Standby</p>
        <p class="text-2xl font-bold text-sky-400 mt-1"><?= e($availableStaff) ?> Petugas</p>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-xl">
        <p class="text-xs text-slate-400 uppercase">Total Member Aktif</p>
        <p class="text-2xl font-bold text-amber-400 mt-1"><?= e($totalMembers) ?> Member</p>
    </div>
</div>

<div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-semibold text-white">Live Bay Queue Monitor</h2>
    <a href="<?= route('transactions.index') ?>" class="px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-500 text-sm font-medium">
        + Input Antrean Baru
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <?php foreach ($bays as $bay): ?>
        <div class="bg-slate-900 border <?= $bay['is_occupied'] ? 'border-purple-600' : 'border-slate-800' ?> rounded-xl p-5">
            <div class="flex justify-between items-center mb-3">
                <span class="font-bold text-base">BAY #<?= e($bay['bay_number']) ?></span>
                <?php if ($bay['is_occupied']): ?>
                    <span class="px-2 py-0.5 text-xs rounded bg-purple-950 text-purple-300 border border-purple-700">TERISI</span>
                <?php else: ?>
                    <span class="px-2 py-0.5 text-xs rounded bg-emerald-950 text-emerald-300 border border-emerald-700">KOSONG</span>
                <?php endif; ?>
            </div>

            <?php if ($bay['is_occupied']): ?>
                <?php $trx = $bay['transaction']; ?>
                <div class="space-y-1.5 text-sm">
                    <p class="font-mono text-purple-400 font-semibold"><?= e($trx->plate_number) ?></p>
                    <p class="text-slate-300"><?= e($trx->customer_name) ?></p>
                    <p class="text-xs text-slate-400"><?= e($trx->servicePackage->name) ?> (<?= e($trx->vehicleType->name) ?>)</p>
                    <p class="text-xs text-slate-400">Petugas: <span class="text-slate-200"><?= e($trx->staff->name) ?></span></p>
                    <p class="text-xs text-amber-400">Estimasi: <?= e($trx->estimated_minutes) ?> menit</p>
                </div>
            <?php else: ?>
                <p class="text-sm text-slate-500 py-6 text-center">Siap menerima kendaraan</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php require resource_path('views/layouts/footer.php'); ?>