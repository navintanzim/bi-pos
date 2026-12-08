<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Store\Onboarding\BusinessOnboarding;
use App\Livewire\Store\Dashboard;

    Route::middleware(['auth', 'verified'])
    ->prefix('store')
    ->name('store.')
    ->group(function () {

    Route::get('/onboarding/business', BusinessOnboarding::class)
    ->middleware('business.guest')
    ->name('onboarding.business');

    Route::get('/dashboard', Dashboard::class)
    ->middleware('business.member')
    ->name('dashboard');
    
    });