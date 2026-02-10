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
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Kode Alat (ALT001, ALT002, dst)
            $table->string('name'); // Nama Alat
            $table->string('category'); // Kategori
            $table->integer('stock')->default(0); // Stok
            $table->enum('condition', ['Baik', 'Rusak', 'Diperbaiki'])->default('Baik'); // Kondisi
            $table->text('description')->nullable(); // Deskripsi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};
