<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Warung Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-900 via-teal-800 to-slate-900 flex items-center justify-center p-5">

    <div class="w-full max-w-md bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl p-8 border border-white/40">
        <div class="flex flex-col items-center text-center mb-7">
            <div class="h-16 w-16 rounded-3xl bg-gradient-to-tr from-emerald-500 to-teal-400 flex items-center justify-center text-white shadow-xl shadow-emerald-500/30 mb-4 rotate-3">
                <i data-lucide="store" class="w-8 h-8"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Warung Cerdas</h1>
            <p class="text-xs font-medium text-slate-500 mt-1">Kasir Digital, Otomasi Stok & Analitik Pintar</p>
        </div>

        @if(session('status'))
            <div class="mb-5 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" autocomplete="off" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Pemilik Warung</label>
                <div class="relative">
                    <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email warung Anda" required
                        class="w-full pl-10 pr-4 py-3 rounded-2xl bg-slate-100/80 border border-slate-200 text-sm font-medium focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                    <input type="password" name="password" placeholder="Masukkan kata sandi" required
                        class="w-full pl-10 pr-4 py-3 rounded-2xl bg-slate-100/80 border border-slate-200 text-sm font-medium focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-slate-600 font-medium cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-emerald-600 focus:ring-emerald-500">
                    Ingat sesi saya
                </label>
                <a href="{{ route('password.request') }}" class="text-amber-600 hover:text-amber-700 font-bold hover:underline">
                    Lupa password?
                </a>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-sm shadow-lg shadow-emerald-600/30 transition-all active:scale-[0.98] flex items-center justify-center gap-2 mt-2">
                <span>Buka Kasir Warung</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-6 pt-4 border-t border-slate-100">
            Belum punya akun warung?
            <a href="{{ route('register') }}" class="font-extrabold text-emerald-600 hover:underline">Daftar Akun Baru &rarr;</a>
        </p>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>