@extends('layouts.app')
@section('title', 'Laporan Keuangan — Warung Cerdas')

@section('content')
<div class="space-y-6">

    <!-- Filter Periode -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Laporan Keuangan Warung</h2>
            <p class="text-xs text-slate-500">Pemisahan otomatis uang modal & keuntungan bersih</p>
        </div>
        <div class="flex bg-white p-1 rounded-2xl border border-slate-200 text-xs font-bold">
            <a href="{{ route('laporan.index', ['period' => 'today']) }}" class="px-3 py-1.5 rounded-xl transition-all {{ $period === 'today' ? 'bg-emerald-600 text-white' : 'text-slate-500' }}">Hari Ini</a>
            <a href="{{ route('laporan.index', ['period' => 'week']) }}" class="px-3 py-1.5 rounded-xl transition-all {{ $period === 'week' ? 'bg-emerald-600 text-white' : 'text-slate-500' }}">7 Hari</a>
            <a href="{{ route('laporan.index', ['period' => 'all']) }}" class="px-3 py-1.5 rounded-xl transition-all {{ $period === 'all' ? 'bg-emerald-600 text-white' : 'text-slate-500' }}">Semua</a>
        </div>
    </div>

    <!-- Highlight Kartu Untung Bersih -->
    <div class="p-6 rounded-3xl bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-700 text-white shadow-xl shadow-emerald-600/20">
        <span class="text-[11px] font-bold uppercase tracking-wider bg-white/20 px-3 py-1 rounded-full">Keuntungan Bersih Siap Pakai</span>
        <p class="text-3xl font-extrabold tracking-tight mt-3">Rp {{ number_format($untungBersih, 0, ',', '.') }}</p>
        <p class="text-xs opacity-85 mt-1">Sudah dikurangi modal barang terjual & biaya operasional warung</p>

        <div class="grid grid-cols-3 gap-2.5 mt-5 pt-4 border-t border-white/20 text-xs">
            <div>
                <span class="opacity-75 block text-[11px]">Total Omzet</span>
                <span class="font-extrabold">Rp {{ number_format($omzet, 0, ',', '.') }}</span>
            </div>
            <div>
                <span class="opacity-75 block text-[11px]">Uang Modal</span>
                <span class="font-extrabold">Rp {{ number_format($modal, 0, ',', '.') }}</span>
            </div>
            <div>
                <span class="opacity-75 block text-[11px]">Biaya Ops</span>
                <span class="font-extrabold">Rp {{ number_format($biayaOperasional, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Form Catat Pengeluaran Operasional -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
        <h3 class="text-sm font-extrabold text-slate-900 mb-3 flex items-center gap-2">
            <i data-lucide="receipt" class="w-4 h-4 text-rose-500"></i>
            Catat Pengeluaran Operasional Warung
        </h3>
        <form action="{{ route('laporan.expense') }}" method="POST" class="flex flex-col sm:flex-row gap-2.5">
            @csrf
            <input type="text" name="title" placeholder="Contoh: Token Listrik / Plastik Kresek" required
                class="flex-1 px-3.5 py-2.5 rounded-2xl bg-slate-100 border border-slate-200 text-xs font-medium outline-none focus:bg-white focus:border-emerald-500">
            <input type="number" name="amount" placeholder="Nominal (Rp)" required
                class="sm:w-36 px-3.5 py-2.5 rounded-2xl bg-slate-100 border border-slate-200 text-xs font-bold outline-none focus:bg-white focus:border-emerald-500">
            <button type="submit" class="px-5 py-2.5 rounded-2xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md shadow-rose-600/20 transition-all active:scale-95">
                Simpan Biaya
            </button>
        </form>

        @if($expenses->isNotEmpty())
        <div class="mt-4 pt-3 border-t border-slate-100 space-y-2">
            @foreach($expenses as $exp)
            <div class="flex items-center justify-between text-xs">
                <span class="text-slate-600 font-medium">{{ $exp->title }} <span class="text-[10px] text-slate-400">({{ $exp->expense_date }})</span></span>
                <span class="font-bold text-rose-600">-Rp {{ number_format($exp->amount, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- Riwayat Transaksi Terakhir -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-3">
        <h3 class="text-sm font-extrabold text-slate-900">Riwayat Struk Penjualan Terakhir</h3>
        <div class="space-y-2.5">
            @foreach($recentTransactions as $trx)
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-extrabold text-slate-800">{{ $trx->invoice_code }}</span>
                        <span class="text-[10px] text-slate-400">{{ $trx->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        {{ $trx->items->map(fn($i) => ($i->product->name ?? 'Item') . ' (x' . $i->quantity . ')')->implode(', ') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-extrabold text-slate-900">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</p>
                    <p class="text-[10px] font-bold text-emerald-600">+Laba Rp {{ number_format($trx->gross_profit, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection