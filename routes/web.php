<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::livewire('companies', 'pages::settings.companies.index')->name('companies.index');
    });
});

require __DIR__.'/settings.php';
