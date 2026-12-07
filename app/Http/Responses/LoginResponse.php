<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->is_platform_admin) {
            return redirect()->intended('/admin/dashboard');
        }

        return redirect()->intended('/store/dashboard');
    }
}