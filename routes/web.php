<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Admin only routes
    Route::middleware(['admin'])->group(function () {
        Route::resource('membership-plans', \App\Http\Controllers\MembershipPlanController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('members', \App\Http\Controllers\MemberController::class)->only(['edit', 'update', 'destroy']);
        Route::post('invoices/{invoice}/pay', [\App\Http\Controllers\InvoiceController::class, 'pay'])->name('invoices.pay');
    });

    // Public auth routes
    Route::resource('membership-plans', \App\Http\Controllers\MembershipPlanController::class)->except(['edit', 'update', 'destroy']);
    Route::resource('members', \App\Http\Controllers\MemberController::class)->except(['edit', 'update', 'destroy']);
    Route::resource('invoices', \App\Http\Controllers\InvoiceController::class)->only(['index', 'show']);
});

require __DIR__.'/auth.php';
