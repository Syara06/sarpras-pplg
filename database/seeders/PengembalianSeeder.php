<?php

namespace Database\Seeders;

use App\Models\Pengembalian;
use Illuminate\Database\Seeder;

class PengembalianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pengembalian::create([
            'id_peminjaman' => 1,
            'id_user' => 1,
            'tgl_kembali_aktual' => '2025-02-08',
            'kondisi_alat' => 'baik',
            'denda' => 0,
            'catatan' => 'Alat dikembalikan dalam kondisi baik',
        ]);

        Pengembalian::create([
            'id_peminjaman' => 2,
            'id_user' => 2,
            'tgl_kembali_aktual' => '2025-02-15',
            'kondisi_alat' => 'rusak_ringan',
            'denda' => 50000,
            'catatan' => 'Ada sedikit goresan pada lensa',
        ]);
    }
}
