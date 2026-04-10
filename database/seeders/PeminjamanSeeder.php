<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Peminjaman::create([
            'id_user' => 1,
            'id_alat' => 1,
            'tgl_pinjam' => '2025-02-01',
            'tgl_kembali_direncanakan' => '2025-02-08',
            'status_peminjaman' => 'disetujui',
        ]);

        Peminjaman::create([
            'id_user' => 2,
            'id_alat' => 2,
            'tgl_pinjam' => '2025-02-05',
            'tgl_kembali_direncanakan' => '2025-02-12',
            'status_peminjaman' => 'disetujui',
        ]);

        Peminjaman::create([
            'id_user' => 1,
            'id_alat' => 3,
            'tgl_pinjam' => '2025-01-25',
            'tgl_kembali_direncanakan' => '2025-02-01',
            'status_peminjaman' => 'belum_disetujui',
        ]);
    }
}
