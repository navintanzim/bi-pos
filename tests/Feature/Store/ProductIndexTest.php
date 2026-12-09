<?php

namespace Tests\Feature\Store;

use App\Livewire\Store\Product\ProductIndex;
use App\Models\Business;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_business_product_can_have_different_prices_and_stock_per_outlet(): void
    {
        $user = User::factory()->create();
        $business = Business::create([
            'name' => 'Tee Shop',
            'slug' => 'tee-shop',
        ]);
        $business->users()->attach($user->id, [
            'role' => 'owner',
            'is_active' => true,
        ]);
        session()->put('active_business_id', $business->id);

        $category = ProductCategory::create([
            'business_id' => $business->id,
            'name' => 'Clothing',
        ]);
        $dhaka = Outlet::create([
            'business_id' => $business->id,
            'name' => 'Dhaka',
        ]);
        $barisal = Outlet::create([
            'business_id' => $business->id,
            'name' => 'Barisal',
        ]);

        Livewire::actingAs($user)
            ->test(ProductIndex::class)
            ->set('name', 'T-shirt')
            ->set('sku', 'TSHIRT-01')
            ->set('barcode', '123456789')
            ->set('productCategoryId', (string) $category->id)
            ->set('type', 'physical')
            ->set("outletSettings.{$dhaka->id}", [
                'is_available' => true,
                'selling_price' => '500',
                'is_active' => true,
                'track_stock' => true,
                'quantity' => '20',
                'reorder_level' => '5',
            ])
            ->set("outletSettings.{$barisal->id}", [
                'is_available' => true,
                'selling_price' => '550',
                'is_active' => true,
                'track_stock' => true,
                'quantity' => '8',
                'reorder_level' => '2',
            ])
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::where('business_id', $business->id)
            ->where('sku', 'TSHIRT-01')
            ->firstOrFail();

        $this->assertSame($category->id, $product->product_category_id);
        $this->assertSame(2, $product->outletProducts()->count());
        $this->assertDatabaseHas('outlet_products', [
            'product_id' => $product->id,
            'outlet_id' => $dhaka->id,
            'selling_price' => 500,
            'is_available' => true,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('outlet_products', [
            'product_id' => $product->id,
            'outlet_id' => $barisal->id,
            'selling_price' => 550,
        ]);

        $this->assertDatabaseHas('inventories', [
            'outlet_product_id' => $product->outletProducts()
                ->where('outlet_id', $dhaka->id)
                ->value('id'),
            'quantity' => 20,
            'reorder_level' => 5,
            'track_stock' => true,
        ]);
        $this->assertDatabaseHas('inventories', [
            'outlet_product_id' => $product->outletProducts()
                ->where('outlet_id', $barisal->id)
                ->value('id'),
            'quantity' => 8,
            'reorder_level' => 2,
            'track_stock' => true,
        ]);
    }
}
