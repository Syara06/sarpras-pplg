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
        // Add 'hilang' option to kondisi_alat enum
        if (Schema::hasTable('pengembalian')) {
            DB::statement("ALTER TABLE pengembalian MODIFY kondisi_alat ENUM('baik', 'rusak_ringan', 'rusak_berat', 'hilang') DEFAULT 'baik'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'hilang' option from kondisi_alat enum (revert to old enum)
        if (Schema::hasTable('pengembalian')) {
            DB::statement("ALTER TABLE pengembalian MODIFY kondisi_alat ENUM('baik', 'rusak_ringan', 'rusak_berat') DEFAULT 'baik'");
        }
    }
};
