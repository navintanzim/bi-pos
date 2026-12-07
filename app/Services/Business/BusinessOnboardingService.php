<?php

namespace App\Services\Business;

use App\Models\Business;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BusinessOnboardingService
{
    public function createBusiness(User $user, array $data): Business
    {
        return DB::transaction(function () use ($user, $data) {
            $business = Business::create([
                'name' => $data['name'],
                'slug' => $this->generateUniqueSlug($data['name']),
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? 'BD',
                'currency' => $data['currency'] ?? 'BDT',
                'timezone' => $data['timezone'] ?? 'Asia/Dhaka',
            ]);

            $business->users()->attach($user->id, [
                'role' => 'owner',
                'is_active' => true,
            ]);

            return $business;
        });
    }


    private function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'business-' . Str::lower(Str::random(8));
        }

        $slug = $baseSlug;
        $counter = 1;

        while (Business::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}