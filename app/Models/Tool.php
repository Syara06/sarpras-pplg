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
        'category_id',
        'stock',
        'condition',
        'description',
    ];

    protected $casts = [
        'stock' => 'integer',
    ];

    // Accessor untuk kompatibilitas dengan view yang pakai nama_alat
    public function getNamaAlatAttribute()
    {
        return $this->name;
    }

    public function getStatusKetersediaanAttribute()
    {
        if ($this->stock > 0) {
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
}
