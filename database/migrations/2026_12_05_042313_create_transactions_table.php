<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            $table->unsignedInteger('total_amount');        // Total Uang Masuk (Omzet)
            $table->unsignedInteger('total_cost');          // Total Harga Modal Terpakai
            $table->integer('gross_profit');                // Laba Kotor (Omzet - Modal)
            $table->unsignedInteger('cash_received');       // Uang Tunai Diterima
            $table->unsignedInteger('change_amount');       // Uang Kembalian
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};