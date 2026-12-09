<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = [
        'quantity',
        'reorder_level',
        'track_stock',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'reorder_level' => 'decimal:3',
            'track_stock' => 'boolean',
        ];
    }

    public function outletProduct(): BelongsTo
    {
        return $this->belongsTo(OutletProduct::class);
    }
}
