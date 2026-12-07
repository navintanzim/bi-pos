<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])
    ->prefix('store')
    ->name('store.')
    ->group(function () {
        //
    });