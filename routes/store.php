<?php
use App\Livewire\Store\Outlet\OutletIndex;
use Illuminate\Support\Facades\Route;
use App\Livewire\Store\Onboarding\BusinessOnboarding;
use App\Livewire\Store\Dashboard;
use App\Livewire\Store\BusinessCreate;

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
    
    Route::get('/businesses/create', BusinessCreate::class)
    ->middleware('business.member')
    ->name('businesses.create');

    Route::get('/outlets', OutletIndex::class)
    ->middleware('business.member')
    ->name('outlets.index');
    
    });