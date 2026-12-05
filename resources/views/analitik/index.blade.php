@extends('layouts.app')
@section('title', 'Analitik Cerdas — Warung Cerdas')

@section('content')
<div class="space-y-6">

    <!-- Header Banner Analitik -->
    <div class="p-5 rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white shadow-xl">
        <div class="flex items-center gap-3">
            <div class="h-11 w-11 rounded-2xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-300">
                <i data-lucide="brain-circuit" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-300">Big Data & Social Network Analysis</span>
                <h2 class="text-base font-extrabold">Asisten Cerdas Strategi Warung</h2>
            </div>
        </div>
        <p class="text-xs text-slate-300 mt-2.5 leading-relaxed">
            Sistem memprediksi kebutuhan stok minggu depan berdasarkan riwayat penjualan dan memetakan pola barang yang sering dibeli bersamaan oleh tetangga.
        </p>
    </div>

    <!-- Section 1: Big Data Demand Forecasting -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-emerald-600"></i>
                    Prediksi Permintaan Minggu Depan (Big Data)
                </h3>
                <p class="text-[11px] text-slate-500">Perbandingan proyeksi laku vs stok tersedia di rak saat ini</p>
            </div>
        </div>

        <div class="h-60 w-full">
            <canvas id="forecastChart"></canvas>
        </div>

        <div class="space-y-2 pt-2">
            @foreach($forecast as $item)
            <div class="p-3 rounded-2xl bg-slate-50 flex items-center justify-between text-xs">
                <div>
                    <p class="font-bold text-slate-800">{{ $item['name'] }}</p>
                    <p class="text-[11px] text-slate-500">Terjual: {{ $item['sold_last_period'] }} {{ $item['unit'] }} &rarr; Prediksi: <strong class="text-indigo-600">{{ $item['predicted_next_week'] }} {{ $item['unit'] }}</strong></p>
                </div>
                @if($item['is_safe'])
                    <span class="px-2.5 py-1 rounded-xl bg-emerald-100 text-emerald-700 text-[10px] font-extrabold">Stok Aman ({{ $item['current_stock'] }})</span>
                @else
                    <span class="px-2.5 py-1 rounded-xl bg-rose-100 text-rose-700 text-[10px] font-extrabold">Perlu Tambah (Sisa {{ $item['current_stock'] }})</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    <!-- Section 2: Social Network Analysis (Market Basket / Bundling) -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-4">
        <div>
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="network" class="w-4 h-4 text-indigo-600"></i>
                Pola Belanja & Rekomendasi Paket (SNA)
            </h3>
            <p class="text-[11px] text-slate-500">Barang yang paling sering dibeli dalam satu keranjang transaksi</p>
        </div>

        @if(empty($associations))
            <p class="text-xs text-slate-400 text-center py-4">Belum cukup data transaksi untuk memetakan pasangan barang.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($associations as $assoc)
                <div class="p-4 rounded-2xl bg-gradient-to-br from-indigo-50/80 to-purple-50/60 border border-indigo-100 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-indigo-600 text-white">Keterkaitan {{ $assoc['confidence'] }}%</span>
                        <span class="text-[11px] font-bold text-indigo-700">{{ $assoc['frequency'] }}x dibeli bareng</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs font-extrabold text-slate-900 pt-1">
                        <span class="px-2.5 py-1 rounded-xl bg-white shadow-sm border border-indigo-100">{{ $assoc['item_a'] }}</span>
                        <i data-lucide="link" class="w-3.5 h-3.5 text-indigo-500 shrink-0"></i>
                        <span class="px-2.5 py-1 rounded-xl bg-white shadow-sm border border-indigo-100">{{ $assoc['item_b'] }}</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-relaxed pt-1">
                        💡 <strong>Saran Tata Letak & Promo:</strong> {{ $assoc['action_tip'] }}
                    </p>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const forecastData = @json($forecast);
    const ctx = document.getElementById('forecastChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: forecastData.map(i => i.name.length > 15 ? i.name.substring(0, 15) + '...' : i.name),
            datasets: [
                {
                    label: 'Prediksi Permintaan',
                    data: forecastData.map(i => i.predicted_next_week),
                    backgroundColor: '#4f46e5',
                    borderRadius: 8,
                },
                {
                    label: 'Stok Saat Ini',
                    data: forecastData.map(i => i.current_stock),
                    backgroundColor: '#10b981',
                    borderRadius: 8,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11, family: 'Plus Jakarta Sans' } } }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false }, ticks: { font: { size: 10 } } }
            }
        }
    });
</script>
@endpush