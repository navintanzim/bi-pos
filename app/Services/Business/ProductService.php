<?php

namespace App\Services\Business;

use App\Models\Business;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function getProducts(Business $business)
    {
        return $business->products()
            ->with([
                'category',
                'outletProducts.outlet',
                'outletProducts.inventory',
            ])
            ->orderBy('name')
            ->get();
    }

    public function createProduct(
        Business $business,
        array $data,
        array $outletSettings
    ): Product {
        return DB::transaction(function () use ($business, $data, $outletSettings) {
            $product = $business->products()->create($data);
            $this->saveOutletSettings($business, $product, $outletSettings);

            return $product;
        });
    }

    public function updateProduct(
        Business $business,
        Product $product,
        array $data,
        array $outletSettings
    ): Product {
        return DB::transaction(function () use ($business, $product, $data, $outletSettings) {
            $product = $business->products()
                ->whereKey($product->id)
                ->firstOrFail();

            $product->update($data);
            $this->saveOutletSettings($business, $product, $outletSettings);

            return $product->refresh();
        });
    }

    public function deleteProduct(Business $business, Product $product): void
    {
        $business->products()->whereKey($product->id)->firstOrFail()->delete();
    }

    private function saveOutletSettings(
        Business $business,
        Product $product,
        array $outletSettings
    ): void {
        foreach ($business->outlets as $outlet) {
            $settings = $outletSettings[$outlet->id] ?? [];
            $outletProduct = $product->outletProducts()->updateOrCreate(
                ['outlet_id' => $outlet->id],
                [
                    'is_available' => (bool) ($settings['is_available'] ?? false),
                    'selling_price' => ($settings['selling_price'] ?? '') !== ''
                        ? $settings['selling_price']
                        : null,
                    'is_active' => (bool) ($settings['is_active'] ?? false),
                ]
            );

            $isPhysical = $product->type === 'physical';
            $outletProduct->inventory()->updateOrCreate([], [
                'quantity' => $isPhysical ? ($settings['quantity'] ?? 0) : 0,
                'reorder_level' => $isPhysical ? ($settings['reorder_level'] ?? 0) : 0,
                'track_stock' => $isPhysical && (bool) ($settings['track_stock'] ?? false),
            ]);
        }
    }
}
