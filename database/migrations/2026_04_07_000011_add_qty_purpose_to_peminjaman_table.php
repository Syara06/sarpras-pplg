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
        Schema::table('peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjaman', 'qty')) {
                $table->integer('qty')->default(1)->after('id_alat');
            }
            if (!Schema::hasColumn('peminjaman', 'purpose')) {
                $table->text('purpose')->nullable()->after('qty');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (Schema::hasColumn('peminjaman', 'qty')) {
                $table->dropColumn('qty');
            }
            if (Schema::hasColumn('peminjaman', 'purpose')) {
                $table->dropColumn('purpose');
            }
        });
    }
};
