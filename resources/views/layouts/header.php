<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarWash & Auto Detailing Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">
    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-6">
                <a href="<?= route('dashboard') ?>" class="text-xl font-bold text-purple-400 tracking-tight">
                    AutoDetail<span class="text-white">Pro</span>
                </a>
                <div class="flex gap-4 text-sm">
                    <a href="<?= route('dashboard') ?>" class="hover:text-purple-400 <?= request()->routeIs('dashboard') ? 'text-purple-400 font-semibold' : 'text-slate-300' ?>">Dashboard & Bay</a>
                    <a href="<?= route('transactions.index') ?>" class="hover:text-purple-400 <?= request()->routeIs('transactions.*') ? 'text-purple-400 font-semibold' : 'text-slate-300' ?>">Antrean & Transaksi</a>
                    <?php if (auth()->user()->role === 'admin'): ?>
                        <a href="<?= route('master.index') ?>" class="hover:text-purple-400 <?= request()->routeIs('master.*') ? 'text-purple-400 font-semibold' : 'text-slate-300' ?>">Master Data</a>
                        <a href="<?= route('reports.index') ?>" class="hover:text-purple-400 <?= request()->routeIs('reports.*') ? 'text-purple-400 font-semibold' : 'text-slate-300' ?>">Laporan</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="px-2.5 py-1 rounded bg-purple-950 border border-purple-700 text-purple-300 text-xs uppercase">
                    <?= e(auth()->user()->name) ?> (<?= e(auth()->user()->role) ?>)
                </span>
                <form action="<?= route('logout') ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="text-rose-400 hover:text-rose-300">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl w-full mx-auto px-6 py-8 flex-1">
        <?php if (session('success')): ?>
            <div class="mb-6 p-4 rounded-lg bg-emerald-950/80 border border-emerald-700 text-emerald-300 text-sm">
                <?= e(session('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session('error')): ?>
            <div class="mb-6 p-4 rounded-lg bg-rose-950/80 border border-rose-700 text-rose-300 text-sm">
                <?= e(session('error')) ?>
            </div>
        <?php endif; ?>

        <?php if ($errors->any()): ?>
            <div class="mb-6 p-4 rounded-lg bg-rose-950/80 border border-rose-700 text-rose-300 text-sm">
                <ul class="list-disc pl-5">
                    <?php foreach ($errors->all() as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>