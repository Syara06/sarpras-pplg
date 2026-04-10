<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPeminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    protected $fillable = ['id_user', 'id_alat', 'tgl_pinjam', 'tgl_kembali_direncanakan', 'status_peminjaman', 'qty', 'purpose'];

    // Relasi ke alat
    public function tool()
    {
        return $this->belongsTo(Tool::class, 'id_alat', 'id');
    }
}