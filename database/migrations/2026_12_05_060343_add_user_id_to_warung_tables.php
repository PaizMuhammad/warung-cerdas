<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        Schema::table('operational_expenses', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        // Hubungkan semua data lama yang sudah ada ke akun pertama (pemilik@warung.id)
        $firstUserId = DB::table('users')->orderBy('id')->value('id');
        if ($firstUserId) {
            DB::table('products')->whereNull('user_id')->update(['user_id' => $firstUserId]);
            DB::table('transactions')->whereNull('user_id')->update(['user_id' => $firstUserId]);
            DB::table('operational_expenses')->whereNull('user_id')->update(['user_id' => $firstUserId]);
        }
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
        Schema::table('transactions', fn (Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
        Schema::table('operational_expenses', fn (Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
    }
};