<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';
    protected $fillable = ['id_peminjaman', 'id_user', 'tgl_kembali_aktual', 'kondisi_alat', 'denda', 'catatan', 'status_pengembalian', 'metode_pembayaran', 'bukti_pembayaran', 'qris_barcode', 'status_pembayaran'];
    protected $casts = [
        'tgl_kembali_aktual' => 'date',
        'denda' => 'decimal:2',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
