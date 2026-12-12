<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    protected $fillable = [
        'business_id',
        'product_id',
        'name',
        'sku',
        'barcode',
        'purchase_cost',
        'attributes',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'purchase_cost' => 'decimal:2',
            'attributes' => 'array',
            'is_default' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function outletProducts(): HasMany
    {
        return $this->hasMany(OutletProduct::class);
    }
}