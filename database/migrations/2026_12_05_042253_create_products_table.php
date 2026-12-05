<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->default('Sembako'); // Sembako, Minuman, Sabun, Jajanan
            $table->string('unit')->default('pcs');         // pcs, kg, liter, renteng, dus
            $table->unsignedInteger('cost_price');          // Harga Modal
            $table->unsignedInteger('selling_price');       // Harga Jual
            $table->integer('stock')->default(0);           // Jumlah Stok
            $table->integer('min_stock')->default(5);       // Batas Stok Minimum (Auto-PO)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};