<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Store\Onboarding\BusinessOnboarding;


    Route::middleware(['auth', 'verified'])
    ->prefix('store')
    ->name('store.')
    ->group(function () {
        Route::get('/onboarding/business', BusinessOnboarding::class)
            ->name('onboarding.business');
    });