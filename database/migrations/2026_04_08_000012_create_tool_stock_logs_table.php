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
        Schema::create('tool_stock_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_alat')->constrained('tools', 'id')->onDelete('cascade');
            $table->enum('tipe_transaksi', ['masuk', 'keluar', 'rusak'])->comment('masuk: dari supplier, keluar: dipinjam, rusak: maintenance');
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang', 'maintenance'])->default('baik');
            $table->integer('qty')->default(1);
            $table->text('keterangan')->nullable();
            $table->date('tanggal_transaksi');
            $table->foreignId('id_petugas')->constrained('users', 'id')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tool_stock_logs');
    }
};
