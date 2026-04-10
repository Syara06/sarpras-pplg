<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
    ];

    // Accessor untuk kompatibilitas dengan view yang pakai nama_kategori
    public function getNamaKategoriAttribute()
    {
        return $this->name;
    }

    /**
     * Get the tools for this category.
     */
    public function tools(): HasMany
    {
        return $this->hasMany(Tool::class);
    }
}
