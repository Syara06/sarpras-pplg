<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tool extends Model
{
    protected $table = 'tools';
    protected $fillable = [
        'code',
        'name',
        'image',
        'category_id',
        'stock',
        'stok_baik',
        'stok_diperbaiki',
        'stok_rusak',
        'condition',
        'description',
    ];

    protected $casts = [
        'stock' => 'integer',
    ];

    protected static function booted()
    {
        static::saving(function (Tool $tool) {
            $tool->stock = $tool->stok_baik + $tool->stok_diperbaiki + $tool->stok_rusak;
        });
    }

    // Accessor untuk kompatibilitas dengan view yang pakai nama_alat
    public function getNamaAlatAttribute()
    {
        return $this->name;
    }

    public function getStatusKetersediaanAttribute()
    {
        if ($this->stok_baik > 0) {
            return 'tersedia';
        }
        return 'dipinjam';
    }

    /**
     * Get the category for this tool.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Cek apakah stok baik mencukupi
    public function checkStock($qty)
    {
        return $this->stok_baik >= $qty;
    }

    // Kurangi stok baik (saat peminjaman disetujui)
    public function decrementStock($qty)
    {
        if (!$this->checkStock($qty)) {
            throw new \Exception("Stok tidak mencukupi");
        }
        $this->stok_baik -= $qty;
        $this->save();
    }

    // Tambah stok baik (saat pengembalian disetujui)
    public function incrementStock($qty)
    {
        $this->stok_baik += $qty;
        $this->save();
    }

    // Untuk keperluan admin: pindah antar status (baik -> perbaikan, dll)
    public function moveToRepair($qty)
    {
        if ($this->stok_baik < $qty) {
            throw new \Exception("Stok baik tidak cukup untuk dipindah ke perbaikan");
        }
        $this->stok_baik -= $qty;
        $this->stok_diperbaiki += $qty;
        $this->save();
    }

    public function moveToRusak($qty)
    {
        if ($this->stok_baik < $qty) {
            throw new \Exception("Stok baik tidak cukup untuk dipindah ke rusak");
        }
        $this->stok_baik -= $qty;
        $this->stok_rusak += $qty;
        $this->save();
    }

    public function getTotalStockAttribute()
    {
        return $this->stok_baik + $this->stok_diperbaiki + $this->stok_rusak;
    }
}
