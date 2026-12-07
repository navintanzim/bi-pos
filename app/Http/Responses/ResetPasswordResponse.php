<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\PasswordResetResponse as PasswordResetResponseContract;

class ResetPasswordResponse implements PasswordResetResponseContract
{
    public function toResponse($request)
    {
        return redirect()->route('login')->with(
            'status',
            'Your password has been reset successfully. Please sign in.'
        );
    }
}