<?php

namespace App\Services\Business;

use App\Models\Business;
use App\Models\Outlet;
use Illuminate\Support\Facades\DB;
use RuntimeException;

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
            // Serialize outlet changes for this business.
            $business = Business::whereKey($business->id)
                ->lockForUpdate()
                ->firstOrFail();

            $hasOutlets = $business->outlets()->exists();

            $isDefault = ($data['is_default'] ?? false) || ! $hasOutlets;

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
            $business = Business::whereKey($business->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Ensure the outlet belongs to this business.
            $outlet = $business->outlets()
                ->whereKey($outlet->id)
                ->lockForUpdate()
                ->firstOrFail();

            $isDefault = (bool) ($data['is_default'] ?? false);

            if ($isDefault) {
                $business->outlets()
                    ->where('id', '!=', $outlet->id)
                    ->update(['is_default' => false]);
            } elseif ($outlet->is_default) {
                // Transfer default status to another outlet.
                $nextDefault = $business->outlets()
                    ->where('id', '!=', $outlet->id)
                    ->orderBy('id')
                    ->first();

                if ($nextDefault) {
                    $nextDefault->update(['is_default' => true]);
                } else {
                    // The only outlet must remain the default.
                    $isDefault = true;
                }
            } elseif (! $business->outlets()->where('is_default', true)->exists()) {
                // Repair the default if none currently exists.
                $isDefault = true;
            }

            $outlet->update([
                'name' => $data['name'],
                'code' => $data['code'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'is_default' => $isDefault,
            ]);

            return $outlet->refresh();
        });
    }

    public function deleteOutlet(Business $business, Outlet $outlet): void
    {
        DB::transaction(function () use ($business, $outlet) {
            $business = Business::whereKey($business->id)
                ->lockForUpdate()
                ->firstOrFail();

            $outlet = $business->outlets()
                ->whereKey($outlet->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($business->outlets()->count() <= 1) {
                throw new RuntimeException(
                    'A business must have at least one outlet.'
                );
            }

            $wasDefault = $outlet->is_default;

            $outlet->delete();

            if ($wasDefault) {
                $nextOutlet = $business->outlets()
                    ->orderBy('id')
                    ->first();

                $nextOutlet?->update(['is_default' => true]);
            }
        });
    }
}