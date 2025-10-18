<?php

use Illuminate\Support\Facades\Route; // SOLO UNA VEZ

// Rutas
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/inicio', function () {
    return view('inicio');
})->name('inicio');
