<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Inisialisasi kolom stok terpisah dari kolom stock yang ada
        // Asumsikan semua stok existing adalah stok_baik
        DB::statement('UPDATE tools SET stok_baik = stock WHERE stok_baik = 0 OR stok_baik IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu rollback karena ini hanya inisialisasi data
    }
};
