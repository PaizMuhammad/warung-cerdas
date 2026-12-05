@extends('layouts.app')
@section('title', 'Kasir POS — Warung Cerdas')

@section('content')
<div class="space-y-5">

    <!-- Top Summary Banner -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        <div class="p-4 rounded-3xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white shadow-lg shadow-emerald-600/20">
            <div class="flex items-center justify-between opacity-80 mb-1">
                <span class="text-[11px] font-semibold">Omzet Hari Ini</span>
                <i data-lucide="banknote" class="w-4 h-4"></i>
            </div>
            <p class="text-lg md:text-xl font-extrabold tracking-tight">Rp {{ number_format($todayOmzet, 0, ',', '.') }}</p>
        </div>

        <div class="p-4 rounded-3xl bg-white border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-1">
                <span class="text-[11px] font-semibold text-slate-500">Laba Kotor</span>
                <i data-lucide="trending-up" class="w-4 h-4 text-emerald-500"></i>
            </div>
            <p class="text-lg md:text-xl font-extrabold text-slate-900">Rp {{ number_format($todayProfit, 0, ',', '.') }}</p>
        </div>

        <a href="{{ route('barang.index') }}" class="col-span-2 md:col-span-1 p-4 rounded-3xl bg-amber-50/90 border border-amber-200/80 hover:bg-amber-100/70 transition-all flex md:block items-center justify-between">
            <div class="flex items-center justify-between text-amber-700 md:mb-1">
                <span class="text-[11px] font-bold">Peringatan Auto-PO</span>
                <i data-lucide="bell-ring" class="w-4 h-4 hidden md:inline"></i>
            </div>
            <p class="text-sm md:text-lg font-extrabold text-amber-900">{{ $lowStockCount }} Barang Kritis <span class="text-xs font-semibold underline ml-1">Cek &rarr;</span></p>
        </a>
    </div>

    <!-- Main POS Grid (Kiri: Daftar Barang, Kanan/Bawah: Keranjang Belanja) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- Katalog Produk -->
        <div class="lg:col-span-7 space-y-3">
            <div class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                    <input type="text" id="searchInput" placeholder="Cari beras, minyak, kopi..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-xs font-medium focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none">
                </div>
                <div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-1">
                    <button type="button" onclick="filterCategory('ALL')" class="cat-btn active px-3.5 py-2 rounded-2xl text-xs font-bold bg-slate-900 text-white transition-all">Semua</button>
                    <button type="button" onclick="filterCategory('Sembako')" class="cat-btn px-3.5 py-2 rounded-2xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 transition-all">Sembako</button>
                    <button type="button" onclick="filterCategory('Minuman')" class="cat-btn px-3.5 py-2 rounded-2xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 transition-all">Minuman</button>
                    <button type="button" onclick="filterCategory('Sabun')" class="cat-btn px-3.5 py-2 rounded-2xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 transition-all">Sabun</button>
                </div>
            </div>

            <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($products as $product)
                <div class="product-card group bg-white rounded-3xl p-3.5 border border-slate-200/80 hover:border-emerald-400 hover:shadow-lg hover:shadow-emerald-500/10 transition-all flex flex-col justify-between {{ $product->stock <= 0 ? 'opacity-50 pointer-events-none' : 'cursor-pointer active:scale-95' }}"
                     data-name="{{ strtolower($product->name) }}"
                     data-category="{{ $product->category }}"
                     onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->selling_price }}, {{ $product->stock }})">
                    <div>
                        <div class="flex items-center justify-between gap-1 mb-2">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg bg-slate-100 text-slate-600">{{ $product->category }}</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg {{ $product->isLowStock() ? 'bg-rose-100 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">
                                Stok: {{ $product->stock }}
                            </span>
                        </div>
                        <h3 class="text-xs font-bold text-slate-800 line-clamp-2 group-hover:text-emerald-700 transition-colors">{{ $product->name }}</h3>
                    </div>
                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-extrabold text-emerald-600">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                            <p class="text-[10px] text-slate-400">per {{ $product->unit }}</p>
                        </div>
                        <div class="h-7 w-7 rounded-xl bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center transition-colors">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Keranjang & Pembayaran Tunai -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-5 border border-slate-200/80 shadow-lg shadow-slate-200/40 sticky top-20">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i data-lucide="shopping-bag" class="w-4 h-4 text-emerald-600"></i>
                    <h2 class="text-sm font-extrabold text-slate-900">Keranjang Belanja</h2>
                </div>
                <button type="button" onclick="clearCart()" class="text-[11px] font-bold text-rose-500 hover:underline">Kosongkan</button>
            </div>

            <div id="cartItems" class="my-4 space-y-2.5 max-h-60 overflow-y-auto pr-1">
                <div class="text-center py-8 text-slate-400 text-xs">
                    Klik produk di samping untuk menambahkan ke keranjang
                </div>
            </div>

            <div class="pt-3 border-t border-dashed border-slate-200 space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold text-slate-500">Total Tagihan</span>
                    <span id="cartTotalDisplay" class="text-lg font-extrabold text-slate-900">Rp 0</span>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Uang Tunai Diterima (Rp)</label>
                    <input type="number" id="cashInput" oninput="calculateChange()" placeholder="Masukkan nominal tunai..."
                        class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-100 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-emerald-500 outline-none">
                    <div class="flex gap-1.5 mt-2">
                        <button type="button" onclick="setExactCash()" class="px-2.5 py-1 rounded-xl bg-emerald-50 text-emerald-700 text-[11px] font-bold hover:bg-emerald-100">Uang Pas</button>
                        <button type="button" onclick="addQuickCash(20000)" class="px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 text-[11px] font-bold hover:bg-slate-200">20rb</button>
                        <button type="button" onclick="addQuickCash(50000)" class="px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 text-[11px] font-bold hover:bg-slate-200">50rb</button>
                        <button type="button" onclick="addQuickCash(100000)" class="px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 text-[11px] font-bold hover:bg-slate-200">100rb</button>
                    </div>
                </div>

                <div class="p-3 rounded-2xl bg-slate-50 flex justify-between items-center">
                    <span class="text-xs font-bold text-slate-600">Kembalian</span>
                    <span id="changeDisplay" class="text-sm font-extrabold text-emerald-600">Rp 0</span>
                </div>

                <button type="button" id="payBtn" onclick="processCheckout()"
                    class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-sm shadow-lg shadow-emerald-600/25 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Selesaikan Transaksi Tunai</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Struk Berhasil -->
