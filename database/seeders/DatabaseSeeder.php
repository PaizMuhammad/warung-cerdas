<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\OperationalExpense;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pemilik Warung (Admin Tunggal)
        User::updateOrCreate(
            ['email' => 'pemilik@warung.id'],
            [
                'name' => 'Pemilik Warung Berkah',
                'password' => Hash::make('12345678'),
            ]
        );

        // 2. Data Awal Barang Warung Sembako (Sebagian sengaja dibuat stok kritis untuk demo Auto-PO)
        $products = [
            ['name' => 'Beras Premium 5kg', 'category' => 'Sembako', 'unit' => 'karung', 'cost_price' => 65000, 'selling_price' => 72000, 'stock' => 3, 'min_stock' => 5],
            ['name' => 'Minyak Goreng 1L', 'category' => 'Sembako', 'unit' => 'pouch', 'cost_price' => 15000, 'selling_price' => 17500, 'stock' => 4, 'min_stock' => 6],
            ['name' => 'Gula Pasir 1kg', 'category' => 'Sembako', 'unit' => 'bungkus', 'cost_price' => 15500, 'selling_price' => 18000, 'stock' => 12, 'min_stock' => 5],
            ['name' => 'Telur Ayam 1kg', 'category' => 'Sembako', 'unit' => 'kg', 'cost_price' => 25000, 'selling_price' => 28000, 'stock' => 2, 'min_stock' => 5],
            ['name' => 'Indomie Goreng', 'category' => 'Sembako', 'unit' => 'pcs', 'cost_price' => 2700, 'selling_price' => 3500, 'stock' => 35, 'min_stock' => 10],
            ['name' => 'Kopi Kapal Api Sachet', 'category' => 'Minuman', 'unit' => 'renteng', 'cost_price' => 12000, 'selling_price' => 15000, 'stock' => 8, 'min_stock' => 4],
            ['name' => 'Teh Celup Sariwangi', 'category' => 'Minuman', 'unit' => 'kotak', 'cost_price' => 5500, 'selling_price' => 7000, 'stock' => 10, 'min_stock' => 4],
            ['name' => 'Air Mineral Galon', 'category' => 'Minuman', 'unit' => 'galon', 'cost_price' => 16000, 'selling_price' => 20000, 'stock' => 2, 'min_stock' => 4],
            ['name' => 'Sabun Mandi Lifebuoy', 'category' => 'Sabun', 'unit' => 'pcs', 'cost_price' => 3800, 'selling_price' => 5000, 'stock' => 15, 'min_stock' => 5],
            ['name' => 'Detergen Rinso 700g', 'category' => 'Sabun', 'unit' => 'bungkus', 'cost_price' => 17000, 'selling_price' => 20000, 'stock' => 6, 'min_stock' => 3],
        ];

        foreach ($products as $item) {
            Product::create($item);
        }

        // 3. Simulasi Transaksi Historis (Untuk mengaktifkan grafik Big Data & pasangan SNA)
        $kopi = Product::where('name', 'Kopi Kapal Api Sachet')->first();
        $gula = Product::where('name', 'Gula Pasir 1kg')->first();
        $indomie = Product::where('name', 'Indomie Goreng')->first();
        $telur = Product::where('name', 'Telur Ayam 1kg')->first();

        for ($i = 1; $i <= 5; $i++) {
            $trx = Transaction::create([
                'invoice_code' => 'INV-2026120' . $i,
                'total_amount' => 33000,
                'total_cost' => 27500,
                'gross_profit' => 5500,
                'cash_received' => 50000,
                'change_amount' => 17000,
                'created_at' => now()->subDays($i),
            ]);

            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id' => $kopi->id,
                'quantity' => 1,
                'cost_price' => $kopi->cost_price,
                'selling_price' => $kopi->selling_price,
                'subtotal' => $kopi->selling_price,
            ]);

            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id' => $gula->id,
                'quantity' => 1,
                'cost_price' => $gula->cost_price,
                'selling_price' => $gula->selling_price,
                'subtotal' => $gula->selling_price,
            ]);
        }

        for ($i = 6; $i <= 9; $i++) {
            $trx = Transaction::create([
                'invoice_code' => 'INV-2026120' . $i,
                'total_amount' => 38500,
                'total_cost' => 33100,
                'gross_profit' => 5400,
                'cash_received' => 40000,
                'change_amount' => 1500,
                'created_at' => now()->subDays($i - 5),
            ]);

            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id' => $indomie->id,
                'quantity' => 3,
                'cost_price' => $indomie->cost_price,
                'selling_price' => $indomie->selling_price,
                'subtotal' => $indomie->selling_price * 3,
            ]);

            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id' => $telur->id,
                'quantity' => 1,
                'cost_price' => $telur->cost_price,
                'selling_price' => $telur->selling_price,
                'subtotal' => $telur->selling_price,
            ]);
        }

        // 4. Contoh Biaya Operasional Warung
        OperationalExpense::create([
            'title' => 'Plastik Kresek & Kertas Nota',
            'amount' => 12000,
            'expense_date' => now()->toDateString(),
        ]);
    }
}