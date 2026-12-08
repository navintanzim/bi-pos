<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNoBusinessMembership
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    
public function handle(Request $request, Closure $next): Response
{
    $user = $request->user();

    $hasBusiness = $user->businesses()->exists();

    if ($hasBusiness) {
        return redirect()->route('store.dashboard');
    }

    return $next($request);
}

}
