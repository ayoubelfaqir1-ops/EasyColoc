<?php

use Illuminate\Support\Facades\Route;

// Simple test route to verify our dashboard works
Route::get('/test-dashboard', function () {
    return 'EasyColoc Dashboard Route Working!';
});
