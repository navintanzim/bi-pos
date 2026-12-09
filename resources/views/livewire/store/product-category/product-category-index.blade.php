<div>
    <div class="mx-auto max-w-7xl p-6">

        {{-- Page Header --}}
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Product Categories
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage your product categories and subcategories.
                </p>
            </div>
            @if (! $showForm)
            <button
                wire:click="openForm"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                + Add Category
            </button>
            @endif
        </div>

        {{-- Add/Edit Category Form --}}
        @if ($showForm)
        <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">
                    {{ $editingCategoryId ? 'Edit Category' : 'Add New Category' }}
                </h2>

                <button
                    type="button"
                    wire:click="closeForm"
                    class="text-slate-400 transition hover:text-slate-700">
                    ✕
                </button>
            </div>

            <form wire:submit="save" class="space-y-5">

                {{-- Category Name --}}
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">
                        Category Name *
                    </label>

                    <input
                        type="text"
                        wire:model="name"
                        placeholder="e.g. Electronics"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                    @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category Code and Parent Category --}}
                <div class="grid gap-5 sm:grid-cols-2">

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">
                            Category Code
                        </label>

                        <input
                            type="text"
                            wire:model="code"
                            placeholder="e.g. ELEC-01"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">

                        @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">
                            Parent Category
                        </label>

                        <select
                            wire:model="parent_id"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">None (Main Category)</option>

                            @foreach ($availableParentCategories as $category)
                           
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                           
                            @endforeach

                        </select>

                        @error('parent_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Description --}}
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">
                        Description
                    </label>

                    <textarea
                        wire:model="description"
                        rows="3"
                        placeholder="Brief description of this category"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>

                    @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Active Status --}}
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input
                        type="checkbox"
                        wire:model="is_active"
                        class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">

                    Category is active
                </label>

                {{-- Actions --}}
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
                            {{ $editingCategoryId ? 'Update Category' : 'Save Category' }}
                        </span>

                        <span wire:loading wire:target="save">
                            Saving...
                        </span>

                    </button>

                </div>

            </form>
        </div>
        @endif

        {{-- Success Message --}}
        @if (session()->has('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
        @endif

        {{-- Error Message --}}
        @error('categories')
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $message }}
        </div>
        @enderror

        {{-- Category Listing --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-base font-semibold text-slate-900">
                    All Categories
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Manage your business product categories.
                </p>
            </div>

            @if ($categories->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50">
                    <svg class="h-7 w-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 7.5A1.5 1.5 0 014.5 6h5.379a1.5 1.5 0 011.06.44l1.622 1.62a1.5 1.5 0 001.06.44H19.5A1.5 1.5 0 0121 10v8.5a1.5 1.5 0 01-1.5 1.5h-15A1.5 1.5 0 013 18.5v-11z" />
                    </svg>
                </div>

                <h3 class="text-sm font-semibold text-slate-900">
                    No categories yet
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Start by creating your first product category.
                </p>

                <button
                    wire:click="openForm"
                    class="mt-5 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    + Create Category
                </button>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Category
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Code
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Subcategories
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Status
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($categories as $category)
                        <tr wire:key="category-{{ $category->id }}" class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-medium text-slate-900">
                                    {{ $category->name }}
                                </div>

                                @if ($category->description)
                                <div class="mt-1 max-w-xs truncate text-xs text-slate-500">
                                    {{ $category->description }}
                                </div>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                {{ $category->code ?: '—' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                {{ $category->children_count }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($category->is_active)
                                <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                    Active
                                </span>
                                @else
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                    Inactive
                                </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">

                                    <button
                                        wire:click="editCategory({{ $category->id }})"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:border-indigo-300 hover:bg-indigo-100">
                                        Edit
                                    </button>

                                    <button
                                        wire:click="deleteCategory({{ $category->id }})"
                                        wire:confirm="Are you sure you want to delete this category?"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-100">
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