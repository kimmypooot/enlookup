<?php

use App\Http\Controllers\PublicLookupController;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicLookupController::class)->name('home');
