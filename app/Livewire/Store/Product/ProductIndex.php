<?php

namespace App\Livewire\Store\Product;

use App\Models\Business;
use App\Models\Product;
use App\Services\Business\ActiveBusinessService;
use App\Services\Business\ProductService;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ProductIndex extends Component
{
    public bool $showForm = false;

    public ?int $editingProductId = null;

    public string $name = '';

    public string $sku = '';

    public string $barcode = '';

    public string $productCategoryId = '';

    public string $description = '';

    public string $type = 'physical';

    public array $outletSettings = [];

    protected function rules(): array
    {
        $business = $this->activeBusiness();
        $outletIds = $business->outlets()->pluck('id')->all();
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'sku')
                    ->where('business_id', $business->id)
                    ->ignore($this->editingProductId),
            ],
            'barcode' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'barcode')
                    ->where('business_id', $business->id)
                    ->ignore($this->editingProductId),
            ],
            'productCategoryId' => [
                'nullable',
                'integer',
                Rule::exists('product_categories', 'id')
                    ->where('business_id', $business->id),
            ],
            'description' => ['nullable', 'string'],
            'type' => ['required', Rule::in(['physical', 'service'])],
            'outletSettings' => [
                'array',
                function ($attribute, $value, $fail) use ($outletIds) {
                    if (array_diff(array_map('intval', array_keys($value)), $outletIds)) {
                        $fail('Outlet settings contain an outlet outside this business.');
                    }
                },
            ],
        ];

        foreach ($outletIds as $outletId) {
            $prefix = "outletSettings.{$outletId}";
            $rules["{$prefix}.is_available"] = ['boolean'];
            $rules["{$prefix}.selling_price"] = [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
                Rule::requiredIf(
                    (bool) ($this->outletSettings[$outletId]['is_available'] ?? false)
                ),
            ];
            $rules["{$prefix}.is_active"] = ['boolean'];
            $rules["{$prefix}.track_stock"] = ['boolean'];
            $rules["{$prefix}.quantity"] = ['required', 'numeric', 'min:0', 'max:999999999.999'];
            $rules["{$prefix}.reorder_level"] = ['required', 'numeric', 'min:0', 'max:999999999.999'];
        }

        return $rules;
    }

    public function openForm(): void
    {
        $this->resetValidation();
        $this->initializeOutletSettings($this->activeBusiness());
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->reset([
            'name',
            'sku',
            'barcode',
            'productCategoryId',
            'description',
            'type',
            'outletSettings',
            'editingProductId',
            'showForm',
        ]);
        $this->type = 'physical';
        $this->resetValidation();
    }

    public function save(
        ActiveBusinessService $activeBusinessService,
        ProductService $productService
    ): void {
        $business = $activeBusinessService->getActiveBusiness(auth()->user());
        abort_if(! $business, 403, 'No active business selected.');

        $validated = $this->validate();
        $data = [
            'product_category_id' => $validated['productCategoryId'] ?: null,
            'name' => $validated['name'],
            'sku' => $validated['sku'] ?: null,
            'barcode' => $validated['barcode'] ?: null,
            'description' => $validated['description'] ?: null,
            'type' => $validated['type'],
        ];
        $outletSettings = $this->settingsForBusinessOutlets($business, $validated['outletSettings']);

        if ($this->editingProductId) {
            $product = $business->products()->findOrFail($this->editingProductId);
            $productService->updateProduct($business, $product, $data, $outletSettings);
            session()->flash('success', 'Product updated successfully.');
        } else {
            $productService->createProduct($business, $data, $outletSettings);
            session()->flash('success', 'Product created successfully.');
        }

        $this->closeForm();
        $this->dispatch('products-updated');
    }

    public function editProduct(
        int $productId,
        ActiveBusinessService $activeBusinessService
    ): void {
        $business = $activeBusinessService->getActiveBusiness(auth()->user());
        abort_if(! $business, 403, 'No active business selected.');

        $product = $business->products()
            ->with(['outletProducts.inventory'])
            ->findOrFail($productId);

        $this->editingProductId = $product->id;
        $this->name = $product->name;
        $this->sku = $product->sku ?? '';
        $this->barcode = $product->barcode ?? '';
        $this->productCategoryId = $product->product_category_id
            ? (string) $product->product_category_id
            : '';
        $this->description = $product->description ?? '';
        $this->type = $product->type;
        $this->initializeOutletSettings($business, $product);
        $this->resetValidation();
        $this->showForm = true;
    }

    public function deleteProduct(
        int $productId,
        ActiveBusinessService $activeBusinessService,
        ProductService $productService
    ): void {
        $business = $activeBusinessService->getActiveBusiness(auth()->user());
        abort_if(! $business, 403, 'No active business selected.');

        $product = $business->products()->findOrFail($productId);
        $productService->deleteProduct($business, $product);
        session()->flash('success', 'Product deleted successfully.');
        $this->dispatch('products-updated');
    }

    public function render(
        ActiveBusinessService $activeBusinessService,
        ProductService $productService
    ) {
        $business = $activeBusinessService->getActiveBusiness(auth()->user());

        return view('livewire.store.product.product-index', [
            'business' => $business,
            'products' => $business ? $productService->getProducts($business) : collect(),
            'categories' => $business
                ? $business->productCategories()->orderBy('name')->get()
                : collect(),
            'outlets' => $business ? $business->outlets()->orderBy('name')->get() : collect(),
        ])->layout('layouts.store', [
            'title' => 'Products',
            'activeBusiness' => $business,
        ]);
    }

    private function activeBusiness(): Business
    {
        $business = app(ActiveBusinessService::class)
            ->getActiveBusiness(auth()->user());
        abort_if(! $business, 403, 'No active business selected.');

        return $business;
    }

    private function initializeOutletSettings(
        Business $business,
        ?Product $product = null
    ): void {
        $existing = $product
            ? $product->outletProducts->keyBy('outlet_id')
            : collect();

        $this->outletSettings = [];
        foreach ($business->outlets()->orderBy('name')->get() as $outlet) {
            $outletProduct = $existing->get($outlet->id);
            $inventory = $outletProduct?->inventory;
            $this->outletSettings[$outlet->id] = [
                'is_available' => $outletProduct?->is_available ?? false,
                'selling_price' => $outletProduct?->selling_price ?? '',
                'is_active' => $outletProduct?->is_active ?? true,
                'track_stock' => $inventory?->track_stock ?? false,
                'quantity' => $inventory?->quantity ?? '0',
                'reorder_level' => $inventory?->reorder_level ?? '0',
            ];
        }
    }

    private function settingsForBusinessOutlets(Business $business, array $settings): array
    {
        $outletSettings = [];
        foreach ($business->outlets()->pluck('id') as $outletId) {
            $outletSettings[$outletId] = $settings[$outletId] ?? [];
            if ($this->type === 'service') {
                $outletSettings[$outletId]['track_stock'] = false;
                $outletSettings[$outletId]['quantity'] = 0;
                $outletSettings[$outletId]['reorder_level'] = 0;
            }
        }

        return $outletSettings;
    }
}
