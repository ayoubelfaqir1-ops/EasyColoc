<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ColocationController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BalancesController;
use App\Http\Controllers\AdminController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});


// Authenticated routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Main Dashboard Routes
    Route::prefix('easyc')->name('easyc.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/', [DashboardController::class, 'index'])->name('home');
    });
    
    // Fallback routes for backward compatibility
    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('home');
    
    // Admin Dashboard
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::post('/users', [AdminController::class, 'togleUser'])->name('users.ban');
        Route::get('/colocations', [AdminController::class, 'colocations'])->name('colocations.index');
    });
    
    // Resource Routes
    Route::resource('colocations', ColocationController::class);
    Route::post('colocations/{colocation}/leave', [ColocationController::class, 'leave'])->name('colocations.leave');
    Route::resource('expenses', ExpenseController::class);
    
    // Payment routes - only store for mark as paid functionality
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
    
    // Additional routes
    Route::get('/balances', [BalancesController::class, 'index'])->name('balances.index');
    
    // Profile routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', function () { return view('user.profile'); })->name('show');
        Route::get('/settings', function () { return view('user.settings'); })->name('settings');
    });

    Route::post('invitations/store', [InvitationController::class,'store'])->name('invitations.store');
    Route::get('invitations/{colocation_id}/{token}', [InvitationController::class,'show'])->name('invitations.show');
    Route::post('invitations/accept/{colocation_id}/{token}', [InvitationController::class,'accept'])->name('invitations.accept');
    Route::post('invitations/reject/{colocation_id}/{token}', [InvitationController::class,'reject'])->name('invitations.reject');

});
