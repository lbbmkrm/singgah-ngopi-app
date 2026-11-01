<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');

Route::get('/sitemap.xml', function () {
    return response()
        ->view('sitemap')
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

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

    Route::livewire('/categories', 'pages::category')->name('category');
    Route::livewire('/products', 'pages::product')->name('product');
    Route::livewire('/ingredients', 'pages::ingredient')->name('ingredient');
    Route::livewire('/recipes', 'pages::recipe')->name('recipe');
    Route::livewire('/cashiers', 'pages::cashier')->name('cashier');
    Route::livewire('/transactions/history', 'pages::history')->name('history');
    Route::livewire('/reports', 'pages::report')->name('report');
    Route::livewire('/shop-profiles', 'pages::shop-profile')->name('shop-profile');
});
