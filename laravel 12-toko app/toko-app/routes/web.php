<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Volt::route('categories', 'categorymanager')
    ->middleware(['auth'])
    ->name('categories');

Volt::route('products', 'productmanager')
    ->middleware(['auth'])
    ->name('products');

require __DIR__.'/auth.php';
