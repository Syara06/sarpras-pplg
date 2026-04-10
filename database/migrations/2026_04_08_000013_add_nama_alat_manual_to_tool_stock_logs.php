<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tool_stock_logs', function (Blueprint $table) {
            $table->string('nama_alat_manual')->nullable()->after('id_alat')->comment('Nama alat manual jika tidak ada di sistem');
            $table->index('id_petugas');
            $table->index('tanggal_transaksi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tool_stock_logs', function (Blueprint $table) {
            $table->dropColumn('nama_alat_manual');
            $table->dropIndex(['id_petugas']);
            $table->dropIndex(['tanggal_transaksi']);
        });
    }
};
