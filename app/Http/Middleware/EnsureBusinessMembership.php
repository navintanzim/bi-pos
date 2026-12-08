<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBusinessMembership
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    
public function handle(Request $request, Closure $next): Response
{
    $user = $request->user();

    $hasActiveBusiness = $user->businesses()
        ->wherePivot('is_active', true)
        ->exists();

    if (! $hasActiveBusiness) {
        return redirect()->route('store.onboarding.business');
    }

    return $next($request);
}

}
