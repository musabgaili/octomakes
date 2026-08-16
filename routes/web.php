<?php

use App\Http\Controllers\InboxController;
use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home');

Route::post('/leads', [LeadController::class, 'store'])
    ->middleware('throttle:leads')
    ->name('leads.store');

Route::get('/inbox/login', [InboxController::class, 'login'])->name('inbox.login');
Route::post('/inbox/login', [InboxController::class, 'authenticate'])
    ->middleware('throttle:login')
    ->name('inbox.authenticate');

Route::middleware('inbox')->group(function () {
    Route::get('/inbox', [InboxController::class, 'index'])->name('inbox');
    Route::post('/inbox/logout', [InboxController::class, 'logout'])->name('inbox.logout');
});
