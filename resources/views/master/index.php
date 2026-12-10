<?php require resource_path('views/layouts/header.php'); ?>

<h1 class="text-xl font-bold text-white mb-6">Manajemen Master Data (Admin)</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <h2 class="font-semibold text-purple-400 mb-3">1. Jenis Kendaraan</h2>
        <form action="<?= route('master.vehicles.store') ?>" method="POST" class="flex gap-2 mb-4 text-xs">
            <?= csrf_field() ?>
            <input type="text" name="name" placeholder="Nama (mis. SUV)" required class="flex-1 px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <input type="number" step="0.05" name="price_multiplier" placeholder="Multiplier (1.2)" required class="w-28 px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <button class="px-3 py-1.5 rounded bg-purple-600 font-medium">Tambah</button>
        </form>
        <ul class="divide-y divide-slate-800 text-xs">
            <?php foreach ($vehicleTypes as $v): ?>
                <li class="py-2 flex justify-between">
                    <span><?= e($v->name) ?> (x<?= e($v->price_multiplier) ?>)</span>
                    <form action="<?= route('master.vehicles.destroy', $v) ?>" method="POST">
                        <?= csrf_field() ?>
                        <?= method_field('DELETE') ?>
                        <button class="text-rose-400">Hapus</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <h2 class="font-semibold text-purple-400 mb-3">2. Paket Cuci & Coating</h2>
        <form action="<?= route('master.packages.store') ?>" method="POST" class="grid grid-cols-2 gap-2 mb-4 text-xs">
            <?= csrf_field() ?>
            <input type="text" name="name" placeholder="Nama Paket" required class="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <select name="category" class="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
                <option value="express_wash">Express Wash</option>
                <option value="ceramic_coating">Ceramic Coating</option>
            </select>
            <input type="number" name="base_price" placeholder="Harga Dasar" required class="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <input type="number" name="base_duration_minutes" placeholder="Durasi (Menit)" required class="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <button class="col-span-2 py-1.5 rounded bg-purple-600 font-medium">Tambah Paket</button>
        </form>
        <ul class="divide-y divide-slate-800 text-xs">
            <?php foreach ($packages as $p): ?>
                <li class="py-2 flex justify-between">
                    <span><?= e($p->name) ?> [<?= e($p->category) ?>] - Rp <?= number_format($p->base_price, 0, ',', '.') ?></span>
                    <form action="<?= route('master.packages.destroy', $p) ?>" method="POST">
                        <?= csrf_field() ?>
                        <?= method_field('DELETE') ?>
                        <button class="text-rose-400">Hapus</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <h2 class="font-semibold text-purple-400 mb-3">3. Petugas / Detailer</h2>
        <form action="<?= route('master.staffs.store') ?>" method="POST" class="flex gap-2 mb-4 text-xs">
            <?= csrf_field() ?>
            <input type="text" name="name" placeholder="Nama Petugas" required class="flex-1 px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <input type="text" name="specialty" placeholder="Spesialisasi" required class="flex-1 px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <input type="hidden" name="status" value="available">
            <button class="px-3 py-1.5 rounded bg-purple-600 font-medium">Tambah</button>
        </form>
        <ul class="divide-y divide-slate-800 text-xs">
            <?php foreach ($staffs as $s): ?>
                <li class="py-2 flex justify-between">
                    <span><?= e($s->name) ?> - <?= e($s->specialty) ?> (<?= e($s->status) ?>)</span>
                    <form action="<?= route('master.staffs.destroy', $s) ?>" method="POST">
                        <?= csrf_field() ?>
                        <?= method_field('DELETE') ?>
                        <button class="text-rose-400">Hapus</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
        <h2 class="font-semibold text-purple-400 mb-3">4. Membership Pelanggan</h2>
        <form action="<?= route('master.members.store') ?>" method="POST" class="grid grid-cols-2 gap-2 mb-4 text-xs">
            <?= csrf_field() ?>
            <input type="text" name="member_code" placeholder="Kode (CW-SIL-003)" required class="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <input type="text" name="customer_name" placeholder="Nama Pelanggan" required class="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <input type="text" name="plate_number" placeholder="Plat Nomor" required class="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <input type="text" name="phone" placeholder="No HP" required class="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
            <select name="tier" class="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700">
                <option value="silver">Silver (5%)</option>
                <option value="gold">Gold (10%)</option>
                <option value="platinum">Platinum (20%)</option>
            </select>
            <button class="py-1.5 rounded bg-purple-600 font-medium">Daftarkan Member</button>
        </form>
        <ul class="divide-y divide-slate-800 text-xs">
            <?php foreach ($memberships as $m): ?>
                <li class="py-2 flex justify-between">
                    <span><?= e($m->member_code) ?> - <?= e($m->customer_name) ?> (<?= strtoupper(e($m->tier)) ?>)</span>
                    <form action="<?= route('master.members.destroy', $m) ?>" method="POST">
                        <?= csrf_field() ?>
                        <?= method_field('DELETE') ?>
                        <button class="text-rose-400">Hapus</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<?php require resource_path('views/layouts/footer.php'); ?>