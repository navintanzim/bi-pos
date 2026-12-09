<?php

namespace App\Livewire\Store\ProductCategory;

use App\Services\Business\ActiveBusinessService;
use App\Services\Business\ProductCategoryService;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ProductCategoryIndex extends Component
{
    public bool $showForm = false;
    public ?int $editingCategoryId = null;

    public string $name = '';
    public string $code = '';
    public string $description = '';
    public string $parent_id = '';

    public bool $is_active = true;

    protected function rules(): array
    {
        $business = app(ActiveBusinessService::class)
            ->getActiveBusiness(auth()->user());

        abort_if(! $business, 403, 'No active business selected.');
        $excludedParentIds = [];
        $editingCategory = null;
        if ($this->editingCategoryId) {
            $editingCategory = $business->productCategories()
                ->findOrFail($this->editingCategoryId);

            $excludedParentIds = array_merge(
                [$editingCategory->id],
                app(ProductCategoryService::class)
                    ->getDescendantIds($editingCategory)
            );
        }
        $parentCategory = $this->parent_id
            ? $business->productCategories()->find($this->parent_id)
            : null;

        $productCategoryService = app(ProductCategoryService::class);

        $parentDepth = $parentCategory
            ? $productCategoryService->getCategoryDepth($parentCategory)
            : 0;

        $subtreeHeight = $editingCategory
            ? $productCategoryService->getSubtreeHeight($editingCategory)
            : 1;
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_categories', 'name')
                    ->where('business_id', $business->id)
                    ->where('parent_id', $this->parent_id ?: null)
                    ->ignore($this->editingCategoryId),
            ],
            'code' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('product_categories', 'code')
                    ->where('business_id', $business->id)
                    ->ignore($this->editingCategoryId),
            ],
            'description' => ['nullable', 'string'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('product_categories', 'id')
                    ->where('business_id', $business->id),
                Rule::notIn($excludedParentIds),
                function ($attribute, $value, $fail) use ($parentDepth, $subtreeHeight) {
                    if ($parentDepth + $subtreeHeight > 3) {
                        $fail('A category cannot exceed three levels in the category hierarchy.');
                    }
                },
            ],
            'is_active' => ['boolean'],
        ];
    }


    public function openForm(): void
    {
        $this->resetValidation();
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->reset([
            'name',
            'code',
            'description',
            'parent_id',
            'is_active',
            'editingCategoryId',
            'showForm',
        ]);

        $this->is_active = true;

        $this->resetValidation();
    }

    public function render(
        ActiveBusinessService $activeBusinessService,
        ProductCategoryService $productCategoryService
    ) {
        $business = $activeBusinessService->getActiveBusiness(
            auth()->user()
        );

        $categories = $business
            ? $productCategoryService->getCategories($business)
            : collect();

        $excludedParentIds = [];
        $subtreeHeight = 1;

        if ($this->editingCategoryId && $business) {
            $editingCategory = $business->productCategories()
                ->findOrFail($this->editingCategoryId);

            $excludedParentIds = array_merge(
                [$editingCategory->id],
                $productCategoryService->getDescendantIds($editingCategory)
            );

            $subtreeHeight = $productCategoryService
                ->getSubtreeHeight($editingCategory);
        }

        $availableParentCategories = $categories->filter(
            function ($category) use (
                $excludedParentIds,
                $subtreeHeight,
                $productCategoryService
            ) {
                return ! in_array($category->id, $excludedParentIds)
                    && (
                        $productCategoryService->getCategoryDepth($category)
                        + $subtreeHeight <= 3
                    );
            }
        );

        return view('livewire.store.product-category.product-category-index', [
            'business' => $business,
            'categories' => $categories,
            'excludedParentIds' => $excludedParentIds,
            'availableParentCategories' => $availableParentCategories,
        ])->layout('layouts.store', [
            'title' => 'Product Categories',
            'activeBusiness' => $business,
        ]);
    }

    public function save(
        ActiveBusinessService $activeBusinessService,
        ProductCategoryService $productCategoryService
    ): void {
        $validated = $this->validate();

        $validated['code'] = $validated['code'] ?: null;
        $validated['description'] = $validated['description'] ?: null;
        $validated['parent_id'] = $validated['parent_id'] ?: null;

        $business = $activeBusinessService->getActiveBusiness(
            auth()->user()
        );

        abort_if(! $business, 403, 'No active business selected.');

        if ($this->editingCategoryId) {
            $category = $business->productCategories()
                ->findOrFail($this->editingCategoryId);

            $productCategoryService->updateCategory($category, $validated);

            session()->flash('success', 'Category updated successfully.');
        } else {
            $productCategoryService->createCategory($business, $validated);

            session()->flash('success', 'Category created successfully.');
        }

        $this->closeForm();
        $this->dispatch('categories-updated');
    }

    public function editCategory(
        int $categoryId,
        ActiveBusinessService $activeBusinessService
    ): void {
        $business = $activeBusinessService->getActiveBusiness(
            auth()->user()
        );

        abort_if(! $business, 403, 'No active business selected.');

        $category = $business->productCategories()
            ->findOrFail($categoryId);

        $this->editingCategoryId = $category->id;
        $this->name = $category->name;
        $this->code = $category->code ?? '';
        $this->description = $category->description ?? '';
        $this->parent_id = $category->parent_id
            ? (string) $category->parent_id
            : '';
        $this->is_active = $category->is_active;

        $this->resetValidation();
        $this->showForm = true;
    }

    public function deleteCategory(
        int $categoryId,
        ActiveBusinessService $activeBusinessService,
        ProductCategoryService $productCategoryService
    ): void {
        $business = $activeBusinessService->getActiveBusiness(
            auth()->user()
        );

        abort_if(! $business, 403, 'No active business selected.');

        $category = $business->productCategories()
            ->findOrFail($categoryId);

        try {
            $productCategoryService->deleteCategory($category);

            session()->flash('success', 'Category deleted successfully.');

            $this->dispatch('categories-updated');
        } catch (\RuntimeException $exception) {
            $this->addError('categories', $exception->getMessage());
        }
    }
}