<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tool extends Model
{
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

    /**
     * Get the category for this tool.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
