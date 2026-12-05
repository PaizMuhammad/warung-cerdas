@extends('layouts.app')
@section('title', 'Barang & Stok Auto-PO — Warung Cerdas')

@section('content')
<div class="space-y-6">

    <!-- Panel Otomasi Kulakan (Auto-PO) -->
    <div class="rounded-3xl bg-gradient-to-br from-amber-500 via-orange-500 to-rose-500 p-5 text-white shadow-xl shadow-orange-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-3">
                <div class="h-11 w-11 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center">
                    <i data-lucide="zap" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider bg-white/20 px-2.5 py-0.5 rounded-full">Otomasi Bisnis (Auto-PO)</span>
                    <h2 class="text-base font-extrabold mt-0.5">Daftar Belanja Kulakan Otomatis</h2>
                </div>
            </div>
            <div class="bg-black/15 backdrop-blur-md px-4 py-2.5 rounded-2xl">
                <p class="text-[10px] font-medium opacity-90">Estimasi Modal Kulakan</p>
                <p class="text-base font-extrabold">Rp {{ number_format($autoPo['total_estimated_cost'], 0, ',', '.') }}</p>
            </div>
        </div>

        @if($autoPo['items']->isEmpty())
            <div class="p-4 rounded-2xl bg-white/15 text-xs font-semibold">
                Semua stok barang aman! Belum ada barang yang menyentuh batas minimum.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                @foreach($autoPo['items'] as $po)
                <div class="p-3.5 rounded-2xl bg-white text-slate-800 flex items-center justify-between gap-3 shadow-sm">
                    <div>
                        <span class="text-[10px] font-extrabold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md">Sisa {{ $po->stock }} {{ $po->unit }} (Min: {{ $po->min_stock }})</span>
                        <h3 class="text-xs font-extrabold text-slate-900 mt-1">{{ $po->name }}</h3>
                        <p class="text-[11px] text-slate-500">Saran kulak: <strong class="text-slate-800">+{{ $po->recommended_qty }} {{ $po->unit }}</strong> &bull; Modal Rp {{ number_format($po->estimated_cost, 0, ',', '.') }}</p>
                    </div>
                    <form action="{{ route('barang.restock', $po->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="add_stock" value="{{ $po->recommended_qty }}">
                        <button type="submit" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-bold shadow-md shadow-emerald-600/20 transition-all active:scale-95 whitespace-nowrap">
                            + Kulak {{ $po->recommended_qty }}
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Header Daftar Stok & Tombol Tambah Barang -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Semua Stok Barang ({{ $products->count() }})</h2>
            <p class="text-xs text-slate-500">Kelola harga modal, harga jual, dan tambah stok masuk</p>
        </div>
        <button onclick="document.getElementById('addProductModal').classList.remove('hidden')"
            class="px-4 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center gap-2 shadow-lg shadow-slate-900/20 transition-all active:scale-95">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Barang Baru</span>
        </button>
    </div>

    <!-- Grid Kartu Barang -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
        @foreach($products as $product)
        <div class="p-4 rounded-3xl bg-white border {{ $product->isLowStock() ? 'border-rose-300 bg-rose-50/20' : 'border-slate-200/80' }} shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div class="flex items-center gap-1.5 mb-1">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg bg-slate-100 text-slate-600">{{ $product->category }}</span>
                        @if($product->isLowStock())
                            <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-lg bg-rose-100 text-rose-700 animate-pulse">Stok Menipis</span>
                        @endif
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900">{{ $product->name }}</h3>
                </div>
                <div class="text-right">
                    <span class="text-lg font-extrabold {{ $product->isLowStock() ? 'text-rose-600' : 'text-emerald-600' }}">{{ $product->stock }}</span>
                    <span class="text-[11px] font-semibold text-slate-400 block">{{ $product->unit }}</span>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 p-2.5 rounded-2xl bg-slate-50 text-[11px]">
                <div>
                    <span class="text-slate-400 block">Modal</span>
                    <span class="font-bold text-slate-700">Rp {{ number_format($product->cost_price, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Harga Jual</span>
                    <span class="font-bold text-slate-900">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Untung/Unit</span>
                    <span class="font-extrabold text-emerald-600">+Rp {{ number_format($product->profit_margin, 0, ',', '.') }}</span>
                </div>
            </div>

            <form action="{{ route('barang.restock', $product->id) }}" method="POST" class="flex items-center gap-2">
                @csrf
                <input type="number" name="add_stock" min="1" value="5" required
                    class="w-20 px-3 py-2 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold text-center focus:bg-white focus:border-emerald-500 outline-none">
                <button type="submit" class="flex-1 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-bold transition-all">
                    + Tambah Stok Masuk
                </button>
            </form>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Tambah Barang Baru -->
<div id="addProductModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl animate-slide-up">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-extrabold text-slate-900">Tambah Barang Warung Baru</h3>
            <button onclick="document.getElementById('addProductModal').classList.add('hidden')" class="p-1.5 rounded-xl bg-slate-100 text-slate-500 hover:text-slate-800">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('barang.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-700 block mb-1">Nama Barang</label>
                <input type="text" name="name" placeholder="Contoh: Kecap Manis Bango 220ml" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-medium outline-none focus:bg-white focus:border-emerald-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Kategori</label>
                    <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold outline-none">
                        <option value="Sembako">Sembako</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Sabun">Sabun</option>
                        <option value="Jajanan">Jajanan</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Satuan</label>
                    <input type="text" name="unit" value="pcs" placeholder="pcs / kg / renteng" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-medium outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Harga Modal (Rp)</label>
                    <input type="number" name="cost_price" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold outline-none">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Harga Jual (Rp)</label>
                    <input type="number" name="selling_price" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Stok Awal</label>
                    <input type="number" name="stock" value="10" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold outline-none">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Batas Minimum (Auto-PO)</label>
                    <input type="number" name="min_stock" value="5" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold outline-none">
                </div>
            </div>
            <button type="submit" class="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm shadow-lg shadow-emerald-600/25 mt-2">
                Simpan Barang
            </button>
        </form>
    </div>
</div>
@endsection