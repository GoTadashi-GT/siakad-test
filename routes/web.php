<?php

use Illuminate\Support\Facades\Route;

// Serve the React SPA for all routes
// The React Router handles client-side routing
Route::get('/{any?}', fn() => view('app'))->where('any', '.*');

