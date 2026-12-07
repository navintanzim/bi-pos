<?php
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\VerifyEmail;

Route::get('/forgot-password', ForgotPassword::class)
    ->middleware('guest')
    ->name('password.request');
    
Route::get('/login', Login::class)->name('login');

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/reset-password/{token}', ResetPassword::class)
    ->middleware('guest')
    ->name('password.reset');

Route::get('/email/verify', VerifyEmail::class)
    ->middleware('auth')
    ->name('verification.notice');