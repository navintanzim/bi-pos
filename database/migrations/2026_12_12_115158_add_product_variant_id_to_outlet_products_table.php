
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('outlet_products', function (Blueprint $table) {
            $table->foreignId('product_variant_id')
                ->nullable()
                ->after('product_id')
                ->constrained('product_variants')
                ->cascadeOnDelete();
        });

        // Create a default variant for every existing product.
        $products = DB::table('products')->get();

        foreach ($products as $product) {
            $variantId = DB::table('product_variants')->insertGetId([
                'business_id' => $product->business_id,
                'product_id' => $product->id,
                'name' => 'Default',
                'sku' => $product->sku,
                'barcode' => $product->barcode,
                'purchase_cost' => 0,
                'attributes' => null,
                'is_default' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('outlet_products')
                ->where('product_id', $product->id)
                ->update(['product_variant_id' => $variantId]);
        }

        Schema::table('outlet_products', function (Blueprint $table) {
            $table->unique(
                ['outlet_id', 'product_variant_id'],
                'outlet_products_outlet_variant_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('outlet_products', function (Blueprint $table) {
            $table->dropUnique('outlet_products_outlet_variant_unique');
            $table->dropForeign(['product_variant_id']);
            $table->dropColumn('product_variant_id');
        });
    }
};