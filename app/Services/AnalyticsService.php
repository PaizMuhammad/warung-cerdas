<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * 1. Auto-PO: Mengambil barang dengan stok <= min_stock & hitung estimasi modal kulakan
     */
    public function getAutoPoList(): array
    {
        $lowStockProducts = Product::where('user_id', Auth::id())
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->get()
            ->map(function ($product) {
                $recommendedOrder = max(($product->min_stock * 2) - $product->stock, 5);
                $product->recommended_qty = $recommendedOrder;
                $product->estimated_cost = $recommendedOrder * $product->cost_price;
                return $product;
            });

        return [
            'items' => $lowStockProducts,
            'total_estimated_cost' => $lowStockProducts->sum('estimated_cost'),
        ];
    }

    /**
     * 2. Big Data (Moving Average): Prediksi permintaan barang minggu depan
     */
    public function getDemandForecast(): array
    {
        $topItems = TransactionItem::whereHas('transaction', fn ($q) => $q->where('user_id', Auth::id()))
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return $topItems->map(function ($item) {
            // Simulasi proyeksi mingguan + buffer 20%
            $predicted = (int) ceil($item->total_sold * 1.2);
            $currentStock = $item->product->stock ?? 0;
            return [
                'name' => $item->product->name ?? 'Barang Dihapus',
                'unit' => $item->product->unit ?? 'pcs',
                'sold_last_period' => (int) $item->total_sold,
                'predicted_next_week' => $predicted,
                'current_stock' => $currentStock,
                'is_safe' => $currentStock >= $predicted,
            ];
        })->toArray();
    }

    /**
     * 3. Social Network Analysis (SNA / Market Basket): Pasangan produk yang sering dibeli bersamaan
     */
    public function getProductAssociations(): array
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with('items.product')
            ->get();
        $pairCounts = [];
        $totalTrx = $transactions->count();

        if ($totalTrx === 0) {
            return [];
        }

        foreach ($transactions as $trx) {
            $products = $trx->items->pluck('product')->filter()->unique('id')->values();
            $count = $products->count();

            for ($i = 0; $i < $count; $i++) {
                for ($j = $i + 1; $j < $count; $j++) {
                    $pair = [$products[$i]->name, $products[$j]->name];
                    sort($pair);
                    $key = implode(' + ', $pair);
                    $pairCounts[$key] = ($pairCounts[$key] ?? 0) + 1;
                }
            }
        }

        arsort($pairCounts);
        $recommendations = [];

        foreach (array_slice($pairCounts, 0, 3, true) as $pairName => $freq) {
            $confidence = min(95, (int) round(($freq / $totalTrx) * 100));
            $items = explode(' + ', $pairName);
            $recommendations[] = [
                'pair' => $pairName,
                'item_a' => $items[0],
                'item_b' => $items[1] ?? '',
                'frequency' => $freq,
                'confidence' => $confidence,
                'action_tip' => "Dekatkan rak {$items[0]} & {$items[1]}, atau tawarkan sebagai Paket Hemat!",
            ];
        }

        return $recommendations;
    }
}