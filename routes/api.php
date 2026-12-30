<?php

use App\Http\Controllers\Api\LookupController;
use Illuminate\Support\Facades\Route;

// Called by the lookup page in the browser.
Route::prefix('public')->group(function () {
    Route::post('/lookup', [LookupController::class, 'search'])->middleware('throttle:lookup')->name('api.public.lookup');
    Route::post('/visits', [LookupController::class, 'visit'])->middleware('throttle:visits')->name('api.public.visits');
});
