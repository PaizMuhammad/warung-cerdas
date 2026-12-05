<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warung Cerdas')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top left, #ecfdf5 0%, #f1f5f9 45%, #e2e8f0 100%);
        }
        .glass-nav {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up { animation: slideUp 0.35s ease-out forwards; }
    </style>
</head>
<body class="min-h-screen text-slate-800 antialiased selection:bg-emerald-500 selection:text-white">

    <!-- Responsive App Shell: Full-bleed di HP, Floating Modern Frame di Desktop -->
    <div class="mx-auto min-h-screen max-w-md md:max-w-3xl lg:max-w-5xl bg-slate-50/90 md:my-6 md:min-h-[calc(100vh-3rem)] md:rounded-3xl md:shadow-2xl md:shadow-slate-300/60 md:border md:border-white/80 flex flex-col justify-between overflow-hidden relative">

        <!-- Top Header -->
        <header class="glass-nav sticky top-0 z-30 border-b border-slate-200/70 px-5 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
                    <i data-lucide="store" class="w-5 h-5"></i>
                </div>
                <div>
                    <h1 class="text-base font-extrabold tracking-tight text-slate-900 leading-tight">Warung Cerdas</h1>
                    <p class="text-[11px] font-medium text-emerald-600 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        {{ auth()->user()->name ?? 'Pemilik Warung' }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <!-- Desktop Quick Nav -->
                <nav class="hidden md:flex items-center gap-1 bg-slate-100/90 p-1 rounded-2xl border border-slate-200/60 mr-2">
                    <a href="{{ route('kasir.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('kasir.*') ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Kasir</a>
                    <a href="{{ route('barang.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('barang.*') ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Barang & Stok</a>
                    <a href="{{ route('analitik.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('analitik.*') ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Analitik AI</a>
                    <a href="{{ route('laporan.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('laporan.*') ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Laporan</a>
                </nav>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar" class="p-2.5 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-500 hover:text-rose-600 transition-all active:scale-95">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </header>

        <!-- Flash Notification -->
        @if(session('success'))
            <div class="mx-5 mt-4 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2.5 animate-slide-up">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Main Content -->
        <main class="flex-1 p-5 pb-28 md:pb-8 animate-slide-up">
            @yield('content')
        </main>

        <!-- Mobile Bottom Navigation (4 Tab Utama) -->
        <nav class="md:hidden glass-nav fixed bottom-0 left-0 right-0 z-40 border-t border-slate-200/80 px-3 py-2 flex justify-around items-center max-w-md mx-auto">
            <a href="{{ route('kasir.index') }}" class="flex flex-col items-center gap-1 py-1 px-3 rounded-2xl transition-all {{ request()->routeIs('kasir.*') ? 'text-emerald-600 bg-emerald-50/80 font-bold' : 'text-slate-400 hover:text-slate-600 font-medium' }}">
                <i data-lucide="calculator" class="w-5 h-5"></i>
                <span class="text-[11px]">Kasir</span>
            </a>
            <a href="{{ route('barang.index') }}" class="flex flex-col items-center gap-1 py-1 px-3 rounded-2xl transition-all {{ request()->routeIs('barang.*') ? 'text-emerald-600 bg-emerald-50/80 font-bold' : 'text-slate-400 hover:text-slate-600 font-medium' }}">
                <i data-lucide="package" class="w-5 h-5"></i>
                <span class="text-[11px]">Barang</span>
            </a>
            <a href="{{ route('analitik.index') }}" class="flex flex-col items-center gap-1 py-1 px-3 rounded-2xl transition-all {{ request()->routeIs('analitik.*') ? 'text-emerald-600 bg-emerald-50/80 font-bold' : 'text-slate-400 hover:text-slate-600 font-medium' }}">
                <i data-lucide="sparkles" class="w-5 h-5"></i>
                <span class="text-[11px]">Analitik</span>
            </a>
            <a href="{{ route('laporan.index') }}" class="flex flex-col items-center gap-1 py-1 px-3 rounded-2xl transition-all {{ request()->routeIs('laporan.*') ? 'text-emerald-600 bg-emerald-50/80 font-bold' : 'text-slate-400 hover:text-slate-600 font-medium' }}">
                <i data-lucide="wallet" class="w-5 h-5"></i>
                <span class="text-[11px]">Laporan</span>
            </a>
        </nav>
    </div>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>