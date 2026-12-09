<?php

namespace App\Services\Business;

use App\Models\Business;
use App\Models\ProductCategory;

class ProductCategoryService
{
    public function getCategories(Business $business)
    {
        return $business->productCategories()
            ->with('parent')
            ->withCount('children')
            ->orderBy('name')
            ->get();
    }
    public function createCategory(Business $business, array $data): ProductCategory
    {
        return $business->productCategories()->create($data);
    }
    public function updateCategory(ProductCategory $category, array $data): ProductCategory
    {
        $category->update($data);

        return $category->refresh();
    }
    public function deleteCategory(ProductCategory $category): bool
    {
        if ($category->children()->exists()) {
            throw new \RuntimeException(
                'This category has subcategories. Please delete or reassign them first.'
            );
        }

        return $category->delete();
    }

    public function getDescendantIds(ProductCategory $category): array
    {
        $descendantIds = [];

        foreach ($category->children as $child) {
            $descendantIds[] = $child->id;

            $descendantIds = array_merge(
                $descendantIds,
                $this->getDescendantIds($child)
            );
        }

        return $descendantIds;
    }

    public function getCategoryDepth(ProductCategory $category): int
    {
        $depth = 1;
        $current = $category;

        while ($current->parent_id !== null) {
            $depth++;
            $current = $current->parent;
        }

        return $depth;
    }

    public function getSubtreeHeight(ProductCategory $category): int
    {
        $children = $category->children;

        if ($children->isEmpty()) {
            return 1;
        }

        return 1 + $children->max(
            fn($child) => $this->getSubtreeHeight($child)
        );
    }
}