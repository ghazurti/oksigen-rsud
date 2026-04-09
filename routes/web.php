<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\OxygenRequestController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect()->route('oxygen.index');
});

// Auth Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('oxygen/report', [OxygenRequestController::class, 'report'])->name('oxygen.report');
    Route::resource('oxygen', OxygenRequestController::class);
    Route::patch('oxygen/{oxygen_request}/status', [OxygenRequestController::class, 'updateStatus'])->name('oxygen.updateStatus');
    
    // User Management (Super Admin only - check handled in controller)
    Route::resource('users', \App\Http\Controllers\UserController::class);

    // Oxygen Stock Management
    Route::resource('stocks', \App\Http\Controllers\OxygenStockController::class)->only(['index', 'store', 'update']);
});
