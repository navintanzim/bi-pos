<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'platform.admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin routes will go here.

    });