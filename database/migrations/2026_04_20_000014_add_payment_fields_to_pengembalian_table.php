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
        Schema::table('pengembalian', function (Blueprint $table) {
            // Add payment method (Tunai/QRIS)
            $table->enum('metode_pembayaran', ['tunai', 'qris'])->nullable()->after('denda');
            
            // Add payment proof image
            $table->string('bukti_pembayaran')->nullable()->after('metode_pembayaran');
            
            // Add QRIS barcode image
            $table->string('qris_barcode')->nullable()->after('bukti_pembayaran');
            
            // Add payment status
            $table->enum('status_pembayaran', ['belum_dibayar', 'menunggu_verifikasi', 'terbayar'])->default('belum_dibayar')->after('status_pengembalian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->dropColumn(['metode_pembayaran', 'bukti_pembayaran', 'qris_barcode', 'status_pembayaran']);
        });
    }
};
