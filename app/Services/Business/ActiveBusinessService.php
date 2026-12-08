<?php

namespace App\Services\Business;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Session;

class ActiveBusinessService
{
    private const SESSION_KEY = 'active_business_id';

    public function getActiveBusiness(User $user): ?Business
    {
        $businessId = Session::get(self::SESSION_KEY);

        if ($businessId) {
            $business = $this->findUserBusiness($user, $businessId);

            if ($business) {
                return $business;
            }
        }

        $business = $user->businesses()
            ->wherePivot('is_active', true)
            ->orderBy('businesses.id')
            ->first();

        if ($business) {
            Session::put(self::SESSION_KEY, $business->id);
        } else {
            Session::forget(self::SESSION_KEY);
        }

        return $business;
    }

    public function switchBusiness(User $user, int $businessId): Business
    {
        $business = $this->findUserBusiness($user, $businessId);

        if (! $business) {
            abort(403, 'You do not have access to this business.');
        }

        Session::put(self::SESSION_KEY, $business->id);

        return $business;
    }

    public function getUserBusinesses(User $user): Collection
    {
        return $user->businesses()
            ->wherePivot('is_active', true)
            ->orderBy('businesses.name')
            ->get();
    }

    private function findUserBusiness(User $user, int $businessId): ?Business
    {
        return $user->businesses()
            ->where('businesses.id', $businessId)
            ->wherePivot('is_active', true)
            ->first();
    }
}