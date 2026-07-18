<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect(route('login'));
});

Route::middleware('guest')->group(function () {
    Route::livewire('/auth/login', 'pages::auth.login')->name('login');
});

Route::middleware('auth')->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect(route('login'));
    })->name('logout');
    Route::livewire('/settings/password', 'pages::auth.change-password')->name('password.edit');

    Route::livewire('/products', 'pages::product')->name('product');
    Route::livewire('/ingredients', 'pages::ingredient')->name('ingredient');
    Route::livewire('/recipes', 'pages::recipe')->name('recipe');
    Route::livewire('/cashier', 'pages::cashier')->name('cashier');
    Route::livewire('/report', 'pages::report')->name('report');
});