<div id="receiptModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl animate-slide-up">
        <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="check" class="w-7 h-7"></i>
        </div>
        <h3 class="text-lg font-extrabold text-slate-900">Pembayaran Berhasil!</h3>
        <p id="receiptCode" class="text-xs font-semibold text-slate-400 mt-0.5">INV-000</p>

        <div class="my-4 p-4 rounded-2xl bg-slate-50 space-y-2 text-xs">
            <div class="flex justify-between">
                <span class="text-slate-500">Total Belanja</span>
                <span id="receiptTotal" class="font-bold text-slate-800">Rp 0</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Tunai Diterima</span>
                <span id="receiptCash" class="font-bold text-slate-800">Rp 0</span>
            </div>
            <div class="flex justify-between pt-2 border-t border-slate-200 text-sm">
                <span class="font-bold text-slate-700">Kembalian</span>
                <span id="receiptChange" class="font-extrabold text-emerald-600">Rp 0</span>
            </div>
        </div>

        <button onclick="window.location.reload()" class="w-full py-3 rounded-2xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition-all">
            Transaksi Baru
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cart = [];
    let currentTotal = 0;
    const formatRp = (num) => 'Rp ' + Number(num).toLocaleString('id-ID');

    function addToCart(id, name, price, maxStock) {
        const existing = cart.find(i => i.id === id);
        if (existing) {
            if (existing.qty >= maxStock) {
                alert('Stok maksimal tercapai (' + maxStock + ')');
                return;
            }
            existing.qty++;
        } else {
            cart.push({ id, name, price, qty: 1, maxStock });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const idx = cart.findIndex(i => i.id === id);
        if (idx === -1) return;
        const item = cart[idx];
        if (item.qty + delta <= 0) {
            cart.splice(idx, 1);
        } else if (item.qty + delta <= item.maxStock) {
            item.qty += delta;
        }
        renderCart();
    }

    function clearCart() {
        cart = [];
        document.getElementById('cashInput').value = '';
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cartItems');
        currentTotal = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
        document.getElementById('cartTotalDisplay').innerText = formatRp(currentTotal);

        if (cart.length === 0) {
            container.innerHTML = `<div class="text-center py-8 text-slate-400 text-xs">Klik produk di samping untuk menambahkan ke keranjang</div>`;
            calculateChange();
            return;
        }

        container.innerHTML = cart.map(item => `
            <div class="flex items-center justify-between p-2.5 rounded-2xl bg-slate-50 border border-slate-100">
                <div class="pr-2">
                    <p class="text-xs font-bold text-slate-800 leading-tight">${item.name}</p>
                    <p class="text-[11px] font-semibold text-emerald-600 mt-0.5">${formatRp(item.price * item.qty)}</p>
                </div>
                <div class="flex items-center gap-1.5 bg-white px-2 py-1 rounded-xl border border-slate-200">
                    <button type="button" onclick="updateQty(${item.id}, -1)" class="w-5 h-5 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs hover:bg-rose-100 hover:text-rose-600">-</button>
                    <span class="text-xs font-extrabold w-5 text-center">${item.qty}</span>
                    <button type="button" onclick="updateQty(${item.id}, 1)" class="w-5 h-5 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs hover:bg-emerald-100 hover:text-emerald-600">+</button>
                </div>
            </div>
        `).join('');
        calculateChange();
    }

    function setExactCash() {
        document.getElementById('cashInput').value = currentTotal;
        calculateChange();
    }

    function addQuickCash(amount) {
        document.getElementById('cashInput').value = amount;
        calculateChange();
    }

    function calculateChange() {
        const cash = parseInt(document.getElementById('cashInput').value || 0);
        const change = cash - currentTotal;
        const el = document.getElementById('changeDisplay');
        if (cash === 0) {
            el.innerText = 'Rp 0';
            el.className = 'text-sm font-extrabold text-slate-400';
        } else if (change < 0) {
            el.innerText = 'Kurang ' + formatRp(Math.abs(change));
            el.className = 'text-sm font-extrabold text-rose-600';
        } else {
            el.innerText = formatRp(change);
            el.className = 'text-sm font-extrabold text-emerald-600';
        }
    }

    async function processCheckout() {
        if (cart.length === 0) return alert('Keranjang belanja masih kosong!');
        const cash = parseInt(document.getElementById('cashInput').value || 0);
        if (cash < currentTotal) return alert('Uang tunai kurang dari total tagihan!');

        const btn = document.getElementById('payBtn');
        btn.disabled = true;
        btn.innerText = 'Memproses...';

        try {
            const res = await fetch('{{ route("kasir.checkout") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ items: cart, cash_received: cash })
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                alert(data.message || 'Terjadi kesalahan');
                btn.disabled = false;
                btn.innerText = 'Selesaikan Transaksi Tunai';
                return;
            }

            document.getElementById('receiptCode').innerText = data.invoice_code;
            document.getElementById('receiptTotal').innerText = formatRp(data.total_amount);
            document.getElementById('receiptCash').innerText = formatRp(data.cash_received);
            document.getElementById('receiptChange').innerText = formatRp(data.change_amount);
            document.getElementById('receiptModal').classList.remove('hidden');
        } catch (e) {
            alert('Gagal terhubung ke server.');
            btn.disabled = false;
            btn.innerText = 'Selesaikan Transaksi Tunai';
        }
    }

    // Search & Category Filter
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const keyword = e.target.value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(card => {
            card.style.display = card.dataset.name.includes(keyword) ? 'flex' : 'none';
        });
    });

    function filterCategory(cat) {
        document.querySelectorAll('.cat-btn').forEach(b => {
            b.className = 'cat-btn px-3.5 py-2 rounded-2xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 transition-all';
        });
        event.target.className = 'cat-btn active px-3.5 py-2 rounded-2xl text-xs font-bold bg-slate-900 text-white transition-all';

        document.querySelectorAll('.product-card').forEach(card => {
            card.style.display = (cat === 'ALL' || card.dataset.category === cat) ? 'flex' : 'none';
        });
    }
</script>
@endpush