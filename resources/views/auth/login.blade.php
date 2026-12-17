<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem &mdash; HydroShield Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        studio: {
                            950: '#0C1017',
                            900: '#131924',
                            800: '#1C2433',
                            700: '#2A3548',
                        },
                        steel: {
                            400: '#7C98B6',
                            500: '#537396',
                            600: '#3D5A7C',
                            700: '#2E4663',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-studio-950 text-slate-200 min-h-screen flex items-center justify-center p-4 sm:p-6 font-sans antialiased selection:bg-steel-600 selection:text-white">

    <div
        x-data="{ showPass: false }"
        class="w-full max-w-md bg-studio-900 border border-studio-800 rounded-2xl shadow-2xl p-8 sm:p-9"
    >
        <div class="mb-7">
            <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">Masuk ke Panel Operasional</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed">Silakan masukkan kredensial akun Admin atau Petugas Bay Anda.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-3.5 rounded-xl bg-rose-950/40 border border-rose-800/60 text-rose-200 text-xs flex items-center gap-2.5">
                <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M12 3a9 9 0 100 18 9 9 0 000-18z"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium text-slate-300 mb-2">Email Akun</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@hydroshield.test"
                    class="w-full px-4 py-3 rounded-xl bg-studio-950 border border-studio-700 text-base sm:text-sm text-slate-100 placeholder-slate-500 focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 focus:outline-none transition"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-300 mb-2">Kata Sandi</label>
                <div class="relative">
                    <input
                        id="password"
                        :type="showPass ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full px-4 py-3 pr-16 rounded-xl bg-studio-950 border border-studio-700 text-base sm:text-sm text-slate-100 placeholder-slate-500 focus:border-steel-500 focus:ring-2 focus:ring-steel-500/20 focus:outline-none transition"
                    >
                    <button
                        type="button"
                        @click="showPass = !showPass"
                        class="absolute inset-y-0 right-0 min-w-[44px] px-4 flex items-center justify-center text-slate-400 hover:text-slate-200 text-xs font-mono cursor-pointer"
                        title="Tampilkan atau sembunyikan kata sandi"
                    >
                        <span x-text="showPass ? 'Hide' : 'Show'"></span>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2.5 min-h-[44px] text-xs text-slate-400 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded bg-studio-950 border-studio-700 text-steel-600 focus:ring-steel-500/30">
                    <span>Ingat sesi masuk saya</span>
                </label>
            </div>

            <button
                type="submit"
                class="w-full min-h-[44px] py-3 px-4 rounded-xl bg-steel-600 hover:bg-steel-500 active:bg-steel-700 text-white font-semibold text-sm shadow-lg shadow-black/25 transition duration-150 cursor-pointer mt-1"
            >
                Masuk ke Dashboard
            </button>
        </form>
    </div>

</body>
</html>