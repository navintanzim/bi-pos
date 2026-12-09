<?php
use App\Livewire\Store\Outlet\OutletIndex;
use Illuminate\Support\Facades\Route;
use App\Livewire\Store\Onboarding\BusinessOnboarding;
use App\Livewire\Store\Dashboard;
use App\Livewire\Store\BusinessCreate;
use App\Http\Controllers\Store\OutletDataTableController;
use App\Livewire\Store\ProductCategory\ProductCategoryIndex;
use App\Livewire\Store\Product\ProductIndex;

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
    
    Route::get('/outlets/data', OutletDataTableController::class)
    ->middleware('business.member')
    ->name('outlets.data');

    Route::get('/product-categories', ProductCategoryIndex::class)
    ->middleware('business.member')
    ->name('product-categories.index');

    Route::get('/products', ProductIndex::class)
    ->middleware('business.member')
    ->name('products.index');
    
    });