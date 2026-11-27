<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DonationController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('donations.index'));

// Publik: lihat dan tambah donasi
Route::resource('donations', DonationController::class)->only(['index', 'create', 'store']);

// Login admin
Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminController::class, 'login']);
Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

// Khusus admin: edit dan hapus
Route::middleware(AdminOnly::class)->group(function () {
    Route::resource('donations', DonationController::class)->only(['edit', 'update', 'destroy']);
});