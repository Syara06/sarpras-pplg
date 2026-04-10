<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolStockLog extends Model
{
    protected $table = 'tool_stock_logs';
    
    protected $fillable = [
        'id_alat',
        'nama_alat_manual',
        'tipe_transaksi',
        'kondisi',
        'qty',
        'keterangan',
        'tanggal_transaksi',
        'id_petugas',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
    ];

    public function tool()
    {
        return $this->belongsTo(Tool::class, 'id_alat', 'id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id');
    }

    // Accessor untuk label tipe transaksi
    public function getTipeTransaksiLabelAttribute()
    {
        return match($this->tipe_transaksi) {
            'masuk' => '📥 Barang Masuk',
            'keluar' => '📤 Barang Keluar',
            'rusak' => '🔧 Maintenance/Rusak',
            default => $this->tipe_transaksi,
        };
    }

    // Accessor untuk label kondisi
    public function getKondisiLabelAttribute()
    {
        return match($this->kondisi) {
            'baik' => '✅ Baik',
            'rusak_ringan' => '⚠️ Rusak Ringan',
            'rusak_berat' => '❌ Rusak Berat',
            'hilang' => '🔴 Hilang',
            'maintenance' => '🔧 Maintenance',
            default => $this->kondisi,
        };
    }

    // Accessor untuk nama alat (prioritas manual, kalau gak ada referensi dari database)
    public function getNamaAlatDisplayAttribute()
    {
        return $this->nama_alat_manual ?? ($this->tool->nama_alat ?? 'N/A');
    }
}
