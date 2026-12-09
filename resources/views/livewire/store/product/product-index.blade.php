<div>
    <div class="mx-auto max-w-7xl p-6">
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Products</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage the shared product catalog and configure each outlet separately.
                </p>
            </div>
            @if (! $showForm)
            <button
                type="button"
                wire:click="openForm"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                + Add Product
            </button>
            @endif
        </div>

        @if (session()->has('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
        @endif

        @if ($showForm)
        <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">
                        {{ $editingProductId ? 'Edit Product' : 'Add New Product' }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Product details are shared across your outlets. Prices and stock are configured per outlet.
                    </p>
                </div>
                <button
                    type="button"
                    wire:click="closeForm"
                    aria-label="Close form"
                    class="text-slate-400 transition hover:text-slate-700">
                    ✕
                </button>
            </div>

            <form wire:submit="save" class="space-y-6">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="product-name" class="mb-1 block text-sm font-medium text-slate-700">
                            Product Name *
                        </label>
                        <input
                            id="product-name"
                            type="text"
                            wire:model="name"
                            placeholder="e.g. T-shirt"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="product-category" class="mb-1 block text-sm font-medium text-slate-700">
                            Category
                        </label>
                        <select
                            id="product-category"
                            wire:model="productCategoryId"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Uncategorized</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}{{ $category->is_active ? '' : ' (Inactive)' }}
                            </option>
                            @endforeach
                        </select>
                        @error('productCategoryId')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="product-sku" class="mb-1 block text-sm font-medium text-slate-700">
                            SKU
                        </label>
                        <input
                            id="product-sku"
                            type="text"
                            wire:model="sku"
                            placeholder="Business-unique SKU"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('sku')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="product-barcode" class="mb-1 block text-sm font-medium text-slate-700">
                            Barcode
                        </label>
                        <input
                            id="product-barcode"
                            type="text"
                            wire:model="barcode"
                            placeholder="Business-unique barcode"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('barcode')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="product-type" class="mb-1 block text-sm font-medium text-slate-700">
                            Product Type *
                        </label>
                        <select
                            id="product-type"
                            wire:model="type"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="physical">Physical product</option>
                            <option value="service">Service</option>
                        </select>
                        @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="product-description" class="mb-1 block text-sm font-medium text-slate-700">
                        Description
                    </label>
                    <textarea
                        id="product-description"
                        wire:model="description"
                        rows="3"
                        placeholder="Optional product details"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                    @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-slate-200 pt-5">
                    <h3 class="font-semibold text-slate-900">Outlet Settings</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Set product availability, activation, selling price ({{ $business->currency ?? 'BDT' }}), and stock separately for each outlet.
                    </p>
                    @error('outletSettings')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    @if ($outlets->isEmpty())
                    <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                        Create an outlet before configuring product availability, pricing, or stock.
                    </div>
                    @else
                    <div class="mt-4 grid gap-4 lg:grid-cols-2">
                        @foreach ($outlets as $outlet)
                        <section
                            wire:key="product-outlet-{{ $outlet->id }}"
                            class="rounded-lg border border-slate-200 p-4">
                            <h4 class="mb-3 font-medium text-slate-900">{{ $outlet->name }}</h4>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="checkbox"
                                        wire:model="outletSettings.{{ $outlet->id }}.is_available"
                                        class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    Available for sale
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="checkbox"
                                        wire:model="outletSettings.{{ $outlet->id }}.is_active"
                                        class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    Active at this outlet
                                </label>

                                <div>
                                    <label class="mb-1 block text-sm font-medium text-slate-700">
                                        Selling Price *
                                    </label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        wire:model="outletSettings.{{ $outlet->id }}.selling_price"
                                        placeholder="0.00"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    @error("outletSettings.{$outlet->id}.selling_price")
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                @if ($type === 'physical')
                                <label class="flex items-center gap-2 self-center text-sm text-slate-700">
                                    <input
                                        type="checkbox"
                                        wire:model="outletSettings.{{ $outlet->id }}.track_stock"
                                        class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    Track stock
                                </label>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-slate-700">
                                        Current Stock
                                    </label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="0.001"
                                        wire:model="outletSettings.{{ $outlet->id }}.quantity"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    @error("outletSettings.{$outlet->id}.quantity")
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-slate-700">
                                        Reorder Level
                                    </label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="0.001"
                                        wire:model="outletSettings.{{ $outlet->id }}.reorder_level"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    @error("outletSettings.{$outlet->id}.reorder_level")
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                @else
                                <p class="self-center text-xs text-slate-500">
                                    Stock tracking is not used for services.
                                </p>
                                @endif
                            </div>
                        </section>
                        @endforeach
                    </div>
                    @endif
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
                    <button
                        type="button"
                        wire:click="closeForm"
                        class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                        <span wire:loading.remove wire:target="save">
                            {{ $editingProductId ? 'Update Product' : 'Save Product' }}
                        </span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </button>
                </div>
            </form>
        </div>
        @endif

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-base font-semibold text-slate-900">Product Catalog</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Shared products with outlet-specific availability, prices, and stock.
                </p>
            </div>

            @if ($products->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50 text-2xl text-indigo-600">
                    □
                </div>
                <h3 class="text-sm font-semibold text-slate-900">No products yet</h3>
                <p class="mt-1 text-sm text-slate-500">Start by adding your first product to the shared catalog.</p>
                <button
                    type="button"
                    wire:click="openForm"
                    class="mt-5 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    + Add Product
                </button>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">SKU / Barcode</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Category / Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Outlet Settings</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($products as $product)
                        <tr wire:key="product-{{ $product->id }}" class="align-top transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $product->name }}</div>
                                @if ($product->description)
                                <div class="mt-1 max-w-xs truncate text-xs text-slate-500">{{ $product->description }}</div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                <div>{{ $product->sku ?: '—' }}</div>
                                <div class="mt-1 text-xs text-slate-500">{{ $product->barcode ?: 'No barcode' }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                <div>{{ $product->category?->name ?? 'Uncategorized' }}</div>
                                <div class="mt-1 text-xs capitalize text-slate-500">{{ $product->type }}</div>
                            </td>
                            <td class="min-w-64 px-6 py-4">
                                @forelse ($product->outletProducts as $outletProduct)
                                <div class="mb-2 last:mb-0">
                                    <span class="text-sm font-medium text-slate-800">{{ $outletProduct->outlet->name }}</span>
                                    @if ($outletProduct->is_available && $outletProduct->is_active)
                                    <span class="ml-1 rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700">Available</span>
                                    @elseif ($outletProduct->is_available)
                                    <span class="ml-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700">Inactive</span>
                                    @else
                                    <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">Unavailable</span>
                                    @endif
                                    <div class="mt-1 text-xs text-slate-500">
                                        Price: {{ $outletProduct->selling_price !== null ? number_format((float) $outletProduct->selling_price, 2) : '—' }}
                                        @if ($product->type === 'physical' && $outletProduct->inventory?->track_stock)
                                        <span class="mx-1">·</span>
                                        Stock: {{ rtrim(rtrim(number_format((float) $outletProduct->inventory->quantity, 3), '0'), '.') }}
                                        <span class="mx-1">·</span>
                                        Reorder: {{ rtrim(rtrim(number_format((float) $outletProduct->inventory->reorder_level, 3), '0'), '.') }}
                                        @endif
                                    </div>
                                </div>
                                @empty
                                <span class="text-sm text-slate-500">No outlet settings</span>
                                @endforelse
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        wire:click="editProduct({{ $product->id }})"
                                        class="rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="deleteProduct({{ $product->id }})"
                                        wire:confirm="Are you sure you want to delete this product and its outlet stock settings?"
                                        class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
