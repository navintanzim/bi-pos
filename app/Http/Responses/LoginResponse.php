<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if (! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        if ($user->is_platform_admin) {
            return redirect()->route('admin.dashboard');
        }

        $hasActiveBusiness = $user->businesses()
            ->wherePivot('is_active', true)
            ->exists();

        if ($hasActiveBusiness) {
            return redirect()->route('store.dashboard');
        }

        if ($user->businesses()->exists()) {
            abort(403, 'Your business access is currently inactive.');
        }

        return redirect()->route('store.onboarding.business');
    }
}