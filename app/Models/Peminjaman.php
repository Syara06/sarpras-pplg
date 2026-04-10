<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    protected $fillable = ['id_user', 'id_alat', 'tgl_pinjam', 'tgl_kembali_direncanakan', 'status_peminjaman', 'qty', 'purpose'];
    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali_direncanakan' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function alat()
    {
        return $this->belongsTo(Tool::class, 'id_alat', 'id');
    }

    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class, 'id_peminjaman', 'id_peminjaman');
    }
}
