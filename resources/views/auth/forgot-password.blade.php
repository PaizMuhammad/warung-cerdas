<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi — Warung Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-900 via-teal-800 to-slate-900 flex items-center justify-center p-5">

    <div class="w-full max-w-md bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl p-7 border border-white/40">
        <div class="flex flex-col items-center text-center mb-6">
            <div class="h-14 w-14 rounded-3xl bg-amber-100 text-amber-600 flex items-center justify-center shadow-md mb-3">
                <i data-lucide="key-round" class="w-7 h-7"></i>
            </div>
            <h1 class="text-xl font-extrabold text-slate-900">Pemulihan Kata Sandi</h1>
            <p class="text-xs text-slate-500 mt-1">Verifikasi email & 6 digit PIN keamanan akun warung Anda</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                <i data-lucide="shield-alert" class="w-4 h-4 shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Email Akun Terdaftar</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="pemilik@warung.id" required
                    class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-100 border border-slate-200 font-medium focus:bg-white focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">6 Digit PIN Keamanan</label>
                <input type="password" name="recovery_pin" maxlength="6" pattern="\d{6}" inputmode="numeric" placeholder="••••••" required
                    class="w-full px-3.5 py-2.5 rounded-2xl bg-amber-50 border border-amber-300 font-extrabold tracking-widest text-center text-sm focus:bg-white focus:border-amber-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-2.5 pt-1">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kata Sandi Baru</label>
                    <input type="password" name="password" placeholder="Min. 6 karakter" required
                        class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-100 border border-slate-200 font-medium focus:bg-white focus:border-emerald-500 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Ulangi Sandi Baru</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi sandi" required
                        class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-100 border border-slate-200 font-medium focus:bg-white focus:border-emerald-500 outline-none">
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm shadow-lg transition-all active:scale-[0.98] mt-2">
                Simpan Kata Sandi Baru
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-5">
            Ingat kata sandi? <a href="{{ route('login') }}" class="font-extrabold text-emerald-600 hover:underline">&larr; Kembali ke Halaman Masuk</a>
        </p>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>