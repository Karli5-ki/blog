<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});
Route::prefix('admin')
    ->middleware(['auth', 'verified'])
    ->group(base_path('routes/admin.php'));
require __DIR__.'/settings.php';
