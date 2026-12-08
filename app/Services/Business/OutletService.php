<?php

namespace App\Services\Business;

use App\Models\Business;
use App\Models\Outlet;
use Illuminate\Support\Facades\DB;

class OutletService
{
    public function getOutlets(Business $business)
    {
        return $business->outlets()
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();
    }

    public function createOutlet(Business $business, array $data): Outlet
    {
        return DB::transaction(function () use ($business, $data) {
            $isDefault = $data['is_default'] ?? false;

            if ($isDefault) {
                $business->outlets()->update([
                    'is_default' => false,
                ]);
            }

            return $business->outlets()->create([
                'name' => $data['name'],
                'code' => $data['code'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'is_default' => $isDefault,
                'is_active' => true,
            ]);
        });
    }

public function updateOutlet(
    Business $business,
    Outlet $outlet,
    array $data
): Outlet {
    return DB::transaction(function () use ($business, $outlet, $data) {
        $isDefault = $data['is_default'] ?? false;

        if ($isDefault) {
            $business->outlets()
                ->where('id', '!=', $outlet->id)
                ->update(['is_default' => false]);
        }

        $outlet->update([
            'name' => $data['name'],
            'code' => $data['code'] ?: null,
            'phone' => $data['phone'] ?: null,
            'address' => $data['address'] ?: null,
            'is_default' => $isDefault,
        ]);

        return $outlet->refresh();
    });
}

public function deleteOutlet(Business $business, Outlet $outlet): void
{
    // Do not allow deleting the only outlet.
    if ($business->outlets()->count() <= 1) {
        throw new \RuntimeException('A business must have at least one outlet.');
    }

    DB::transaction(function () use ($outlet) {
        $wasDefault = $outlet->is_default;
        $business = $outlet->business;

        $outlet->delete();

        // Assign a new default outlet if the deleted one was the default.
        if ($wasDefault) {
            $nextOutlet = $business->outlets()
                ->orderBy('id')
                ->first();

            $nextOutlet?->update(['is_default' => true]);
        }
    });
}

}