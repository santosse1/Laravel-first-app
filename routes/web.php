<?php

use App\Http\Controllers\Login;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\loginconfig;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login'); // eigentlich Registrierung
});

Route::post('/register', [LoginConfig::class, 'register'])->name('register');

Route::get('/logut', function () {
    return view('logut'); // umbenennen z. B. zu welcome.blade.php
})->middleware('auth');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
