<?php
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\ForgotPassword;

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