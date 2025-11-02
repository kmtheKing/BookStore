<?php

use App\Http\Controllers\Debug\DevController;
use Illuminate\Support\Facades\Route;

// These routes are only available in the local environment
if (app()->environment('local')) {
    Route::prefix('_debug')->name('_debug.')->group(function () {
        // Quick user switching for development
        Route::get('/switch-user/{role}', [DevController::class, 'switchUser'])
            ->name('switch-user')
            ->where('role', 'admin|seller|customer');
            
        // Add any other debug/development routes here
    });
}