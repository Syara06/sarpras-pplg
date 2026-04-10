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
        // Update existing data first
        DB::table('peminjaman')
            ->where('status_peminjaman', 'pending')
            ->update(['status_peminjaman' => 'belum_disetujui']);
        
        DB::table('peminjaman')
            ->where('status_peminjaman', 'active')
            ->update(['status_peminjaman' => 'disetujui']);
        
        // Now modify the column type
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->enum('status_peminjaman', ['belum_disetujui', 'disetujui', 'overdue', 'returned'])
                  ->default('belum_disetujui')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore old data format
        DB::table('peminjaman')
            ->where('status_peminjaman', 'belum_disetujui')
            ->update(['status_peminjaman' => 'pending']);
        
        DB::table('peminjaman')
            ->where('status_peminjaman', 'disetujui')
            ->update(['status_peminjaman' => 'active']);
        
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->enum('status_peminjaman', ['pending', 'active', 'overdue', 'returned'])
                  ->default('pending')
                  ->change();
        });
    }
};
