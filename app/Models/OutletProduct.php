<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OutletProduct extends Model
{
    protected $fillable = [
        'product_variant_id',
        'outlet_id',
        'is_available',
        'selling_price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'selling_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }
}