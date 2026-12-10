<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AutoDetailPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-purple-400 mb-1">AutoDetail<span class="text-white">Pro</span></h1>
        <p class="text-slate-400 text-sm mb-6">Sistem Manajemen Car Wash & Auto Detailing</p>

        <?php if ($errors->any()): ?>
            <div class="mb-4 p-3 rounded bg-rose-950 border border-rose-700 text-rose-300 text-sm">
                <?= e($errors->first()) ?>
            </div>
        <?php endif; ?>

        <form action="<?= route('login') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm text-slate-300 mb-1">Email</label>
                <input type="email" name="email" value="admin@carwash.test" required class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-white focus:border-purple-500 outline-none">
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1">Password</label>
                <input type="password" name="password" value="password" required class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-white focus:border-purple-500 outline-none">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-purple-600 hover:bg-purple-500 font-semibold transition">
                Masuk Sistem
            </button>
        </form>
        <div class="mt-6 pt-4 border-t border-slate-800 text-xs text-slate-400 space-y-1">
            <p>Admin: <span class="text-slate-200">admin@carwash.test</span> / password</p>
            <p>Operator: <span class="text-slate-200">user@carwash.test</span> / password</p>
        </div>
    </div>
</body>
</html>