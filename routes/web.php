<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

require __DIR__.'/auth.php';

// After login, send farmers straight to the Filament panel.
Route::get('/dashboard', function () {
    return redirect('/farmer');
})->middleware(['auth'])->name('dashboard');