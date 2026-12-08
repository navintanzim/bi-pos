<?php
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\VerifyEmail;
use App\Livewire\Auth\Register;

Route::get('/forgot-password', ForgotPassword::class)
    ->middleware('guest')
    ->name('password.request');
    
Route::get('/login', Login::class)
    ->middleware('guest')
    ->name('login');

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/reset-password/{token}', ResetPassword::class)
    ->middleware('guest')
    ->name('password.reset');

Route::get('/email/verify', VerifyEmail::class)
    ->middleware('auth')
    ->name('verification.notice');

    
Route::get('/dashboard', function () {
    $user = auth()->user();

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

    // Don't let users with inactive memberships create another business.
    if ($user->businesses()->exists()) {
        abort(403, 'Your business access is currently inactive.');
    }

    return redirect()->route('store.onboarding.business');
})->middleware('auth');


Route::get('/register', Register::class)
    ->middleware('guest')
    ->name('register');